<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sửa thông tin nhân viên</title>

<!-- Stylesheets -->
<link rel="stylesheet" href="<?= htmlspecialchars($GLOBALS['asset_base_url'] ?? '/quanlyphongyte/public') ?>/assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/admin.css') ?>">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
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
    border-color: var(--primary);
    background-color: #ffffff;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
}

.btn-cancel {
    text-align: center;
    text-decoration: none;
    padding: 12px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    border: 1.5px solid #cbd5e1;
    color: var(--text-sub);
    background: #f8fafc;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.btn-cancel:hover {
    background: #f1f5f9;
    color: var(--text-main);
    border-color: #94a3b8;
}

@media (max-width: 900px) {
    .form-grid { grid-template-columns: 1fr; }
    .form-full { grid-column: span 1; }
}
</style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">
            <img src="/quanlyphongyte/public/assets/img/logo_hvnh.png">
            <h3>PHÒNG Y TẾ HVNH</h3>
        </div>

        <nav class="menu">
            <a href="/quanlyphongyte/public/admin/dashboard">
                <i class="fa fa-chart-line"></i>
                <span>Dashboard</span>
            </a>

            <a href="/quanlyphongyte/public/admin/patients">
                <i class="fa fa-user-injured"></i>
                <span>Bệnh nhân</span>
            </a>

            <a href="/quanlyphongyte/public/admin/medical_records">
                <i class="fa fa-file-medical"></i>
                <span>Bệnh án</span>
            </a>

            <a href="/quanlyphongyte/public/admin/medicine">
                <i class="fa fa-pills"></i>
                <span>Thuốc</span>
            </a>

            <a href="/quanlyphongyte/public/reports">
                <i class="fa fa-file"></i>
                <span>Báo cáo</span>
            </a>

            <a class="active" href="/quanlyphongyte/public/admin/staff">
                <i class="fa fa-user-nurse"></i>
                <span>Nhân viên</span>
            </a>
            <a href="/quanlyphongyte/public/staff/home">
                <i class="fa fa-user-md"></i>
                <span>Giao diện nhân viên</span>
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
        </nav>
    </aside>

    <!-- MAIN -->
    <main class="main">

        <!-- TOPBAR -->
        <div class="topbar">
            <div>
                <h2>Quản lý nhân viên & tài khoản</h2>
                <p class="sub">Hệ thống quản lý phòng y tế HVNH</p>
            </div>
            <div class="user">
                <i class="fa fa-user-circle"></i>
                <?= htmlspecialchars($_SESSION['staff_name'] ?? 'Admin') ?>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="content-box">

            <div class="panel" style="max-width: 650px; margin: 0 auto;">

                <h3 style="font-size: 18px; font-weight: 700; color: #0b3a66; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-user-pen" style="color: var(--primary);"></i> Sửa thông tin nhân viên
                </h3>

                <!-- Alert validation error (server side) -->
                <?php if (isset($error)): ?>
                    <div class="flash-error">
                        <i class="fa-solid fa-circle-exclamation" style="font-size: 16px;"></i>
                        <span><?= htmlspecialchars($error) ?></span>
                    </div>
                <?php endif; ?>

                <!-- JS Validation Error Box (Client side) -->
                <div id="js_error_msg" class="flash-error" style="display: none; align-items: flex-start; gap: 10px;">
                    <i class="fa-solid fa-circle-exclamation" style="margin-top: 3px; font-size: 16px;"></i>
                    <div class="error-content" style="text-align: left;"></div>
                </div>

                <form method="POST" action="/quanlyphongyte/public/admin/staff/update">
                    <input type="hidden" name="staff_id" value="<?= $staff['staff_id'] ?>">
                    <input type="hidden" name="has_account" value="<?= !empty($staff['username']) ? '1' : '' ?>">

                    <div class="form-grid">

                        <!-- Họ và tên -->
                        <div class="form-group">
                            <label class="required">Họ và Tên</label>
                            <input type="text" name="staff_name" value="<?= htmlspecialchars($staff['staff_name']) ?>" placeholder="Ví dụ: Nguyễn Thanh Hồng">
                        </div>

                        <!-- Chức vụ -->
                        <div class="form-group">
                            <label class="required">Chức vụ</label>
                            <input type="text" name="position" value="<?= htmlspecialchars($staff['position']) ?>" placeholder="Ví dụ: Bác sĩ, Y tá, Cán bộ y tế">
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label class="required">Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($staff['email']) ?>" placeholder="nhanvien@gmail.com">
                        </div>

                        <!-- Số điện thoại -->
                        <div class="form-group">
                            <label class="required">Số điện thoại</label>
                            <input type="text" name="phone" value="<?= htmlspecialchars($staff['phone']) ?>" placeholder="Ví dụ: 0987654321">
                        </div>

                    </div>

                    <!-- Tài khoản đăng nhập checkbox -->
                    <label style="display: flex; align-items: center; gap: 8px; font-weight: bold; cursor: pointer; text-transform: none; margin-top: 10px; margin-bottom: 20px; font-size: 13.5px;">
                        <input type="checkbox" name="manage_account" id="manage_account" value="1" style="width: auto; margin-bottom: 0;" <?= !empty($staff['username']) ? 'checked' : '' ?> onchange="toggleAccountFields(this.checked)">
                        Quản lý tài khoản đăng nhập cho nhân viên
                    </label>

                    <!-- Trường thông tin tài khoản -->
                    <div id="account_fields" style="display: <?= !empty($staff['username']) ? 'block' : 'none' ?>; background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                        <h4 style="font-size: 14px; color: #0b3a66; margin-bottom: 15px;"><i class="fa fa-key"></i> Thông tin tài khoản đăng nhập</h4>
                        <div class="form-grid">
                            <div class="form-group">
                                <label id="lbl_username" class="<?= !empty($staff['username']) ? 'required' : '' ?>">Tên đăng nhập</label>
                                <input type="text" name="username" value="<?= htmlspecialchars($staff['username'] ?? '') ?>" placeholder="Ví dụ: hongnt">
                            </div>
                            <div class="form-group">
                                <label id="lbl_role" class="<?= !empty($staff['username']) ? 'required' : '' ?>">Vai trò</label>
                                <select name="role">
                                    <option value="nhan_vien" <?= ($staff['role'] ?? '') === 'nhan_vien' ? 'selected' : '' ?>>Nhân viên y tế</option>
                                    <option value="admin" <?= ($staff['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Quản trị viên (Admin)</option>
                                </select>
                            </div>
                            <div class="form-group form-full">
                                <label id="lbl_password" class="<?= empty($staff['username']) ? 'required' : '' ?>">Mật khẩu <?= !empty($staff['username']) ? 'mới (để trống nếu không đổi)' : '' ?></label>
                                <input type="password" name="password" placeholder="<?= !empty($staff['username']) ? 'Nhập mật khẩu mới nếu muốn thay đổi' : 'Nhập mật khẩu cho tài khoản mới' ?>">
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; gap: 12px; margin-top: 10px;">
                        <a href="/quanlyphongyte/public/admin/staff" class="btn-cancel" style="flex: 1;">Hủy</a>
                        <button type="submit" class="btn btn-primary" style="flex: 1.5;">Lưu thay đổi</button>
                    </div>

                </form>

            </div>

        </div>

    </main>

</div>

<script>
function toggleAccountFields(checked) {
    const fields = document.getElementById('account_fields');
    fields.style.display = checked ? 'block' : 'none';
    
    // Toggle required labels
    document.getElementById('lbl_username').className = checked ? 'required' : '';
    document.getElementById('lbl_role').className = checked ? 'required' : '';
    
    const hasAccount = "<?= !empty($staff['username']) ? '1' : '' ?>";
    if (!hasAccount) {
        document.getElementById('lbl_password').className = checked ? 'required' : '';
    }
}

// Client-side validation
document.querySelector("form")?.addEventListener("submit", function (e) {
    const name = document.querySelector("input[name='staff_name']").value.trim();
    const position = document.querySelector("input[name='position']").value.trim();
    const email = document.querySelector("input[name='email']").value.trim();
    const phone = document.querySelector("input[name='phone']").value.trim();
    const manageAccount = document.getElementById("manage_account").checked;
    const hasAccount = "<?= !empty($staff['username']) ? '1' : '' ?>";

    let missing = [];
    if (!name) missing.push("Họ và Tên");
    if (!position) missing.push("Chức vụ");
    
    if (!email) {
        missing.push("Email");
    } else {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            missing.push("Email không hợp lệ (Ví dụ: nhanvien@gmail.com)");
        }
    }
    
    if (!phone) {
        missing.push("Số điện thoại");
    } else {
        const phoneRegex = /^[0-9]{9,11}$/;
        if (!phoneRegex.test(phone)) {
            missing.push("Số điện thoại không hợp lệ (Ví dụ: 0987654321, từ 9 đến 11 chữ số)");
        }
    }

    if (manageAccount) {
        const username = document.querySelector("input[name='username']").value.trim();
        const role = document.querySelector("select[name='role']").value.trim();
        const password = document.querySelector("input[name='password']").value.trim();

        if (!username) missing.push("Tên đăng nhập");
        if (!role) missing.push("Vai trò");
        if (!hasAccount && !password) {
            missing.push("Mật khẩu");
        }
    }

    const errBox = document.getElementById("js_error_msg");
    if (missing.length > 0) {
        e.preventDefault();
        errBox.querySelector(".error-content").innerHTML = 
            "<strong>Vui lòng hoàn thiện các thông tin sau:</strong><br>- " + missing.join("<br>- ");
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
