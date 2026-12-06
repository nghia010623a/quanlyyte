<?php

class PatientController
{
    private $conn;

    public function __construct()
    {
        if (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) {
            $this->conn = $GLOBALS['conn'];
        } else {
            require_once __DIR__ . '/../../config/database.php';
            $this->conn = $GLOBALS['conn'];
        }

        mysqli_set_charset($this->conn, "utf8mb4");
    }

    // =========================
    // DASHBOARD
    // =========================
    public function index()
    {
        // TOTAL PATIENTS
        $res = mysqli_query($this->conn, "SELECT COUNT(*) AS total FROM patients");
        $total = mysqli_fetch_assoc($res)['total'] ?? 0;

        // TYPE STATS
        $res = mysqli_query($this->conn, "
            SELECT patient_type, COUNT(*) AS total
            FROM patients
            GROUP BY patient_type
        ");

        $typeStats = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $typeStats[$row['patient_type']] = (int)$row['total'];
        }

        // FACULTY STATS
        $res = mysqli_query($this->conn, "
            SELECT faculty, COUNT(*) AS total
            FROM patients
            WHERE patient_type = 'Sinh viên'
            GROUP BY faculty
            ORDER BY total DESC
        ");

        $facultyStats = mysqli_fetch_all($res, MYSQLI_ASSOC);

        // TOP FACULTY
        $res = mysqli_query($this->conn, "
            SELECT faculty, COUNT(*) AS total
            FROM patients
            WHERE faculty IS NOT NULL AND faculty <> ''
            GROUP BY faculty
            ORDER BY total DESC
            LIMIT 1
        ");

        $topFaculty = mysqli_fetch_assoc($res);

        // STUDENT %
        $studentPercent = $total > 0
            ? round((($typeStats['Sinh viên'] ?? 0) * 100) / $total)
            : 0;

        // =========================
        // IMPORT LOGS (MỚI THÊM)
        // =========================
        $logRes = mysqli_query($this->conn, "
            SELECT *
            FROM patient_import_logs
            ORDER BY imported_at DESC
            LIMIT 10
        ");

        $importLogs = mysqli_fetch_all($logRes, MYSQLI_ASSOC);

        // ===================================
        // PATIENT TIME STATS BY FACULTY (NEW)
        // ===================================
        $y = (int)date('Y');
        $m = (int)date('m');
        $schoolYear = $m >= 8 ? "$y-" . ($y + 1) : ($y - 1) . "-$y";
        $semester = ($m >= 8 || $m <= 1) ? 1 : 2;
        [$startYear, $endYear] = explode('-', $schoolYear);

        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');

        if ($semester == 1) {
            $semesterStart = "$startYear-08-01";
            $semesterEnd = "$endYear-01-31";
        } else {
            $semesterStart = "$endYear-02-01";
            $semesterEnd = "$endYear-07-31";
        }

        $schoolYearStart = "$startYear-08-01";
        $schoolYearEnd = "$endYear-07-31";

        $getTimeStats = function($start = null, $end = null) {
            $dateCond = ($start && $end) ? "WHERE r.examination_date BETWEEN '$start' AND '$end'" : "";
            $sql = "
                SELECT 
                    CASE 
                        WHEN p.faculty IS NULL OR p.faculty = '' OR p.faculty = 'NULL' THEN 'Khác/Chưa xác định' 
                        ELSE p.faculty 
                    END AS faculty_name,
                    COUNT(*) AS total
                FROM medical_records r
                JOIN patients p ON p.patient_id = r.patient_id
                $dateCond
                GROUP BY faculty_name
                ORDER BY total DESC
            ";
            $res = mysqli_query($this->conn, $sql);
            return mysqli_fetch_all($res, MYSQLI_ASSOC);
        };

        $patientTimeStats = [
            'month' => $getTimeStats($monthStart, $monthEnd),
            'semester' => $getTimeStats($semesterStart, $semesterEnd),
            'year' => $getTimeStats($schoolYearStart, $schoolYearEnd),
            'all' => $getTimeStats()
        ];

        require __DIR__ . '/../views/admin/patient_dashboard.php';
    }

    public function dashboard()
    {
        $this->index();
    }

    // =========================
    // IMPORT CSV
    // =========================
    public function import()
    {
        if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
            die("Không có file upload");
        }

        $file = $_FILES['file']['tmp_name'];
        $fileName = $_FILES['file']['name'];

        $handle = fopen($file, "r");

        if (!$handle) {
            die("Không đọc được file CSV");
        }

        fgetcsv($handle); // skip header

        $conn = $this->conn;

        $firstRow = fgetcsv($handle, 1000, ",");
        if (!$firstRow) {
            die("File CSV không có dữ liệu");
        }

        $importType = mysqli_real_escape_string($conn, $firstRow[4]);

        // Kích hoạt ném Exception khi câu truy vấn SQL lỗi để try-catch hoạt động chuẩn
        $old_report_mode = mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        mysqli_begin_transaction($conn);

        try {
            // reset status
            mysqli_query($conn, "
                UPDATE patients
                SET status='inactive'
                WHERE patient_type='$importType'
            ");

            rewind($handle);
            fgetcsv($handle);

            $hasData = false;
            $rowCount = 0;

            while (($row = fgetcsv($handle, 1000, ",")) !== false) {
                $hasData = true;
                $rowCount++;

                $identifier   = mysqli_real_escape_string($conn, $row[1] ?? '');
                $patient_name = mysqli_real_escape_string($conn, $row[2] ?? '');
                $date_raw     = $row[3] ?? '';
                $patient_type = mysqli_real_escape_string($conn, $row[4] ?? '');
                $address      = mysqli_real_escape_string($conn, $row[5] ?? '');
                $blood_type   = mysqli_real_escape_string($conn, $row[6] ?? '');
                $faculty      = mysqli_real_escape_string($conn, $row[7] ?? '');

                $date_of_birth = !empty($date_raw)
                    ? date('Y-m-d', strtotime($date_raw))
                    : null;

                $check = mysqli_query($conn, "
                    SELECT patient_id FROM patients
                    WHERE identifier='$identifier'
                ");

                if (mysqli_num_rows($check) > 0) {

                    mysqli_query($conn, "
                        UPDATE patients SET
                            patient_name='$patient_name',
                            date_of_birth=" . ($date_of_birth ? "'$date_of_birth'" : "NULL") . ",
                            patient_type='$patient_type',
                            address='$address',
                            blood_type='$blood_type',
                            faculty='$faculty',
                            status='active'
                        WHERE identifier='$identifier'
                    ");

                } else {

                    mysqli_query($conn, "
                        INSERT INTO patients (
                            identifier, patient_name, date_of_birth,
                            patient_type, address, blood_type, faculty, status
                        )
                        VALUES (
                            '$identifier',
                            '$patient_name',
                            " . ($date_of_birth ? "'$date_of_birth'" : "NULL") . ",
                            '$patient_type',
                            '$address',
                            '$blood_type',
                            '$faculty',
                            'active'
                        )
                    ");
                }
            }

            fclose($handle);

            if (!$hasData) {
                throw new Exception("File CSV không có dữ liệu");
            }

            // =========================
            // SAVE IMPORT LOG (MỚI THÊM)
            // =========================
            $importedBy = $_SESSION['staff_name'] ?? 'unknown';

            mysqli_query($this->conn, "
                INSERT INTO patient_import_logs (file_name, imported_by, total_rows)
                VALUES (
                    '$fileName',
                    '$importedBy',
                    $rowCount
                )
            ");

            mysqli_commit($conn);
            mysqli_report($old_report_mode); // Trả lại cấu hình report cũ

        } catch (Exception $e) {
            mysqli_rollback($conn);
            mysqli_report($old_report_mode);
            fclose($handle);
            die("❌ Lỗi Import dữ liệu bệnh nhân: " . $e->getMessage());
        }

        $_SESSION['success'] = "Import dữ liệu bệnh nhân thành công!";

        header("Location: /quanlyphongyte/public/admin/patients/dashboard");
        exit;
    }
    public function importHistory()
    {
        $res = mysqli_query($this->conn, "
            SELECT *
            FROM patient_import_logs
            ORDER BY imported_at DESC
        ");

        $importLogs = mysqli_fetch_all($res, MYSQLI_ASSOC);

        require __DIR__ . '/../views/admin/patient_import_history.php';
    }

    public function create()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $error = $_SESSION['error'] ?? null;
        $old_input = $_SESSION['old_input'] ?? null;

        unset($_SESSION['error']);
        unset($_SESSION['old_input']);

        require_once __DIR__ . '/../views/patients/create.php';
    }

    public function store()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /quanlyphongyte/public/home");
            exit;
        }

        $errors = [];

        // Check required fields
        if (empty($_POST['identifier'])) $errors[] = "Mã định danh";
        if (empty($_POST['patient_name'])) $errors[] = "Họ và Tên";
        if (empty($_POST['date_of_birth'])) $errors[] = "Ngày sinh";
        if (empty($_POST['patient_type'])) $errors[] = "Phân loại";
        if (empty($_POST['address'])) $errors[] = "Địa chỉ";
        if (empty($_POST['cccd'])) $errors[] = "CCCD";
        if (empty($_POST['gmail'])) $errors[] = "Gmail";

        if (!empty($errors)) {
            $_SESSION['error'] = "Vui lòng điền đầy đủ các trường bắt buộc: " . implode(', ', $errors) . ".";
            $_SESSION['old_input'] = $_POST;
            header("Location: /quanlyphongyte/public/patients/create");
            exit;
        }

        require_once __DIR__ . '/../models/Patient.php';
        $model = new Patient();

        // Check if identifier already exists
        if ($model->checkIdentifierExists($_POST['identifier'])) {
            $_SESSION['error'] = "Mã định danh này đã tồn tại trong hệ thống.";
            $_SESSION['old_input'] = $_POST;
            header("Location: /quanlyphongyte/public/patients/create");
            exit;
        }

        // Create patient
        if ($model->create($_POST)) {
            $_SESSION['success'] = "Thêm bệnh nhân thành công!";
            header("Location: /quanlyphongyte/public/home");
            exit;
        } else {
            $_SESSION['error'] = "Đã xảy ra lỗi khi lưu thông tin bệnh nhân. Vui lòng thử lại.";
            $_SESSION['old_input'] = $_POST;
            header("Location: /quanlyphongyte/public/patients/create");
            exit;
        }
    }
}