<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Lịch sử Import Bệnh nhân</title>

<link rel="stylesheet" href="<?= htmlspecialchars($GLOBALS['asset_base_url'] ?? '/quanlyphongyte/public') ?>/assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/admin.css') ?>">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">


</head>

<body>

<div class="layout">

<!-- SIDEBAR (GIỮ NGUYÊN Y HỆT DASHBOARD) -->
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

        <a class="active" href="/quanlyphongyte/public/admin/patients">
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

        <a href="/quanlyphongyte/public/admin/staff">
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

<div class="topbar">
    <div>
        <h2>Lịch sử Import bệnh nhân</h2>
        <p class="sub">Danh sách các file CSV đã được upload</p>
    </div>
</div>

<div class="content-box">
<div class="table-box">

<table>
    <thead>
        <tr>
            <th>File</th>
            <th>Người import</th>
            <th>Số dòng</th>
            <th>Thời gian</th>
        </tr>
    </thead>

    <tbody>
        <?php if (!empty($importLogs)) { ?>
            <?php foreach ($importLogs as $log) { ?>
                <tr>
                    <td>
                        <i class="fa fa-file-csv"></i>
                        <?= htmlspecialchars($log['file_name']) ?>
                    </td>

                    <td><?= htmlspecialchars($log['imported_by']) ?></td>

                    <td>
                        <span class="badge">
                            <?= $log['total_rows'] ?>
                        </span>
                    </td>

                    <td><?= $log['imported_at'] ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="4">Chưa có lịch sử import</td>
            </tr>
        <?php } ?>
    </tbody>
</table>

</div>
</div>

</main>
</div>

</body>
</html>