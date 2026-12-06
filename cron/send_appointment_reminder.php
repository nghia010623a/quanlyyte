<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/quanlyphongyte/app/models/Appointment.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/quanlyphongyte/app/services/MailService.php';

$model = new Appointment();
$mailService = new MailService();

$today = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));

$result = $model->getReminderList($today, $tomorrow);

?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Cron Mail Dashboard</title>

<style>
body{
    font-family: 'Segoe UI', Arial;
    background: linear-gradient(135deg,#eef2ff,#f8fafc);
    margin:0;
}

/* CONTAINER */
.container{
    max-width:1100px;
    margin:40px auto;
    padding:20px;
}

/* CARD */
.card{
    background:#fff;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    overflow:hidden;
}

/* HEADER */
.header{
    background:#2563eb;
    color:#fff;
    padding:18px 20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header h2{
    margin:0;
    font-size:18px;
}

.badge-title{
    background:rgba(255,255,255,0.2);
    padding:5px 12px;
    border-radius:20px;
    font-size:12px;
}

/* TABLE */
.table-wrap{
    padding:15px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    text-align:left;
    padding:12px;
    background:#f1f5f9;
    font-size:13px;
}

td{
    padding:12px;
    border-bottom:1px solid #eee;
    font-size:14px;
}

tr:hover{
    background:#f9fafb;
}

/* BADGE */
.badge{
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
    display:inline-block;
}

.ok{
    background:#dcfce7;
    color:#16a34a;
}

.fail{
    background:#fee2e2;
    color:#dc2626;
}

.send24{
    background:#dbeafe;
    color:#1d4ed8;
}

.send2{
    background:#fef3c7;
    color:#b45309;
}

.skip{
    background:#e5e7eb;
    color:#6b7280;
}

/* FOOTER */
.footer{
    padding:10px 15px;
    font-size:12px;
    color:#64748b;
    background:#f8fafc;
}

/* SMALL ANIMATION */
.dot::after{
    content:"...";
    animation: blink 1s infinite;
}

@keyframes blink{
    0%{opacity:1}
    50%{opacity:0.3}
    100%{opacity:1}
}
</style>

</head>

<body>

<div class="container">
<div class="card">

    <div class="header">
        <h2>📨 Cron Mail Reminder System</h2>
        <div class="badge-title">AUTO RUN</div>
    </div>

    <div class="table-wrap">

    <table>
        <tr>
            <th>Bệnh nhân</th>
            <th>Email</th>
            <th>Ngày</th>
            <th>Giờ</th>
            <th>Trạng thái</th>
        </tr>

<?php

$now = time();

while ($row = mysqli_fetch_assoc($result)) {

    $time = strtotime($row['appointment_date'].' '.$row['appointment_time']);
    $diff = $time - $now;

    $statusText = "SKIP";
    $class = "skip";
    $sent = false;

    // =====================
    // LOGIC 24H / 2H
    // =====================
    if ($diff <= 86400 && $diff > 7200) {
        $statusText = "24H REMINDER";
        $class = "send24";
        $sent = true;
    }

    if ($diff <= 7200 && $diff > 0) {
        $statusText = "2H REMINDER";
        $class = "send2";
        $sent = true;
    }

    // =====================
    // SEND MAIL
    // =====================
 if ($sent) {

    $email_body = "
<div style='font-family:Arial;
            max-width:700px;
            margin:auto;
            border:1px solid #e5e7eb;
            border-radius:12px;
            overflow:hidden'>

    <div style='background:#2563eb;
                color:white;
                padding:15px'>
        <h2 style='margin:0'>
            🏥 NHẮC LỊCH TÁI KHÁM
        </h2>
    </div>

    <div style='padding:20px'>

        <h3 style='color:#2563eb'>
            👤 THÔNG TIN BỆNH NHÂN
        </h3>

        <table style='width:100%;border-collapse:collapse'>
            <tr>
                <td><b>Họ tên</b></td>
                <td>{$row['patient_name']}</td>
            </tr>

            <tr>
                <td><b>Ngày sinh</b></td>
                <td>{$row['date_of_birth']}</td>
            </tr>

            <tr>
                <td><b>CCCD</b></td>
                <td>{$row['cccd']}</td>
            </tr>

            <tr>
                <td><b>Địa chỉ</b></td>
                <td>{$row['address']}</td>
            </tr>

            <tr>
                <td><b>Nhóm máu</b></td>
                <td>{$row['blood_type']}</td>
            </tr>

            <tr>
                <td><b>Khoa</b></td>
                <td>{$row['department']}</td>
            </tr>
        </table>

        <hr>

        <h3 style='color:#2563eb'>
            📅 THÔNG TIN LỊCH HẸN
        </h3>

        <table style='width:100%;border-collapse:collapse'>
            <tr>
                <td><b>Ngày khám</b></td>
                <td>{$row['appointment_date']}</td>
            </tr>

            <tr>
                <td><b>Giờ khám</b></td>
                <td>{$row['appointment_time']}</td>
            </tr>

            <tr>
                <td><b>Ghi chú</b></td>
                <td>{$row['note']}</td>
            </tr>
        </table>

        <div style='margin-top:20px;
                    padding:12px;
                    background:#fef2f2;
                    color:#dc2626;
                    border-radius:8px'>
            ⚠️ Vui lòng đến đúng giờ để tránh bị đánh dấu vắng mặt.
        </div>

    </div>

    <div style='background:#f8fafc;
                padding:12px;
                text-align:center;
                color:#64748b'>
        Hệ thống Quản lý Phòng Y tế HVNH
    </div>

</div>
";

    $ok = $mailService->send(
        $row['gmail'],
        "📅 Nhắc lịch tái khám",
        $email_body
    );

    if ($ok) {
        $statusText = "SENT SUCCESS";
        $class = "ok";
    } else {
        $statusText = "SEND FAILED";
        $class = "fail";
    }
}

    echo "
    <tr>
        <td>{$row['patient_name']}</td>
        <td>{$row['gmail']}</td>
        <td>{$row['appointment_date']}</td>
        <td>{$row['appointment_time']}</td>
        <td><span class='badge $class'>$statusText</span></td>
    </tr>
    ";
}
?>

    </table>

    </div>

    <div class="footer">
        ✔ System executed at: <?= date('Y-m-d H:i:s') ?>
    </div>

</div>
</div>

</body>
</html>