<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../../../config/database.php';
$conn = $GLOBALS['conn'];

/* CHECK SESSION ĐÚNG CHUẨN */
if (!isset($_SESSION['user_id'])) {
    header("Location: /quanlyphongyte/public/login");
    exit;
}

$staff_id = $_SESSION['staff_id'];

/* PATIENT LIST */
$patients = [];

$result = mysqli_query(
    $conn,
    "SELECT patient_id, identifier, patient_name FROM patients"
);

while ($row = mysqli_fetch_assoc($result)) {
    $patients[] = $row;
}

/* CURRENT PATIENT */
$currentPatient = "";
foreach ($patients as $p) {
    if ($p['patient_id'] == $report['patient_id']) {
        $currentPatient = $p['identifier']." - ".$p['patient_name'];
        break;
    }
}
?><!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sửa bệnh án</title>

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

/* ================= CONTENT ================= */
.container {
    padding: 30px;
    display: flex;
    justify-content: center;
}

.card {
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 28px;
    width: 600px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
}

.card h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 24px;
    text-align: center;
}

.form-group {
    margin-bottom: 16px;
}

label {
    font-size: 12px;
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
    color: var(--text-main);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

input, textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid #cbd5e1;
    border-radius: 8px;
    outline: none;
    font-family: inherit;
    font-size: 13.5px;
    background-color: #f8fafc;
    color: var(--text-main);
    transition: all 0.2s ease;
}

input:focus, textarea:focus {
    border-color: var(--accent);
    background-color: #ffffff;
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
}

textarea {
    height: 100px;
    resize: none;
}

.submit-btn {
    width: 100%;
    background: var(--primary);
    color: white;
    padding: 12px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.submit-btn:hover {
    background: #002244;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(0, 51, 102, 0.2);
}

.submit-btn:active {
    transform: translateY(0);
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

    <a href="/quanlyphongyte/public/appointments">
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

<!-- HEADER -->
<div class="header">

    <div class="nav">
        <a href="/quanlyphongyte/public/home">Bệnh nhân</a>
        <a href="/quanlyphongyte/public/appointments">Lịch khám</a>
        <a href="/quanlyphongyte/public/medical_report/list" class="active">Bệnh án</a>
    </div>

    <div class="right">
        <div class="user-badge">
            <i class="fa-regular fa-user"></i>
            <span><?= isset($_SESSION['staff_name']) ? htmlspecialchars($_SESSION['staff_name']) : 'Nhân viên' ?></span>
        </div>
    </div>

</div>

<!-- CONTENT -->
<div class="container">

<div class="card">

<h3>Sửa bệnh án</h3>

<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert-error" style="background-color: #fef2f2; border: 1px solid #fee2e2; color: #b91c1c; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13.5px; display: flex; align-items: center; gap: 8px;">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <span><?= htmlspecialchars($_SESSION['error']) ?></span>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<!-- JS Validation Error Box (Client side) -->
<div id="js_error_msg" style="display: none; background-color: #fef2f2; border: 1px solid #fee2e2; color: #b91c1c; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13.5px; align-items: flex-start; gap: 8px;">
    <i class="fa-solid fa-triangle-exclamation" style="margin-top: 3px;"></i>
    <div class="error-content" style="text-align: left;"></div>
</div>

<form method="POST" action="/quanlyphongyte/public/medical_report/update">

<input type="hidden" name="id" value="<?= $report['record_id'] ?>">

<!-- PATIENT -->
<div class="form-group">
    <label>Bệnh nhân</label>

    <input type="text"
           value="<?= $currentPatient ?>"
           readonly
           style="background:#f1f5f9;color:#475569;cursor:not-allowed;">

    <input type="hidden" name="patient_id" value="<?= $report['patient_id'] ?>">
</div>

<!-- STAFF -->
<div class="form-group">
    <label>Nhân viên cập nhật</label>

    <input type="text"
           value="<?= $_SESSION['staff_name'] ?>"
           readonly
           style="background:#f1f5f9;">
</div>

<!-- SYMPTOMS -->
<div class="form-group">
    <label>Triệu chứng</label>
    <textarea name="symptoms"><?= $report['symptoms'] ?></textarea>
</div>

<!-- DIAGNOSIS -->
<div class="form-group">
    <label>Chẩn đoán</label>
    <textarea name="diagnosis"><?= $report['diagnosis'] ?></textarea>
</div>

<!-- DATE -->
<div class="form-group">
    <label>Ngày khám</label>
    <input type="date" name="examination_date"
           value="<?= $report['examination_date'] ?>">
</div>

<button type="submit" class="submit-btn">
    Lưu bệnh án
</button>

</form>

</div>
</div>

</div>

<script>
document.querySelector("form")?.addEventListener("submit", function (e) {
    const symptoms = document.querySelector("textarea[name='symptoms']").value.trim();
    const diagnosis = document.querySelector("textarea[name='diagnosis']").value.trim();
    const examDate = document.querySelector("input[name='examination_date']").value.trim();

    let missing = [];
    if (!symptoms) {
        missing.push("Triệu chứng");
    }
    if (!diagnosis) {
        missing.push("Chẩn đoán");
    }
    if (!examDate) {
        missing.push("Ngày khám");
    }

    const errBox = document.getElementById("js_error_msg");
    if (missing.length > 0) {
        e.preventDefault();
        errBox.querySelector(".error-content").innerHTML = 
            "<strong>Vui lòng điền đầy đủ các thông tin bắt buộc:</strong><br>- " + missing.join("<br>- ");
        errBox.style.display = "flex";
        
        // Scroll smoothly to error message
        errBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    } else {
        errBox.style.display = "none";
    }
});
</script>

</body>
</html>