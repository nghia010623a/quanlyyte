<?php
require_once __DIR__ . '/../../../config/database.php';
$conn = $GLOBALS['conn'];

date_default_timezone_set('Asia/Ho_Chi_Minh');
$today = date('Y-m-d');

/* ================= TODAY NOTIFICATION ================= */
$todayList = [];

$sqlBell = "
SELECT
    a.patient_id,
    p.patient_name,
    a.appointment_time,
    a.status,
    (
        SELECT mr.record_id
        FROM medical_records mr
        WHERE mr.patient_id = p.patient_id
        ORDER BY mr.examination_date DESC
        LIMIT 1
    ) AS record_id
FROM appointments a
LEFT JOIN patients p
    ON a.patient_id = p.patient_id
WHERE DATE(a.appointment_date) = '$today'
ORDER BY a.appointment_time ASC
";
$resultBell = mysqli_query($conn, $sqlBell);

while ($row = mysqli_fetch_assoc($resultBell)) {
    $todayList[] = $row;
}

$countToday = count($todayList);

/* ================= ALL APPOINTMENTS ================= */
/* ================= FILTER ================= */

$from_date = $_GET['from_date'] ?? '';
$to_date   = $_GET['to_date'] ?? '';

$sql = "
SELECT
    a.appointment_id,
    a.patient_id,
    p.patient_name,
    a.appointment_date,
    a.appointment_time,
    a.status
FROM appointments a
LEFT JOIN patients p
    ON a.patient_id = p.patient_id
WHERE 1=1
";

if (!empty($from_date)) {

    $from_date = mysqli_real_escape_string(
        $conn,
        $from_date
    );

    $sql .= "
        AND a.appointment_date >= '$from_date'
    ";
}

if (!empty($to_date)) {

    $to_date = mysqli_real_escape_string(
        $conn,
        $to_date
    );

    $sql .= "
        AND a.appointment_date <= '$to_date'
    ";
}

$sql .= "
ORDER BY
    a.appointment_date DESC,
    a.appointment_time ASC
";

$result = mysqli_query($conn, $sql);

$appointments = [];
while ($row = mysqli_fetch_assoc($result)) {
    $appointments[] = $row;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lịch hẹn</title>

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
:root {
    --primary: #003366;       /* Navy - Học viện Ngân hàng */
    --accent: #0d9488;        /* Teal - Y tế */
    --accent-hover: #0f766e;
    --dark: #0f172a;          /* Slate 900 */
    --sidebar-bg: #0f172a;
    --bg: #f8fafc;            /* Slate 50 */
    --border: #e2e8f0;        /* Slate 200 */
    --text-main: #1e293b;     /* Slate 800 */
    --text-muted: #64748b;    /* Slate 500 */
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Be Vietnam Pro', sans-serif;
    background: var(--bg);
    color: var(--text-main);
}

/* ================= SIDEBAR ================= */
.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    background: linear-gradient(180deg, #003366 0%, #00529c 100%);
    display: flex;
    flex-direction: column;
    padding: 24px 16px;
    box-shadow: 4px 0 15px rgba(0, 51, 102, 0.05);
    z-index: 100;
}

.sidebar-logo {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-bottom: 20px;
    margin-bottom: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.logo-circle {
    width: 76px;
    height: 76px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    margin-bottom: 12px;
    border: 2px solid rgba(255, 255, 255, 0.2);
}

.logo-circle img {
    width: 75%;
    height: 75%;
    object-fit: contain;
}

.sidebar-logo span {
    color: white;
    font-weight: 700;
    font-size: 15px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    margin-bottom: 6px;
    border-radius: 10px;
    text-decoration: none;
    color: #cbd5e1;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.sidebar a:hover {
    background: rgba(255, 255, 255, 0.08);
    color: white;
    transform: translateX(3px);
}

.sidebar a.active {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    font-weight: 600;
}

.sidebar a.logout {
    margin-top: auto;
    background: rgba(239, 68, 68, 0.1);
    color: #fca5a5;
}

.sidebar a.logout:hover {
    background: #ef4444;
    color: white;
    transform: none;
}

/* ================= MAIN ================= */
.main {
    margin-left: 250px;
    min-height: 100vh;
}

/* ================= HEADER ================= */
.header {
    height: 70px;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
    color: var(--text-main);
    border-bottom: 1px solid var(--border);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
}

.nav {
    display: flex;
    align-items: center;
    gap: 24px;
}

.nav a {
    font-family: inherit;
    font-size: 14px;
    font-weight: 500;
    color: var(--text-muted);
    text-decoration: none;
    height: 70px;
    display: flex;
    align-items: center;
    padding: 0 4px;
    position: relative;
    transition: color 0.2s ease;
}

.nav a:hover {
    color: var(--primary);
}

.nav a.active {
    color: var(--primary);
    font-weight: 600;
}

.nav a.active::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background-color: var(--accent);
    border-radius: 3px 3px 0 0;
}

/* RIGHT TOP */
.top-right {
    display: flex;
    align-items: center;
    gap: 20px;
    position: relative;
}

/* 🔔 NOTIFICATION BELL */
.bell {
    position: relative;
    cursor: pointer;
    padding: 8px;
    border-radius: 50%;
    background-color: #f1f5f9;
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.2s ease;
}

.bell:hover {
    background-color: #e2e8f0;
}

.bell i {
    font-size: 16px;
    color: var(--text-main);
}

.badge {
    position: absolute;
    top: -4px;
    right: -4px;
    background: #ef4444;
    color: white;
    font-size: 10px;
    font-weight: bold;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #ffffff;
}

/* NOTIF BOX */
.notif-box {
    position: absolute;
    top: 55px;
    right: 0;
    width: 320px;
    background: white;
    border-radius: 12px;
    border: 1px solid var(--border);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    display: none;
    z-index: 999;
    overflow: hidden;
}

.notif-header {
    background: var(--primary);
    color: white;
    padding: 12px 16px;
    font-size: 13.5px;
    font-weight: 600;
}

.notif-item {
    padding: 12px 16px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 13px;
    text-decoration: none;
    display: block;
    color: var(--text-main);
    transition: background-color 0.2s ease;
}

.notif-item:hover {
    background-color: #f8fafc;
}

.notif-item:last-child {
    border-bottom: none;
}

.notif-item b {
    color: var(--primary);
}

/* CONTENT */
.container {
    padding: 30px;
}

.card {
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
}

/* TABLE */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin-top: 15px;
}

th {
    background: #f8fafc;
    color: var(--text-muted);
    text-align: left;
    font-size: 11.5px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 12px 16px;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}

td {
    padding: 14px 16px;
    font-size: 13.5px;
    color: var(--text-main);
    border-bottom: 1px solid #f1f5f9;
}

tr:last-child td {
    border-bottom: none;
}

tr:hover td {
    background-color: #fafafa;
}

/* STATUS */
.status {
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;
    display: inline-block;
}

.pending { background: #fef3c7; color: #b45309; }
.completed { background: #dcfce7; color: #15803d; }
.cancelled { background: #fee2e2; color: #b91c1c; }
.missed { background: #f1f5f9; color: #64748b; }

/* ACTION BUTTONS */
.action-buttons {
    margin-top: 8px;
    display: flex;
    gap: 8px;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    border: 1px solid transparent;
    cursor: pointer;
}

.btn-done {
    background: rgba(13, 148, 136, 0.08);
    color: var(--accent);
    border-color: rgba(13, 148, 136, 0.15);
}

.btn-done:hover {
    background: var(--accent);
    color: white;
    border-color: var(--accent);
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(13, 148, 136, 0.2);
}

.btn-cancel {
    background: rgba(239, 68, 68, 0.08);
    color: #ef4444;
    border-color: rgba(239, 68, 68, 0.15);
}

.btn-cancel:hover {
    background: #ef4444;
    color: white;
    border-color: #ef4444;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.2);
}

/* RIGHT USER PORTAL */
.right {
    display: flex;
    align-items: center;
    gap: 15px;
}

.user-badge {
    font-size: 14px;
    font-weight: 600;
    color: var(--text-main);
    background-color: #f1f5f9;
    padding: 6px 12px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    gap: 6px;
    border: 1px solid var(--border);
}

/* HEADER CARD & FILTER */
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 15px;
}

.card-header h3 {
    font-size: 16px;
    font-weight: 700;
    color: var(--primary);
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-form {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.filter-form input[type="date"] {
    height: 38px;
    padding: 0 12px;
    border: 1px solid var(--border);
    border-radius: 8px;
    background: white;
    font-size: 13.5px;
    color: var(--text-main);
    outline: none;
    font-family: inherit;
}

.filter-form input[type="date"]:focus {
    border-color: var(--accent);
}

.filter-form span {
    color: var(--text-muted);
    font-weight: bold;
}

.btn-search {
    height: 38px;
    padding: 0 16px;
    border: none;
    border-radius: 8px;
    background: var(--accent);
    color: white;
    font-weight: 600;
    font-size: 13.5px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}

.btn-search:hover {
    background: var(--accent-hover);
}

.btn-reset {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid var(--border);
    border-radius: 8px;
    background: white;
    color: var(--text-main);
    text-decoration: none;
    transition: all 0.2s ease;
}

.btn-reset:hover {
    background: #f1f5f9;
}

@media (max-width: 900px) {
    .sidebar { width: 70px; padding: 20px 10px; }
    .sidebar span { display: none; }
    .sidebar-logo { border-bottom: none; padding-bottom: 0; }
    .logo-circle { width: 50px; height: 50px; margin-bottom: 0; }
    .main { margin-left: 70px; }
    .nav { gap: 15px; }
    .header { padding: 0 15px; }
    .card-header { flex-direction: column; align-items: flex-start; }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="sidebar-logo">
        <div class="logo-circle">
            <img src="<?= htmlspecialchars($GLOBALS['asset_base_url'] ?? '/quanlyphongyte/public') ?>/assets/img/logo_hvnh.png" alt="HVNH Logo">
        </div>
        <span>Phòng Y Tế</span>
    </div>

    <a href="/quanlyphongyte/public/home">
        <i class="fa fa-house"></i>
        <span>Trang chủ</span>
    </a>

    <a href="/quanlyphongyte/public/medical_report/create">
        <i class="fa fa-file-medical"></i>
        <span>Tiếp nhận bệnh án</span>
    </a>

    <a href="/quanlyphongyte/public/appointments" class="active">
        <i class="fa fa-calendar"></i>
        <span>Lịch hẹn</span>
    </a>

    <?php if (isset($_SESSION['admin_original_session'])): ?>
        <a href="/quanlyphongyte/public/admin/staff/stop-impersonate" style="background: rgba(239, 68, 68, 0.2); color: #fca5a5; font-weight: bold; margin-bottom: 6px;">
            <i class="fa fa-arrow-left"></i>
            <span>Quay lại Admin</span>
        </a>
    <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'admin' && strpos($_SERVER['REQUEST_URI'], '/admin/') === false && strpos($_SERVER['REQUEST_URI'], '/reports') === false): ?>
        <a href="/quanlyphongyte/public/admin/dashboard" style="background: rgba(59, 130, 246, 0.2); color: #93c5fd; font-weight: bold; margin-bottom: 6px;">
            <i class="fa fa-arrow-left"></i>
            <span>Quay lại Admin</span>
        </a>
    <?php endif; ?>

    <a href="/quanlyphongyte/public/logout" class="logout">
        <i class="fa fa-right-from-bracket"></i>
        <span>Đăng xuất</span>
    </a>

</div>

<!-- MAIN -->
<div class="main">

<div class="header">

    <div class="nav">
        <a href="/quanlyphongyte/public/home">Bệnh nhân</a>
        <a href="/quanlyphongyte/public/appointments" class="active">Lịch khám</a>
        <a href="/quanlyphongyte/public/medical_report/list">Bệnh án</a>
    </div>

    <div class="top-right">

        <!-- 🔔 -->
        <div class="bell" onclick="toggleNotif()">
            <i class="fa fa-bell"></i>
            <?php if ($countToday > 0) { ?>
                <div class="badge"><?= $countToday ?></div>
            <?php } ?>
        </div>

        <div class="notif-box" id="notifBox">
            <div class="notif-header">
                Lịch hôm nay (<?= $countToday ?>)
            </div>
            <?php if (!empty($todayList)) { ?>
                <?php foreach ($todayList as $n) { ?>
                    <a class="notif-item" href="/quanlyphongyte/public/medical_report/detail?id=<?= $n['record_id'] ?>">
                        <b><?= $n['patient_name'] ?></b><br>
                        🕒 <?= $n['appointment_time'] ?><br>
                        📌 <?= $n['status'] ?>
                    </a>
                <?php } ?>
            <?php } else { ?>
                <div class="notif-item">Không có lịch hôm nay</div>
            <?php } ?>
        </div>

        <div class="user-badge">
            <i class="fa-regular fa-user"></i>
            <span><?= isset($_SESSION['staff_name']) ? htmlspecialchars($_SESSION['staff_name']) : 'Nhân viên' ?></span>
        </div>

    </div>

</div>

<!-- CONTENT -->
<div class="container">

<div class="card">

<div class="card-header">

    <h3>Danh sách lịch hẹn</h3>

    <form method="GET" class="filter-form">

        <input
            type="date"
            name="from_date"
            value="<?= $from_date ?>"
        >

        <span>→</span>

        <input
            type="date"
            name="to_date"
            value="<?= $to_date ?>"
        >

        <button type="submit" class="btn-search">
            <i class="fa fa-search"></i>
            Tìm kiếm
        </button>

        <a href="/quanlyphongyte/public/appointments"
           class="btn-reset">
            <i class="fa fa-rotate-right"></i>
        </a>

    </form>

</div>

<table>
<tr>
    <th>ID</th>
    <th>Bệnh nhân</th>
    <th>Ngày</th>
    <th>Giờ</th>
    <th>Trạng thái</th>
</tr>

<?php foreach ($appointments as $row) { ?>
<tr>

    <td><?= $row['appointment_id'] ?></td>
    <td><?= $row['patient_name'] ?></td>
    <td><?= $row['appointment_date'] ?></td>
    <td><?= $row['appointment_time'] ?></td>

  <td>
    <span class="status <?= $row['status'] ?>">
        <?= $row['status'] ?>
    </span>

    <?php if ($row['status'] == 'pending') { ?>
        <div class="action-buttons">

            <a class="btn btn-done"
               href="/quanlyphongyte/public/appointments/updateStatus?id=<?= $row['appointment_id'] ?>&status=completed">
                <i class="fa fa-check"></i> Complete
            </a>

            <a class="btn btn-cancel"
               href="/quanlyphongyte/public/appointments/updateStatus?id=<?= $row['appointment_id'] ?>&status=cancelled">
                <i class="fa fa-xmark"></i> Cancel
            </a>

        </div>
    <?php } ?>
</td>

</tr>
<?php } ?>

</table>

</div>

</div>

</div>

<script>
function toggleNotif() {
    let box = document.getElementById("notifBox");
    box.style.display = (box.style.display === "block") ? "none" : "block";
}

document.addEventListener("click", function(e) {
    let box = document.getElementById("notifBox");
    let bell = document.querySelector(".bell");

    if (!bell.contains(e.target)) {
        box.style.display = "none";
    }
});

</script>

</body>
</html>