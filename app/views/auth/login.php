<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Đăng nhập - Hệ thống Quản lý Y tế HVNH</title>

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
:root {
    --primary: #003366;       /* Navy Blue - Học viện Ngân hàng */
    --primary-light: #004080;
    --accent: #0d9488;        /* Teal - Y tế */
    --accent-hover: #0f766e;
    --bg-gradient: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%);
    --card-bg: #ffffff;
    --text-main: #1e293b;
    --text-muted: #64748b;
    --border-color: #cbd5e1;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Be Vietnam Pro', sans-serif;
    background-color: #f8fafc;
    background-image: 
        radial-gradient(at 0% 0%, rgba(13, 148, 136, 0.08) 0px, transparent 50%),
        radial-gradient(at 100% 100%, rgba(0, 51, 102, 0.08) 0px, transparent 50%);
    padding: 20px;
}

/* ===== LOGIN CARD ===== */
.login-card {
    width: 100%;
    max-width: 420px;
    padding: 40px 35px 30px 35px;
    border-radius: 20px;
    background: var(--card-bg);
    box-shadow: 0 10px 25px -5px rgba(0, 51, 102, 0.05), 
                0 8px 10px -6px rgba(0, 51, 102, 0.05), 
                0 0 0 1px rgba(0, 0, 0, 0.02);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.login-card:hover {
    box-shadow: 0 20px 30px -10px rgba(0, 51, 102, 0.1), 
                0 0 0 1px rgba(0, 0, 0, 0.02);
}

/* ===== HEADER ===== */
.header {
    text-align: center;
    margin-bottom: 28px;
}

.logo-container {
    width: 96px;
    height: 96px;
    background: #ffffff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px auto;
    box-shadow: 0 4px 15px rgba(0, 51, 102, 0.08);
    border: 1px solid #f1f5f9;
}

.logo-img {
    width: 76px;
    height: 76px;
    object-fit: contain;
}

.header h2 {
    font-size: 20px;
    color: var(--primary);
    font-weight: 700;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}

.header .sub-title {
    font-size: 13px;
    color: var(--accent);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* ===== FORM CONTROLS ===== */
label {
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
    color: var(--text-main);
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.input-wrapper {
    position: relative;
    margin-bottom: 20px;
}

.input-wrapper i.input-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    transition: color 0.2s ease;
    font-size: 15px;
}

.input-wrapper input {
    width: 100%;
    padding: 13px 16px 13px 44px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    font-size: 14.5px;
    font-family: inherit;
    color: var(--text-main);
    outline: none;
    transition: all 0.2s ease;
    background-color: #f8fafc;
}

/* Extra right padding for password field to make room for toggle button */
.input-wrapper input[type="password"],
.input-wrapper input[type="text"].password-field {
    padding-right: 44px;
}

.input-wrapper input:focus {
    border-color: var(--accent);
    background-color: #ffffff;
    box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.12);
}

.input-wrapper input:focus + i.input-icon {
    color: var(--accent);
}

.input-wrapper .toggle-password {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    cursor: pointer;
    transition: color 0.2s ease;
    font-size: 15px;
    padding: 5px; /* Tăng vùng nhấn */
}

.input-wrapper .toggle-password:hover {
    color: var(--accent);
}

/* ===== BUTTON ===== */
.btn-login {
    width: 100%;
    padding: 14px;
    border-radius: 12px;
    border: none;
    font-size: 15px;
    font-weight: 600;
    color: white;
    background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 10px rgba(0, 51, 102, 0.15);
    margin-top: 6px;
}

.btn-login:hover {
    transform: translateY(-1.5px);
    box-shadow: 0 8px 20px rgba(0, 51, 102, 0.25);
    filter: brightness(1.05);
}

.btn-login:active {
    transform: translateY(0);
}

/* ===== ERROR ALERT ===== */
.alert {
    background-color: #fef2f2;
    border: 1px solid #fee2e2;
    color: #991b1b;
    padding: 12px 14px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 13.5px;
    display: flex;
    align-items: center;
    gap: 8px;
    line-height: 1.4;
}

.alert i {
    font-size: 16px;
    color: #ef4444;
    flex-shrink: 0;
}

/* ===== FOOTER ===== */
.login-footer {
    margin-top: 30px;
    text-align: center;
    font-size: 12px;
    color: var(--text-muted);
    line-height: 1.6;
    border-top: 1px solid #f1f5f9;
    padding-top: 20px;
}
</style>
</head>

<body>

<div class="login-card">

    <!-- HEADER & LOGO -->
    <div class="header">
        <div class="logo-container">
            <img src="<?= htmlspecialchars($GLOBALS['asset_base_url'] ?? '/quanlyphongyte/public') ?>/assets/img/logo_hvnh.png" class="logo-img" alt="Logo HVNH">
        </div>
        <h2>ĐĂNG NHẬP HỆ THỐNG</h2>
        <p class="sub-title">Quản lý phòng y tế</p>
    </div>

    <!-- ERROR REPORT -->
    <?php if (isset($error)) : ?>
        <div class="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
    <?php endif; ?>

    <!-- FORM -->
    <form method="POST" action="<?= htmlspecialchars(app_url('/login')) ?>">

        <label for="username">Tài khoản</label>
        <div class="input-wrapper">
            <i class="fa fa-user input-icon"></i>
            <input type="text" id="username" name="username" placeholder="Nhập tài khoản đăng nhập..." required autocomplete="username">
        </div>

        <label for="password">Mật khẩu</label>
        <div class="input-wrapper">
            <i class="fa fa-lock input-icon"></i>
            <input type="password" id="password" name="password" placeholder="Nhập mật khẩu..." required autocomplete="current-password">
            <i class="fa-solid fa-eye-slash toggle-password" id="togglePassword" title="Hiện mật khẩu"></i>
        </div>

        <button class="btn-login" type="submit">Đăng nhập</button>

    </form>

    <!-- FOOTER -->
    <div class="login-footer">
        <p>Hệ thống Quản lý Y tế trường học</p>
        <p>© 2026 Học viện Ngân hàng. All rights reserved.</p>
    </div>

</div>

<!-- JAVASCRIPT FOR TOGGLE PASSWORD -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    if (passwordInput && togglePassword) {
        togglePassword.addEventListener('click', function() {
            // Thay đổi type của input
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Thay đổi class icon con mắt
            if (type === 'text') {
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
                this.setAttribute('title', 'Ẩn mật khẩu');
                // Thêm class để hỗ trợ css padding (nếu type thay đổi)
                passwordInput.classList.add('password-field');
            } else {
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
                this.setAttribute('title', 'Hiện mật khẩu');
                passwordInput.classList.remove('password-field');
            }
        });
    }
});
</script>

</body>
</html>