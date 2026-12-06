<?php

class AdminController
{
    private $conn;

    public function __construct(?mysqli $conn = null)
    {
        if ($conn instanceof mysqli) {
            $this->conn = $conn;
        } elseif (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) {
            $this->conn = $GLOBALS['conn'];
        } else {
            require_once __DIR__ . '/../../config/database.php';
            $this->conn = $GLOBALS['conn'];
        }

        if (!$this->conn) {
            die("Kết nối CSDL thất bại");
        }

        mysqli_set_charset($this->conn, "utf8mb4");
    }
    // IMPORt
    public function import()
{
    if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
        die("Không có file upload");
    }

    $file = $_FILES['file']['tmp_name'];
    $handle = fopen($file, "r");

    if (!$handle) {
        die("Không đọc được file CSV");
    }

    fgetcsv($handle);

    $conn = $this->conn; // ✔ dùng connection chuẩn

    $firstRow = fgetcsv($handle, 1000, ",");
    if (!$firstRow) {
        die("File CSV không có dữ liệu");
    }

    $importType = mysqli_real_escape_string($conn, $firstRow[4]);

    // reset status theo loại
    mysqli_query($conn, "
        UPDATE patients
        SET status='inactive'
        WHERE patient_type='$importType'
    ");

    rewind($handle);
    fgetcsv($handle);

    $hasData = false;

    while (($row = fgetcsv($handle, 1000, ",")) !== false) {
        $hasData = true;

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

            // ✔ UPDATE CÓ WHERE (FIX BUG LỚN)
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

    session_start();
    $_SESSION['success'] = "Import dữ liệu bệnh nhân thành công!";


    if (!$hasData) {
        die("File CSV không có dữ liệu");
    }

    // ✔ redirect đúng ADMIN
   header("Location: /quanlyphongyte/public/admin/patients/dashboard");
    exit;
}
    /* ==========================
       DASHBOARD
    ========================== */
    public function dashboard()
    {
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        $today = date('Y-m-d');

        // ======================
        // THỐNG KÊ
        // ======================
        $totalPatient = $this->count("SELECT COUNT(*) AS total FROM patients");

        $todayVisit = $this->count("
            SELECT COUNT(*) AS total 
            FROM appointments 
            WHERE appointment_date = '$today'
        ");

        $totalMedicine = $this->count("SELECT COUNT(*) AS total FROM medicines");

        $totalStaff = $this->count("SELECT COUNT(*) AS total FROM staff");

        // ======================
        // LỊCH KHÁM GẦN NHẤT
        // ======================
        $recentAppointments = $this->fetchAll("
            SELECT p.patient_name, a.appointment_date, a.appointment_time, a.status
            FROM appointments a
            LEFT JOIN patients p ON a.patient_id = p.patient_id
            ORDER BY a.appointment_date DESC, a.appointment_time DESC
            LIMIT 5
        ");

        // ======================
        // BỆNH ÁN MỚI NHẤT
        // ======================
        $recentRecords = $this->fetchAll("
            SELECT p.patient_name, m.diagnosis, m.examination_date
            FROM medical_records m
            LEFT JOIN patients p ON m.patient_id = p.patient_id
            ORDER BY m.record_id DESC
            LIMIT 5
        ");

        // ======================
        // THUỐC SẮP HẾT HẠN (FIX ĐÚNG TABLE)
        // ======================
        $expiredMedicines = $this->fetchAll("
            SELECT 
                medicine_name,
                expiry_date,
                quantity,
                unit
            FROM medicine_import_detail
            WHERE DATEDIFF(expiry_date, CURDATE()) <= 30
            ORDER BY expiry_date ASC
            LIMIT 5
        ");

        require "../app/views/admin/dashboard.php";
    }

    /* ==========================
       HELPER
    ========================== */
    private function fetchAll($sql)
    {
        $result = mysqli_query($this->conn, $sql);

        if (!$result) {
            die("SQL Error: " . mysqli_error($this->conn));
        }

        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    private function count($sql)
    {
        $result = mysqli_query($this->conn, $sql);

        if (!$result) {
            die("SQL Error: " . mysqli_error($this->conn));
        }

        return mysqli_fetch_assoc($result)['total'] ?? 0;
    }

    private function fetchOne($sql)
    {
        $result = mysqli_query($this->conn, $sql);

        if (!$result) {
            die("SQL Error: " . mysqli_error($this->conn));
        }

        return mysqli_fetch_assoc($result);
    }
}