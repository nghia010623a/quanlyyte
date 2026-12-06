<?php
require_once "../config/database.php";

class MedicalReport {
    private $conn;

    public function __construct() {
        $this->conn = mysqli_connect("localhost","root","","qlphongyte");
    }

    // Lấy tất cả
    public function getAll() {

    $sql = "
        SELECT 
            b.*,
            a.patient_name,
            c.staff_name

        FROM patients a
        JOIN medical_records b 
        ON a.patient_id = b.patient_id

        JOIN staff c
        ON b.staff_id = c.staff_id

        ORDER BY b.record_id DESC
    ";

    $result = $this->conn->query($sql);

    $data = [];

    while($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    return $data;
}
    // Tìm theo ID
    public function find($id) {
        global $conn;

        $sql = "SELECT * FROM medical_records WHERE record_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

   public function searchByPatientName($keyword)
{
    $sql = "
        SELECT 
            mr.*,
            p.patient_name,
            s.staff_name

        FROM medical_records mr

        JOIN patients p
        ON mr.patient_id = p.patient_id

        JOIN staff s
        ON mr.staff_id = s.staff_id

        WHERE p.patient_name LIKE '%$keyword%' 
        OR s.staff_name LIKE '%$keyword%'
        OR mr.examination_date LIKE '%$keyword%'

        ORDER BY mr.examination_date DESC
    ";

    $result = $this->conn->query($sql);

    $data = [];

    while($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    return $data;
}

    // Thêm mới
    public function insert($patient_id, $staff_id, $diagnosis, $symptoms, $examination_date) {
        global $conn;

        $sql = "INSERT INTO medical_records 
        (patient_id, staff_id, diagnosis, symptoms, examination_date, updated_at)
        VALUES (?, ?, ?, ?, ?, NOW())";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisss", $patient_id, $staff_id, $diagnosis, $symptoms, $examination_date);

        return $stmt->execute();
    }

    // Cập nhật
    public function update($id, $patient_id, $staff_id, $diagnosis, $symptoms, $examination_date) {
        global $conn;

        $sql = "UPDATE medical_records SET
            patient_id = ?,
            staff_id = ?,
            diagnosis = ?,
            symptoms = ?,
            examination_date = ?,
            updated_at = NOW()
            WHERE record_id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisssi", $patient_id, $staff_id, $diagnosis, $symptoms, $examination_date, $id);

        return $stmt->execute();
    }

    // Xóa
    public function delete($id) {
        global $conn;

        $sql = "DELETE FROM medical_records WHERE record_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // Log lịch sử chỉnh sửa (FIX CHUẨN THEO DB)
    public function insertLog($record_id, $old_diagnosis, $old_symptoms, $updated_by) {
        global $conn;

        $sql = "INSERT INTO medical_record_logs
        (record_id, old_diagnosis, old_symptoms, updated_by, updated_at)
        VALUES (?, ?, ?, ?, NOW())";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issi", $record_id, $old_diagnosis, $old_symptoms, $updated_by);

        return $stmt->execute();
    }
    public function getDetail($id)
{
    $sql = "
    SELECT mr.*, 
           p.identifier, p.patient_name, p.faculty, p.blood_type,
           s.staff_name
    FROM medical_records mr
    JOIN patients p ON mr.patient_id = p.patient_id
    JOIN staff s ON mr.staff_id = s.staff_id
    WHERE mr.record_id = ?
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}
public function getPrescriptions($id)
{
    $sql = "
    SELECT me.export_id, me.export_date,
           m.medicine_name, ed.quantity, ed.dosage, ed.unit
    FROM medicine_exports me
    JOIN export_details ed ON me.export_id = ed.export_id
    JOIN medicines m ON ed.medicine_id = m.medicine_id
    WHERE me.record_id = ?
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result();
}
}
?>