<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chi tiết bệnh án</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"><!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
}

.card {
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
    margin-bottom: 24px;
}

.card h3 {
    font-size: 16px;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

p {
    font-size: 13.5px;
    margin: 8px 0;
    line-height: 1.5;
}

p b {
    color: var(--primary);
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
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="sidebar-logo">
        <div class="logo-circle">
            <img src="/quanlyphongyte/public/assets/img/logo_hvnh.png" alt="HVNH Logo">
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

    <!-- PATIENT -->
    <div class="card">
        <h3><i class="fa fa-user"></i> Bệnh nhân</h3>
        <p><b>Mã:</b> <?= $data['identifier'] ?></p>
        <p><b>Tên:</b> <?= $data['patient_name'] ?></p>
        <p><b>Khoa:</b> <?= $data['faculty'] ?></p>
        <p><b>Nhóm máu:</b> <?= $data['blood_type'] ?></p>
    </div>

    <!-- MEDICAL RECORD -->
    <div class="card">
        <h3><i class="fa fa-hospital"></i> Bệnh án</h3>
        <p><b>Bác sĩ:</b> <?= $data['staff_name'] ?></p>
        <p><b>Triệu chứng:</b> <?= $data['symptoms'] ?></p>
        <p><b>Chẩn đoán:</b> <?= $data['diagnosis'] ?></p>
        <p><b>Ngày khám:</b> <?= $data['examination_date'] ?></p>
    </div>

    <!-- PRESCRIPTION -->
    <div class="card">
        <h3><i class="fa fa-pills"></i> Đơn thuốc</h3>

        <table>
            <tr>
                <th>Thuốc</th>
                <th>Số lượng</th>
                <th>Liều dùng</th>
                <th>Đơn vị</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($prescriptions)) { ?>
            <tr>
                <td><?= $row['medicine_name'] ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= $row['dosage'] ?></td>
                <td><?= $row['unit'] ?></td>
            </tr>
            <?php } ?>

        </table>
    </div>

</div>

</div>

</body>
</html>