<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Chi tiết lô thuốc</title>

<link rel="stylesheet" href="<?= htmlspecialchars($GLOBALS['asset_base_url'] ?? '/quanlyphongyte/public') ?>/assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/admin.css') ?>">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">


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

        <a class="active" href="/quanlyphongyte/public/admin/medicine">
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

<!-- TOPBAR -->
<div class="topbar">
    <div>
        <h2>Chi tiết lô thuốc</h2>
        <p class="sub">Thông tin chi tiết & lịch sử nhập</p>
    </div>

    <div class="user">
        <i class="fa fa-user-circle"></i>
        <?= $_SESSION['staff_name'] ?? 'Admin' ?>
    </div>
</div>

<div class="content-box">

<!-- INFO -->
<div class="panel">

    <div class="info-grid">

        <div class="info-item">
            <b>Mã lô:</b> <span><?= htmlspecialchars($lot['lot_code']) ?></span>
        </div>

        <div class="info-item">
            <b>Tên thuốc:</b> <span><?= htmlspecialchars($lot['medicine_name']) ?></span>
        </div>

        <div class="info-item">
            <b>Đơn vị:</b> <span><?= htmlspecialchars($lot['unit']) ?></span>
        </div>

        <div class="info-item">
            <b>Số lượng:</b> <span><?= (int)$lot['quantity'] ?></span>
        </div>

        <div class="info-item">
            <b>Ngày sản xuất:</b> <span><?= $lot['manufacture_date'] ?? '--' ?></span>
        </div>

        <div class="info-item">
            <b>Hạn dùng:</b> <span><?= $lot['expiry_date'] ?? '--' ?></span>
        </div>

        <div class="info-item">
            <b>Đơn giá:</b>
            <span><?= number_format($lot['unit_price'], 0, ',', '.') ?> đ</span>
        </div>

        <div class="info-item">
            <b>Tổng giá trị:</b>
            <span><?= number_format($lot['unit_price'] * $lot['quantity'], 0, ',', '.') ?> đ</span>
        </div>

    </div>

</div>

<!-- HISTORY -->
<div class="panel">

    <div class="title">
        📜 Lịch sử nhập lô
    </div>

    <table class="table">

        <thead>
            <tr>
                <th>Ngày nhập</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Thành tiền</th>
            </tr>
        </thead>

        <tbody>

        <?php if (!empty($history)) { ?>

            <?php foreach($history as $h){ ?>

            <tr>
                <td><?= $h['import_date'] ?></td>
                <td><?= (int)$h['quantity'] ?></td>
                <td><?= number_format($h['unit_price'], 0, ',', '.') ?> đ</td>
                <td>
                    <?= number_format($h['quantity'] * $h['unit_price'], 0, ',', '.') ?> đ
                </td>
            </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="4" style="text-align:center;">
                    Không có lịch sử nhập
                </td>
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