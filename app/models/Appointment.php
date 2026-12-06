<?php

class Appointment {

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

    // ===== TẠO LỊCH =====
    public function create($data) {

        $patient_id = $data['patient_id'];
        $date = $data['appointment_date'];
        $time = $data['appointment_time'];
        $note = isset($data['note']) ? $data['note'] : '';

        $sql = "
            INSERT INTO appointments
            (patient_id, appointment_date, appointment_time, status, note)
            VALUES
            (
                '$patient_id',
                '$date',
                '$time',
                'pending',
                '$note'
            )
        ";

        return mysqli_query($this->conn, $sql);
    }


    // ===== LẤY DANH SÁCH =====
    public function getAll() {

        $sql = "
            SELECT 
                appointments.*,
                patients.patient_name
            FROM appointments
            LEFT JOIN patients 
            ON appointments.patient_id = patients.patient_id
            ORDER BY appointment_date ASC, appointment_time ASC
        ";

        return mysqli_query($this->conn, $sql);
    }


    // ===== CẬP NHẬT TRẠNG THÁI =====
    public function updateStatus($id, $status) {

        $sql = "
            UPDATE appointments
            SET status = '$status'
            WHERE appointment_id = $id
        ";

        return mysqli_query($this->conn, $sql);
    }


    // ===== LẤY THEO ID (phòng khi cần) =====
    public function findById($id) {

        $sql = "
            SELECT * FROM appointments
            WHERE appointment_id = $id
        ";

        $result = mysqli_query($this->conn, $sql);

        return mysqli_fetch_assoc($result);
    }


    // ===== XÓA (optional) =====
    public function delete($id) {

        $sql = "
            DELETE FROM appointments
            WHERE appointment_id = $id
        ";

        return mysqli_query($this->conn, $sql);
    }
   public function getReminderList($today, $tomorrow) {

    $sql = "
        SELECT 
            a.*,
            p.patient_name,
            p.date_of_birth,
            p.cccd,
            p.address,
            p.blood_type,
            p.department,
            p.gmail
        FROM appointments a
        JOIN patients p ON a.patient_id = p.patient_id
        WHERE a.status = 'pending'
        AND (a.appointment_date = '$today' OR a.appointment_date = '$tomorrow')
    ";

    return mysqli_query($this->conn, $sql);
}
}