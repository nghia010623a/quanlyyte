<?php
class Patient {

    private $conn;

    public function __construct() {
        if (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) {
            $this->conn = $GLOBALS['conn'];
        } else {
            require_once __DIR__ . '/../../config/database.php';
            $this->conn = $GLOBALS['conn'];
        }

        mysqli_set_charset($this->conn, "utf8mb4");
    }

    public function checkIdentifierExists($identifier) {
        $identifier = mysqli_real_escape_string($this->conn, $identifier);
        $sql = "SELECT patient_id FROM patients WHERE identifier = '$identifier'";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_num_rows($result) > 0;
    }

    public function create($data) {
        $identifier = mysqli_real_escape_string($this->conn, $data['identifier'] ?? '');
        $patient_name = mysqli_real_escape_string($this->conn, $data['patient_name'] ?? '');
        $date_of_birth = mysqli_real_escape_string($this->conn, $data['date_of_birth'] ?? '');
        $patient_type = mysqli_real_escape_string($this->conn, $data['patient_type'] ?? '');
        $address = mysqli_real_escape_string($this->conn, $data['address'] ?? '');
        $blood_type = mysqli_real_escape_string($this->conn, $data['blood_type'] ?? '');
        $faculty = mysqli_real_escape_string($this->conn, $data['faculty'] ?? '');
        $department = mysqli_real_escape_string($this->conn, $data['department'] ?? '');
        $notes = mysqli_real_escape_string($this->conn, $data['notes'] ?? '');
        $cccd = mysqli_real_escape_string($this->conn, $data['cccd'] ?? '');
        $gmail = mysqli_real_escape_string($this->conn, $data['gmail'] ?? '');
        $status = 'active';

        $dob_value = !empty($date_of_birth) ? "'$date_of_birth'" : "NULL";

        $sql = "
            INSERT INTO patients (
                identifier,
                patient_name,
                date_of_birth,
                patient_type,
                address,
                blood_type,
                faculty,
                department,
                notes,
                status,
                cccd,
                gmail
            )
            VALUES (
                '$identifier',
                '$patient_name',
                $dob_value,
                '$patient_type',
                '$address',
                '$blood_type',
                '$faculty',
                '$department',
                '$notes',
                '$status',
                '$cccd',
                '$gmail'
            )
        ";

        return mysqli_query($this->conn, $sql);
    }
}
?>
