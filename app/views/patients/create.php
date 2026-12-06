<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$old = $old_input ?? [];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Thêm bệnh nhân mới</title>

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
    align-items: center;
    min-height: calc(100vh - 70px);
}

.card {
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 28px;
    width: 680px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02), 0 10px 15px -3px rgba(0, 0, 0, 0.05);
}

.card h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 20px;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

/* FORM CONTROLS */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.form-full {
    grid-column: span 2;
}

.form-group {
    display: flex;
    flex-direction: column;
}

label {
    font-size: 11px;
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
    color: var(--text-main);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

label.required::after {
    content: ' *';
    color: #ef4444;
}

input, select, textarea {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 16px;
    border: 1.5px solid #cbd5e1;
    border-radius: 8px;
    outline: none;
    font-family: inherit;
    font-size: 13.5px;
    background-color: #f8fafc;
    color: var(--text-main);
    transition: all 0.2s ease;
}

input:focus, select:focus, textarea:focus {
    border-color: var(--accent);
    background-color: #ffffff;
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
}

textarea {
    height: 80px;
    resize: none;
}

/* BUTTON */
button {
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

button:hover {
    background: #002244;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(0, 51, 102, 0.2);
}

button:active {
    transform: translateY(0);
}

.btn-cancel {
    text-align: center;
    text-decoration: none;
    padding: 12px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    border: 1.5px solid #cbd5e1;
    color: var(--text-muted);
    background: #f8fafc;
    transition: all 0.2s ease;
}

.btn-cancel:hover {
    background: #f1f5f9;
    color: var(--text-main);
    border-color: #94a3b8;
}

@media (max-width: 900px) {
    .sidebar { width: 70px; padding: 20px 10px; }
    .sidebar span { display: none; }
    .sidebar-logo { border-bottom: none; padding-bottom: 0; }
    .logo-circle { width: 50px; height: 50px; margin-bottom: 0; }
    .main { margin-left: 70px; }
    .nav { gap: 15px; }
    .header { padding: 0 15px; }
    .card { width: 100%; }
    .form-grid { grid-template-columns: 1fr; }
    .form-full { grid-column: span 1; }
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

    <a href="/quanlyphongyte/public/home" class="active">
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
            <a href="/quanlyphongyte/public/home" class="active">Bệnh nhân</a>
            <a href="/quanlyphongyte/public/appointments">Lịch khám</a>
            <a href="/quanlyphongyte/public/medical_report/list">Bệnh án</a>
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

            <h3><i class="fa-solid fa-user-plus" style="color: var(--accent);"></i> Thêm bệnh nhân mới</h3>

            <!-- Alert validation error -->
            <?php if (isset($error)): ?>
                <div style="background: #fee2e2; color: #b91c1c; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 13.5px; font-weight: 500; border: 1px solid #fecaca; display: flex; align-items: flex-start; gap: 8px;">
                    <i class="fa-solid fa-circle-exclamation" style="margin-top: 3px; font-size: 15px;"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="/quanlyphongyte/public/patients/store">

                <div class="form-grid">

                    <!-- Mã định danh -->
                    <div class="form-group">
                        <label class="required">Mã định danh</label>
                        <input type="text" name="identifier" value="<?= htmlspecialchars($old['identifier'] ?? '') ?>" placeholder="Ví dụ: SV011, CB011">
                    </div>

                    <!-- Họ và tên -->
                    <div class="form-group">
                        <label class="required">Họ và Tên</label>
                        <input type="text" name="patient_name" value="<?= htmlspecialchars($old['patient_name'] ?? '') ?>" placeholder="Ví dụ: Nguyễn Văn A">
                    </div>

                    <!-- Ngày sinh -->
                    <div class="form-group">
                        <label class="required">Ngày sinh</label>
                        <input type="date" name="date_of_birth" value="<?= htmlspecialchars($old['date_of_birth'] ?? '') ?>">
                    </div>

                    <!-- Phân loại -->
                    <div class="form-group">
                        <label class="required">Phân loại</label>
                        <select name="patient_type">
                            <option value="">-- Chọn phân loại --</option>
                            <option value="Sinh viên" <?= ($old['patient_type'] ?? '') === 'Sinh viên' ? 'selected' : '' ?>>Sinh viên</option>
                            <option value="Giảng viên" <?= ($old['patient_type'] ?? '') === 'Giảng viên' ? 'selected' : '' ?>>Giảng viên</option>
                            <option value="Cán bộ" <?= ($old['patient_type'] ?? '') === 'Cán bộ' ? 'selected' : '' ?>>Cán bộ</option>
                        </select>
                    </div>

                    <!-- Số CCCD -->
                    <div class="form-group">
                        <label class="required">Số CCCD</label>
                        <input type="text" name="cccd" value="<?= htmlspecialchars($old['cccd'] ?? '') ?>" placeholder="Nhập 12 số CCCD">
                    </div>

                    <!-- Gmail -->
                    <div class="form-group">
                        <label class="required">Gmail</label>
                        <input type="email" name="gmail" value="<?= htmlspecialchars($old['gmail'] ?? '') ?>" placeholder="vi_du@gmail.com">
                    </div>

                    <!-- Địa chỉ -->
                    <div class="form-group form-full">
                        <label class="required">Địa chỉ</label>
                        <input type="text" name="address" value="<?= htmlspecialchars($old['address'] ?? '') ?>" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố">
                    </div>

                    <!-- Nhóm máu -->
                    <div class="form-group">
                        <label>Nhóm máu</label>
                        <select name="blood_type">
                            <option value="">-- Chọn nhóm máu --</option>
                            <option value="A+" <?= ($old['blood_type'] ?? '') === 'A+' ? 'selected' : '' ?>>A+</option>
                            <option value="A-" <?= ($old['blood_type'] ?? '') === 'A-' ? 'selected' : '' ?>>A-</option>
                            <option value="B+" <?= ($old['blood_type'] ?? '') === 'B+' ? 'selected' : '' ?>>B+</option>
                            <option value="B-" <?= ($old['blood_type'] ?? '') === 'B-' ? 'selected' : '' ?>>B-</option>
                            <option value="O+" <?= ($old['blood_type'] ?? '') === 'O+' ? 'selected' : '' ?>>O+</option>
                            <option value="O-" <?= ($old['blood_type'] ?? '') === 'O-' ? 'selected' : '' ?>>O-</option>
                            <option value="AB+" <?= ($old['blood_type'] ?? '') === 'AB+' ? 'selected' : '' ?>>AB+</option>
                            <option value="AB-" <?= ($old['blood_type'] ?? '') === 'AB-' ? 'selected' : '' ?>>AB-</option>
                        </select>
                    </div>

                    <!-- Khoa -->
                    <div class="form-group">
                        <label>Khoa</label>
                        <input type="text" name="faculty" value="<?= htmlspecialchars($old['faculty'] ?? '') ?>" placeholder="Ví dụ: Công nghệ thông tin">
                    </div>

                    <!-- Phòng ban -->
                    <div class="form-group form-full">
                        <label>Phòng ban (nếu có)</label>
                        <input type="text" name="department" value="<?= htmlspecialchars($old['department'] ?? '') ?>" placeholder="Ví dụ: Phòng đào tạo">
                    </div>

                    <!-- Ghi chú bệnh lý -->
                    <div class="form-group form-full">
                        <label>Ghi chú bệnh lý</label>
                        <textarea name="notes" placeholder="Tiền sử bệnh án, dị ứng thuốc,..."><?= htmlspecialchars($old['notes'] ?? '') ?></textarea>
                    </div>

                </div>

                <div style="display: flex; gap: 12px; margin-top: 10px;">
                    <a href="/quanlyphongyte/public/home" class="btn-cancel" style="flex: 1;">Hủy</a>
                    <button type="submit" style="flex: 1.5;">Lưu bệnh nhân</button>
                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>
