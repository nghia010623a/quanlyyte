<?php
class Staff {

    private $conn;

    public function __construct()
    {
        if (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) {
            $this->conn = $GLOBALS['conn'];
        } else {
            require_once __DIR__ . '/../../config/database.php';
            $this->conn = $GLOBALS['conn'];
        }

        if ($this->conn->connect_error) {
            die("DB error: " . $this->conn->connect_error);
        }
    }
    public function patientAjax()
{
    header('Content-Type: application/json; charset=utf-8');

    require_once __DIR__ . "/../models/Staff.php";

    $model = new Staff();

    $id = $_GET['id'] ?? 0;

    $patient = $model->getPatient($id);
    $records = [];
    $medicines = [];

    if ($patient) {

        $result = $model->getMedicalRecords($id);
        while ($row = mysqli_fetch_assoc($result)) {
            $records[] = $row;
        }

        $medicineResult = $model->getRecentMedicines($id);
        while ($row = mysqli_fetch_assoc($medicineResult)) {
            $medicines[] = $row;
        }
    }

    echo json_encode([
        "patient" => $patient,
        "records" => $records,
        "medicines" => $medicines
    ]);
}

    public function getPatient($id)
    {
        $sql = "SELECT * FROM patients WHERE patient_id = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) die($this->conn->error);

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function getMedicalRecords($id)
    {
        $sql = "SELECT * FROM medical_records WHERE patient_id = ? ORDER BY examination_date DESC";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) die($this->conn->error);

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function getRecentMedicines($id)
{
    $sql = "
        SELECT 
            me.export_id,
            me.export_date,
            m.medicine_name,
            ed.quantity,
            ed.dosage,
            ed.unit
        FROM medicine_exports me
        JOIN medical_records mr ON me.record_id = mr.record_id
        JOIN export_details ed ON me.export_id = ed.export_id
        JOIN medicines m ON ed.medicine_id = m.medicine_id
        WHERE mr.patient_id = ?
        ORDER BY me.export_date DESC
        LIMIT 10
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result();
}

    public function getAllStaff() {
        $sql = "
            SELECT s.*, u.username, u.role
            FROM staff s
            LEFT JOIN users u ON s.staff_id = u.staff_id
            ORDER BY s.staff_id DESC
        ";
        $result = $this->conn->query($sql);
        $data = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getStaffById($id) {
        $sql = "
            SELECT s.*, u.username, u.role
            FROM staff s
            LEFT JOIN users u ON s.staff_id = u.staff_id
            WHERE s.staff_id = ?
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function checkEmailExists($email, $exclude_id = null) {
        $sql = "SELECT staff_id FROM staff WHERE email = ?";
        if ($exclude_id) {
            $sql .= " AND staff_id <> ?";
        }
        $stmt = $this->conn->prepare($sql);
        if ($exclude_id) {
            $stmt->bind_param("si", $email, $exclude_id);
        } else {
            $stmt->bind_param("s", $email);
        }
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function checkPhoneExists($phone, $exclude_id = null) {
        $sql = "SELECT staff_id FROM staff WHERE phone = ?";
        if ($exclude_id) {
            $sql .= " AND staff_id <> ?";
        }
        $stmt = $this->conn->prepare($sql);
        if ($exclude_id) {
            $stmt->bind_param("si", $phone, $exclude_id);
        } else {
            $stmt->bind_param("s", $phone);
        }
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function checkUsernameExists($username, $exclude_staff_id = null) {
        $sql = "SELECT user_id FROM users WHERE username = ?";
        if ($exclude_staff_id) {
            $sql .= " AND staff_id <> ?";
        }
        $stmt = $this->conn->prepare($sql);
        if ($exclude_staff_id) {
            $stmt->bind_param("si", $username, $exclude_staff_id);
        } else {
            $stmt->bind_param("s", $username);
        }
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function createStaff($data) {
        $sql = "INSERT INTO staff (staff_name, email, phone, position) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $data['staff_name'], $data['email'], $data['phone'], $data['position']);
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }

    public function updateStaff($id, $data) {
        $sql = "UPDATE staff SET staff_name = ?, email = ?, phone = ?, position = ? WHERE staff_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssi", $data['staff_name'], $data['email'], $data['phone'], $data['position'], $id);
        return $stmt->execute();
    }

    public function hasAssociatedRecords($staff_id) {
        $sql = "SELECT record_id FROM medical_records WHERE staff_id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $staff_id);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function deleteStaff($id) {
        // Delete user first (due to FK constraint)
        $sqlUser = "DELETE FROM users WHERE staff_id = ?";
        $stmtUser = $this->conn->prepare($sqlUser);
        $stmtUser->bind_param("i", $id);
        $stmtUser->execute();

        // Delete staff
        $sqlStaff = "DELETE FROM staff WHERE staff_id = ?";
        $stmtStaff = $this->conn->prepare($sqlStaff);
        $stmtStaff->bind_param("i", $id);
        return $stmtStaff->execute();
    }

    public function createUser($username, $password, $role, $staff_id) {
        $sql = "INSERT INTO users (username, password, role, staff_id) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssi", $username, $password, $role, $staff_id);
        return $stmt->execute();
    }

    public function updateUserAccount($staff_id, $username, $role) {
        $sql = "UPDATE users SET username = ?, role = ? WHERE staff_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $username, $role, $staff_id);
        return $stmt->execute();
    }

    public function updatePassword($staff_id, $password) {
        $sql = "UPDATE users SET password = ? WHERE staff_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $password, $staff_id);
        return $stmt->execute();
    }

    public function deleteUserAccount($staff_id) {
        $sql = "DELETE FROM users WHERE staff_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $staff_id);
        return $stmt->execute();
    }

    public function getStaffStats($from_date = null, $to_date = null) {
        $cond = "";
        $params = [];
        $types = "";

        if (!empty($from_date)) {
            $cond .= " AND mr.examination_date >= ?";
            $params[] = $from_date;
            $types .= "s";
        }
        if (!empty($to_date)) {
            $cond .= " AND mr.examination_date <= ?";
            $params[] = $to_date;
            $types .= "s";
        }

        $sql = "
            SELECT s.staff_id, s.staff_name, COUNT(mr.record_id) AS total_records
            FROM staff s
            LEFT JOIN medical_records mr ON s.staff_id = mr.staff_id $cond
            GROUP BY s.staff_id, s.staff_name
            ORDER BY total_records DESC
        ";

        $stmt = $this->conn->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }
}
?>