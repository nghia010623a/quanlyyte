<?php

class StaffController
{
    public function index()
    {
        require "../app/views/staff/home.php";
    }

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

        // bỏ header
        fgetcsv($handle);

    
        require_once __DIR__ . '/../../config/database.php';
        $conn = $GLOBALS['conn'];
        if (!$conn) {
            die("Kết nối DB thất bại");
        }

        mysqli_set_charset($conn, "utf8mb4");

        // đọc thử dòng đầu tiên
        $firstRow = fgetcsv($handle, 1000, ",");

        if(!$firstRow){
            die("File CSV không có dữ liệu");
        }

        $importType = mysqli_real_escape_string($conn, $firstRow[4]);

        // import mới -> reset toàn bộ về inactive
        mysqli_query($conn, "
            UPDATE patients
            SET status='inactive' WHERE patient_type='$importType'
        ");

        rewind($handle);
        fgetcsv($handle);
        $hasData = false;
        while (($row = fgetcsv($handle, 1000, ",")) !== false) {
            $hasData = true;

            $colCount = count($row);

            // === CHUẨN HOÁ DỮ LIỆU ===
            $identifier   = mysqli_real_escape_string($conn, $row[1] ?? '');
            $patient_name = mysqli_real_escape_string($conn, $row[2] ?? '');
            $date_raw     = $row[3] ?? '';
            $patient_type = mysqli_real_escape_string($conn, $row[4] ?? '');
            $address      = mysqli_real_escape_string($conn, $row[5] ?? '');
            $blood_type   = mysqli_real_escape_string($conn, $row[6] ?? '');
            $faculty      = mysqli_real_escape_string($conn, $row[7] ?? '');

            $department = null;
            $notes = '';

            // === PHÂN BIỆT CÁN BỘ / SINH VIÊN ===
            if ($colCount >=12) {
                // cán bộ
                $department = mysqli_real_escape_string($conn, $row[8] ?? '');
                $notes      = mysqli_real_escape_string($conn, $row[9] ?? '');
                $cccd  = mysqli_real_escape_string($conn, $row[10] ?? '');
                $gmail = mysqli_real_escape_string($conn, $row[11] ?? '');
            } else {
                // sinh viên
                $notes = mysqli_real_escape_string($conn, $row[8] ?? '');
                $cccd  = mysqli_real_escape_string($conn, $row[9] ?? '');
                $gmail = mysqli_real_escape_string($conn, $row[10] ?? '');
            }

            // === XỬ LÝ NGÀY SINH ===
            $date_of_birth = null;
            if (!empty($date_raw)) {
                $time = strtotime($date_raw);
                if ($time !== false) {
                    $date_of_birth = date('Y-m-d', $time);
                }
            }

            // === BUILD VALUE INSERT ===
            // kiểm tra identifier đã tồn tại chưa
$check = mysqli_query(
    $conn,
    "SELECT patient_id FROM patients 
     WHERE identifier='$identifier'"
);

if(mysqli_num_rows($check) > 0){

    // đã tồn tại -> update + active
    mysqli_query($conn,"
        UPDATE patients SET
           patient_name='$patient_name',
            date_of_birth=" . ($date_of_birth ? "'$date_of_birth'" : "NULL") . ",
            patient_type='$patient_type',
            address='$address',
            blood_type='$blood_type',
            faculty='$faculty',
            department=" . ($department ? "'$department'" : "NULL") . ",
            cccd='$cccd',
            gmail='$gmail',
            status='active'
    ");

}else{

    // chưa tồn tại -> insert mới
    mysqli_query($conn,"
        INSERT INTO patients
        (
            identifier,
            patient_name,
            date_of_birth,
            patient_type,
            address,
            blood_type,
            faculty,
            department,
            notes,
            cccd,
            gmail,
            status
        )
        VALUES
        (
            '$identifier',
            '$patient_name',
            " . ($date_of_birth ? "'$date_of_birth'" : "NULL") . ",
            '$patient_type',
            '$address',
            '$blood_type',
            '$faculty',
            " . ($department ? "'$department'" : "NULL") . ",
            '$notes',
            '$cccd',
            '$gmail',
            'active'
        )
    ");

}
        }

        if (!$hasData) {
    die("File CSV không có dữ liệu");
}

        fclose($handle);

        header("Location: /quanlyphongyte/public/admin/patient_dashboard");
        exit;
    }
    public function patientAjax()
{
    require_once __DIR__ . "/../models/Staff.php";

    $model = new Staff();

    $id = $_GET['id'];

    $patient = $model->getPatient($id);

    $records = [];

    $result = $model->getMedicalRecords($id);
    $medicines = [];
    while($row = mysqli_fetch_assoc($result)){
        $records[] = $row;
    }

    $medicineResult = $model->getRecentMedicines($id);

    while($row = mysqli_fetch_assoc($medicineResult)){
        $medicines[] = $row;
    }


    echo json_encode([
        "patient" => $patient,
        "records" => $records,
        "medicines" => $medicines
    ]);
}

}