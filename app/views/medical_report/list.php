<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Danh sách bệnh án</title>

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
    gap: 20px;
}

/* SEARCH */
.search {
    position: relative;
}

.search input {
    padding: 9px 40px 9px 16px;
    border-radius: 10px;
    border: 1px solid var(--border);
    outline: none;
    width: 240px;
    font-family: inherit;
    font-size: 13.5px;
    background-color: #f8fafc;
    color: var(--text-main);
    transition: all 0.2s ease;
}

.search input:focus {
    border-color: var(--accent);
    background-color: #ffffff;
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
    width: 270px;
}

.search button {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    cursor: pointer;
}

.search button i {
    color: var(--text-muted);
    font-size: 14px;
    transition: color 0.2s;
}

.search button:hover i {
    color: var(--accent);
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

.card h3 {
    font-size: 16px;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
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

/* BUTTONS */
.add-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 20px;
    padding: 8px 16px;
    background: var(--accent);
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.2s ease;
}

.add-btn:hover {
    background: var(--accent-hover);
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(13, 148, 136, 0.2);
}

.edit-btn, .reexam-btn, .pres-btn, .detail-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    margin-right: 5px;
    border: 1px solid transparent;
}

.edit-btn {
    background: rgba(245, 158, 11, 0.08);
    color: #d97706;
    border-color: rgba(245, 158, 11, 0.15);
}

.edit-btn:hover {
    background: #d97706;
    color: white;
    border-color: #d97706;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(245, 158, 11, 0.2);
}

.reexam-btn {
    background: rgba(22, 163, 74, 0.08);
    color: #15803d;
    border-color: rgba(22, 163, 74, 0.15);
}

.reexam-btn:hover {
    background: #15803d;
    color: white;
    border-color: #15803d;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(22, 163, 74, 0.2);
}

.pres-btn {
    background: rgba(37, 99, 235, 0.08);
    color: #1d4ed8;
    border-color: rgba(37, 99, 235, 0.15);
}

.pres-btn:hover {
    background: #1d4ed8;
    color: white;
    border-color: #1d4ed8;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);
}

.detail-btn {
    background: rgba(13, 148, 136, 0.08);
    color: var(--accent);
    border-color: rgba(13, 148, 136, 0.15);
}

.detail-btn:hover {
    background: var(--accent);
    color: white;
    border-color: var(--accent);
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(13, 148, 136, 0.2);
}

/* SUCCESS ALERT */
.alert-success {
    background-color: #dcfce7;
    border: 1px solid #bbf7d0;
    color: #15803d;
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 13.5px;
    display: flex;
    align-items: center;
    gap: 8px;
}

@media (max-width: 900px) {
    .sidebar { width: 70px; padding: 20px 10px; }
    .sidebar span { display: none; }
    .sidebar-logo { border-bottom: none; padding-bottom: 0; }
    .logo-circle { width: 50px; height: 50px; margin-bottom: 0; }
    .main { margin-left: 70px; }
    .nav { gap: 15px; }
    .header { padding: 0 15px; }
}
</style>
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

            <div class="search">
                <form method="GET">
                    <input
                        type="text"
                        name="keyword"
                        placeholder="Tìm kiếm bệnh án..."
                        value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>"
                    >
                    <button type="submit">
                        <i class="fa fa-search"></i>
                    </button>
                </form>
            </div>

            <div class="user-badge">
                <i class="fa-regular fa-user"></i>
                <span><?= isset($_SESSION['staff_name']) ? htmlspecialchars($_SESSION['staff_name']) : 'Nhân viên' ?></span>
            </div>

        </div>

    </div>

    <!-- CONTENT -->
    <div class="container">

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span><?= htmlspecialchars($_SESSION['success']) ?></span>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="card">

            <h3>Danh sách bệnh án</h3>

            <a class="add-btn" href="/quanlyphongyte/public/medical_report/create">
                + Thêm bệnh án
            </a>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Bệnh nhân</th>
                    <th>Staff</th>
                    <th>Triệu chứng</th>
                    <th>Chẩn đoán</th>
                    <th>Ngày khám</th>
                    <th>Hành động</th>

                </tr>

                <?php foreach ($reports as $row) { ?>
<tr>

    <td><?= $row['record_id'] ?></td>

    <td><?= $row['patient_name'] ?></td>
    <td><?= $row['staff_name'] ?></td>

    <td><?= $row['symptoms'] ?></td>

    <td><?= $row['diagnosis'] ?></td>

    <td><?= $row['examination_date'] ?></td>

    <td>

    <a class="edit-btn"
       href="/quanlyphongyte/public/medical_report/edit?id=<?= $row['record_id'] ?>">
        <i class="fa fa-pen"></i> Sửa
    </a>

    <a class="reexam-btn"
       href="/quanlyphongyte/public/appointments/create?patient_id=<?= $row['patient_id'] ?>">
        <i class="fa fa-calendar-plus"></i> Tái khám
    </a>

    <a class="pres-btn"
       href="/quanlyphongyte/public/medicines_export/create?record_id=<?= $row['record_id'] ?>">
        <i class="fa fa-pills"></i> Kê đơn
    </a>
    <a class="detail-btn"
   href="/quanlyphongyte/public/medical_report/detail?id=<?= $row['record_id'] ?>">
    <i class="fa fa-eye"></i> Chi tiết
</a>

</td>

</tr>
<?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>