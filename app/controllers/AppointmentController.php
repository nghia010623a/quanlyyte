<?php

class AppointmentController {

    // ===== DANH SÁCH LỊCH HẸN =====
    public function index() {

        require_once __DIR__ . '/../models/Appointment.php';

        $model = new Appointment();
        $result = $model->getAll();

        $appointments = [];

        require_once __DIR__ . '/../../config/database.php';
        $conn = $GLOBALS['conn'];

        $now = date('Y-m-d H:i:s');

        while ($row = mysqli_fetch_assoc($result)) {

            // =========================
            // AUTO CHECK MISSED
            // =========================
            if (
                $row['status'] == 'pending' &&
                strtotime($row['appointment_date'] . ' ' . $row['appointment_time']) < strtotime($now)
            ) {
                $row['status'] = 'missed';

                mysqli_query($conn,
                    "UPDATE appointments 
                     SET status='missed'
                     WHERE appointment_id=" . $row['appointment_id']
                );
            }

            $appointments[] = $row;
        }

        require_once __DIR__ . '/../views/appointments/index.php';
    }


    // ===== FORM TẠO LỊCH =====
    public function create() {
        require_once __DIR__ . '/../views/appointments/create.php';
    }


    // ===== LƯU LỊCH =====
    public function store() {

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            require_once __DIR__ . '/../models/Appointment.php';

            $model = new Appointment();
            $model->create($_POST);
        }

        header("Location: /quanlyphongyte/public/appointments");
    }


    // ===== DONE =====
    public function complete() {

        require_once __DIR__ . '/../models/Appointment.php';

        $model = new Appointment();

        $id = $_GET['id'];

        $model->updateStatus($id, 'completed');

        header("Location: /quanlyphongyte/public/appointments");
    }


    // ===== CANCEL =====
    public function cancel() {

        require_once __DIR__ . '/../models/Appointment.php';

        $model = new Appointment();

        $id = $_GET['id'];

        $model->updateStatus($id, 'cancelled');

        header("Location: /quanlyphongyte/public/appointments");
    }


    // ===== GENERIC UPDATE STATUS =====
    public function updateStatus() {

        $id = $_GET['id'];
        $status = $_GET['status'];

        require_once __DIR__ . '/../../config/database.php';
        $conn = $GLOBALS['conn'];

        mysqli_query($conn,
            "UPDATE appointments 
             SET status='$status'
             WHERE appointment_id=$id"
        );

        header("Location: /quanlyphongyte/public/appointments");
    }
    public function sendReminderMail() {

    require_once __DIR__ . '/../models/Appointment.php';
    require_once __DIR__ . '/../services/MailService.php';

    $model = new Appointment();
    $mailService = new MailService();

    $today = date('Y-m-d');
    $tomorrow = date('Y-m-d', strtotime('+1 day'));

    $result = $model->getReminderList($today, $tomorrow);

    while ($row = mysqli_fetch_assoc($result)) {

        // =========================
        // TÍNH THỜI GIAN CÒN LẠI
        // =========================
        $appointmentTime = strtotime($row['appointment_date'] . ' ' . $row['appointment_time']);
        $now = time();
        $diff = $appointmentTime - $now;
        

    $email_body = "
<div style='font-family:Arial; border:1px solid #ddd; padding:15px; border-radius:10px'>

<h2 style='color:#007bff'>🏥 NHẮC LỊCH TÁI KHÁM</h2>

<hr>

<h3>👤 THÔNG TIN BỆNH NHÂN</h3>
<ul>
    <li><b>Họ tên:</b> {$row['patient_name']}</li>
    <li><b>Ngày sinh:</b> {$row['date_of_birth']}</li>
    <li><b>CCCD:</b> {$row['cccd']}</li>
    <li><b>Địa chỉ:</b> {$row['address']}</li>
    <li><b>Nhóm máu:</b> {$row['blood_type']}</li>
    <li><b>Khoa:</b> {$row['department']}</li>
</ul>

<h3>📅 THÔNG TIN LỊCH HẸN</h3>
<ul>
    <li><b>Ngày khám:</b> {$row['appointment_date']}</li>
    <li><b>Giờ khám:</b> {$row['appointment_time']}</li>
    <li><b>Ghi chú:</b> {$row['note']}</li>
</ul>

<hr>

<p style='color:red; font-weight:bold'>
⚠️ Vui lòng đến đúng giờ để tránh bị đánh dấu vắng mặt (Missed)
</p>

</div>
";

        // =========================
        // ⏰ NHẮC TRƯỚC 24H
        // =========================
        if ($diff <= 86400 && $diff > 7200) {

            $mailService->send(
                $row['gmail'],
                "📅 Nhắc lịch tái khám (24h)",
                $email_body
            );
        }

        // =========================
        // ⏰ NHẮC TRƯỚC 2H
        // =========================
        if ($diff <= 7200 && $diff > 0) {

            $mailService->send(
                $row['gmail'],
                "⏰ Nhắc lịch tái khám (2h)",
                $email_body
            );
        }
    }
   }
}