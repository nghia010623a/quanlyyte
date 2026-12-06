<?php

require_once "../app/models/User.php";

class AuthController {

    public function login() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $username = $_POST['username'];
            $password = $_POST['password'];

            $userModel = new User();
            $result = $userModel->checkLogin($username, $password);

            if ($result && $result->num_rows > 0) {

                $user = $result->fetch_assoc();

                // ===== SESSION CHUẨN =====
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['role'] = $user['role'];

                $_SESSION['staff_id'] = $user['staff_id'];
                $_SESSION['staff_name'] = $user['staff_name'];
                $_SESSION['position'] = $user['position'];

                // 👉 thêm fallback nếu admin chưa có staff
                if (empty($_SESSION['staff_name'])) {
                    $_SESSION['staff_name'] = $user['username'];
                }

                // ===== PHÂN QUYỀN =====
                if ($user['role'] == 'admin') {
                    header("Location: /quanlyphongyte/public/admin/dashboard");
                } else {
                    header("Location: /quanlyphongyte/public/staff/home");
                }

                exit();

            } else {
                $error = "Sai tài khoản hoặc mật khẩu";
            }
        }

        require_once "../app/views/auth/login.php";
    }

    public function logout() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();

        header("Location: /quanlyphongyte/public/login");
        exit();
    }
}