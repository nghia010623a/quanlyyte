<?php
class AdminStaffController
{
    private $staffModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Authenticate admin
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: /quanlyphongyte/public/login");
            exit;
        }

        require_once __DIR__ . '/../models/Staff.php';
        $this->staffModel = new Staff();
    }

    public function index()
    {
        $from_date = $_GET['from_date'] ?? null;
        $to_date = $_GET['to_date'] ?? null;

        $staffList = $this->staffModel->getAllStaff();
        $totalStaff = count($staffList);
        
        // Fetch stats for chart
        $chartData = $this->staffModel->getStaffStats($from_date, $to_date);

        // Fetch session notices
        $success = $_SESSION['success'] ?? null;
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['success']);
        unset($_SESSION['error']);

        require __DIR__ . '/../views/admin/staff/index.php';
    }

    public function create()
    {
        $error = $_SESSION['error'] ?? null;
        $old_input = $_SESSION['old_input'] ?? null;
        unset($_SESSION['error']);
        unset($_SESSION['old_input']);

        require __DIR__ . '/../views/admin/staff/create.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /quanlyphongyte/public/admin/staff");
            exit;
        }

        $errors = [];
        
        // Validate staff fields
        if (empty($_POST['staff_name'])) $errors[] = "Họ và Tên";
        if (empty($_POST['email'])) $errors[] = "Email";
        if (empty($_POST['phone'])) $errors[] = "Số điện thoại";
        if (empty($_POST['position'])) $errors[] = "Chức vụ";

        $create_account = isset($_POST['create_account']) && $_POST['create_account'] == '1';
        if ($create_account) {
            if (empty($_POST['username'])) $errors[] = "Tên đăng nhập";
            if (empty($_POST['password'])) $errors[] = "Mật khẩu";
            if (empty($_POST['role'])) $errors[] = "Vai trò";
        }

        if (!empty($errors)) {
            $_SESSION['error'] = "Vui lòng điền đầy đủ thông tin: " . implode(', ', $errors) . ".";
            $_SESSION['old_input'] = $_POST;
            header("Location: /quanlyphongyte/public/admin/staff/create");
            exit;
        }

        // Validate duplicates
        if ($this->staffModel->checkEmailExists($_POST['email'])) {
            $_SESSION['error'] = "Email này đã được sử dụng bởi nhân viên khác.";
            $_SESSION['old_input'] = $_POST;
            header("Location: /quanlyphongyte/public/admin/staff/create");
            exit;
        }

        if ($this->staffModel->checkPhoneExists($_POST['phone'])) {
            $_SESSION['error'] = "Số điện thoại này đã được sử dụng bởi nhân viên khác.";
            $_SESSION['old_input'] = $_POST;
            header("Location: /quanlyphongyte/public/admin/staff/create");
            exit;
        }

        if ($create_account && $this->staffModel->checkUsernameExists($_POST['username'])) {
            $_SESSION['error'] = "Tên đăng nhập này đã tồn tại trong hệ thống.";
            $_SESSION['old_input'] = $_POST;
            header("Location: /quanlyphongyte/public/admin/staff/create");
            exit;
        }

        // Save staff
        $staff_id = $this->staffModel->createStaff($_POST);
        if ($staff_id) {
            if ($create_account) {
                $this->staffModel->createUser($_POST['username'], $_POST['password'], $_POST['role'], $staff_id);
            }
            $_SESSION['success'] = "Thêm nhân viên mới thành công!";
            header("Location: /quanlyphongyte/public/admin/staff");
            exit;
        } else {
            $_SESSION['error'] = "Có lỗi xảy ra khi lưu thông tin nhân viên.";
            $_SESSION['old_input'] = $_POST;
            header("Location: /quanlyphongyte/public/admin/staff/create");
            exit;
        }
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: /quanlyphongyte/public/admin/staff");
            exit;
        }

        $staff = $this->staffModel->getStaffById($id);
        if (!$staff) {
            $_SESSION['error'] = "Không tìm thấy nhân viên.";
            header("Location: /quanlyphongyte/public/admin/staff");
            exit;
        }

        $error = $_SESSION['error'] ?? null;
        $success = $_SESSION['success'] ?? null;
        unset($_SESSION['error']);
        unset($_SESSION['success']);

        require __DIR__ . '/../views/admin/staff/edit.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /quanlyphongyte/public/admin/staff");
            exit;
        }

        $id = $_POST['staff_id'] ?? null;
        if (!$id) {
            header("Location: /quanlyphongyte/public/admin/staff");
            exit;
        }

        $errors = [];
        if (empty($_POST['staff_name'])) $errors[] = "Họ và Tên";
        if (empty($_POST['email'])) $errors[] = "Email";
        if (empty($_POST['phone'])) $errors[] = "Số điện thoại";
        if (empty($_POST['position'])) $errors[] = "Chức vụ";

        $manage_account = isset($_POST['manage_account']) && $_POST['manage_account'] == '1';
        $has_account_currently = !empty($_POST['has_account']);
        if ($manage_account) {
            if (empty($_POST['username'])) $errors[] = "Tên đăng nhập";
            if (empty($_POST['role'])) $errors[] = "Vai trò";
            // If they are creating a new account on edit, password is required
            if (!$has_account_currently && empty($_POST['password'])) {
                $errors[] = "Mật khẩu";
            }
        }

        if (!empty($errors)) {
            $_SESSION['error'] = "Vui lòng điền đầy đủ thông tin: " . implode(', ', $errors) . ".";
            header("Location: /quanlyphongyte/public/admin/staff/edit?id=" . $id);
            exit;
        }

        // Check duplicates
        if ($this->staffModel->checkEmailExists($_POST['email'], $id)) {
            $_SESSION['error'] = "Email này đã được sử dụng bởi nhân viên khác.";
            header("Location: /quanlyphongyte/public/admin/staff/edit?id=" . $id);
            exit;
        }

        if ($this->staffModel->checkPhoneExists($_POST['phone'], $id)) {
            $_SESSION['error'] = "Số điện thoại này đã được sử dụng bởi nhân viên khác.";
            header("Location: /quanlyphongyte/public/admin/staff/edit?id=" . $id);
            exit;
        }

        if ($manage_account && $this->staffModel->checkUsernameExists($_POST['username'], $id)) {
            $_SESSION['error'] = "Tên đăng nhập này đã được sử dụng bởi tài khoản khác.";
            header("Location: /quanlyphongyte/public/admin/staff/edit?id=" . $id);
            exit;
        }

        // Update staff
        if ($this->staffModel->updateStaff($id, $_POST)) {
            if ($manage_account) {
                if ($has_account_currently) {
                    // update username & role
                    $this->staffModel->updateUserAccount($id, $_POST['username'], $_POST['role']);
                    // update password if typed
                    if (!empty($_POST['password'])) {
                        $this->staffModel->updatePassword($id, $_POST['password']);
                    }
                } else {
                    // create new account
                    $this->staffModel->createUser($_POST['username'], $_POST['password'], $_POST['role'], $id);
                }
            } else {
                // if they unchecked/wanted to delete account?
                // For safety, we keep the user account unless they explicitly deleted it via a different action, 
                // but if they had an account and manage_account was unchecked, we don't delete it, just ignore it.
            }

            $_SESSION['success'] = "Cập nhật thông tin nhân viên thành công!";
            header("Location: /quanlyphongyte/public/admin/staff");
            exit;
        } else {
            $_SESSION['error'] = "Có lỗi xảy ra khi cập nhật thông tin nhân viên.";
            header("Location: /quanlyphongyte/public/admin/staff/edit?id=" . $id);
            exit;
        }
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: /quanlyphongyte/public/admin/staff");
            exit;
        }

        // Prevent deleting active admin or current logged-in user
        if ($id == $_SESSION['staff_id']) {
            $_SESSION['error'] = "Bạn không thể tự xóa tài khoản của chính mình.";
            header("Location: /quanlyphongyte/public/admin/staff");
            exit;
        }

        // Check associated records
        if ($this->staffModel->hasAssociatedRecords($id)) {
            $_SESSION['error'] = "Không thể xóa nhân viên này vì họ đã tạo bệnh án trong hệ thống. Hãy đổi vai trò hoặc vô hiệu hóa tài khoản thay thế.";
            header("Location: /quanlyphongyte/public/admin/staff");
            exit;
        }

        if ($this->staffModel->deleteStaff($id)) {
            $_SESSION['success'] = "Xóa nhân viên thành công!";
        } else {
            $_SESSION['error'] = "Có lỗi xảy ra khi xóa nhân viên.";
        }

        header("Location: /quanlyphongyte/public/admin/staff");
        exit;
    }

    public function changePassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /quanlyphongyte/public/admin/staff");
            exit;
        }

        $id = $_POST['staff_id'] ?? null;
        $password = $_POST['new_password'] ?? null;

        if (!$id || empty($password)) {
            $_SESSION['error'] = "Mật khẩu mới không được để trống.";
            header("Location: /quanlyphongyte/public/admin/staff");
            exit;
        }

        if ($this->staffModel->updatePassword($id, $password)) {
            $_SESSION['success'] = "Đổi mật khẩu tài khoản thành công!";
        } else {
            $_SESSION['error'] = "Có lỗi xảy ra khi thay đổi mật khẩu.";
        }

        header("Location: /quanlyphongyte/public/admin/staff");
        exit;
    }

    public function impersonate()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: /quanlyphongyte/public/admin/staff");
            exit;
        }

        $staff = $this->staffModel->getStaffById($id);
        if (!$staff) {
            $_SESSION['error'] = "Không tìm thấy nhân viên.";
            header("Location: /quanlyphongyte/public/admin/staff");
            exit;
        }

        // Store original admin session to restore later
        if (!isset($_SESSION['admin_original_session'])) {
            $_SESSION['admin_original_session'] = [
                'user_id' => $_SESSION['user_id'] ?? null,
                'role' => $_SESSION['role'] ?? null,
                'staff_id' => $_SESSION['staff_id'] ?? null,
                'staff_name' => $_SESSION['staff_name'] ?? null,
                'position' => $_SESSION['position'] ?? null,
            ];
        }

        // Switch to staff session
        $_SESSION['staff_id'] = $staff['staff_id'];
        $_SESSION['staff_name'] = $staff['staff_name'];
        $_SESSION['position'] = $staff['position'];
        $_SESSION['role'] = 'staff'; // Change role to staff to bypass admin layout
        $_SESSION['is_impersonating'] = true;

        header("Location: /quanlyphongyte/public/staff/home");
        exit;
    }

    public function stopImpersonate()
    {
        if (isset($_SESSION['admin_original_session'])) {
            $orig = $_SESSION['admin_original_session'];
            $_SESSION['user_id'] = $orig['user_id'];
            $_SESSION['role'] = $orig['role'];
            $_SESSION['staff_id'] = $orig['staff_id'];
            $_SESSION['staff_name'] = $orig['staff_name'];
            $_SESSION['position'] = $orig['position'];
            unset($_SESSION['admin_original_session']);
            unset($_SESSION['is_impersonating']);
        }

        header("Location: /quanlyphongyte/public/admin/staff");
        exit;
    }
}
