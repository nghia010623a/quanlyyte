<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>

<!DOCTYPE html>
<html lang="vi">

<head>
<meta charset="UTF-8">
<title>Quản lý thuốc</title>

<link rel="stylesheet" href="<?= htmlspecialchars($GLOBALS['asset_base_url'] ?? '/quanlyphongyte/public') ?>/assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/admin.css') ?>">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


</head>

<body>

<div class="layout">

<!-- SIDEBAR (GIỮ NGUYÊN) -->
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

<div class="topbar">
    <div>
        <h2>Quản lý thuốc</h2>
        <p class="sub">Kho thuốc & tồn kho</p>
    </div>

    <div class="user">
        <i class="fa fa-user-circle"></i>
        <?= $_SESSION['staff_name'] ?? 'Admin' ?>
    </div>
</div>

<div class="content-box">

<div class="panel">

<!-- FLASH -->
<?php if (!empty($_SESSION['flash_error'])): ?>
<div class="flash-error">
    <i class="fa fa-exclamation-circle"></i>
    <?= htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
</div>
<?php endif; ?>

<?php if (!empty($_SESSION['flash_success'])): ?>
<div class="flash-success">
    <i class="fa fa-check-circle"></i>
    <?= htmlspecialchars($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?>
</div>
<?php endif; ?>

<!-- ================= STATS ================= -->
<div class="stats">

    <div class="stat-card blue">
        <div>Tổng lô</div>
        <b><?= $stats['total_lots'] ?></b>
    </div>

    <div class="stat-card green">
        <div>Tồn kho</div>
        <b><?= $stats['total_stock'] ?></b>
    </div>

    <div class="stat-card red">
        <div>Hết hạn</div>
        <b><?= $stats['expired'] ?></b>
    </div>

    <div class="stat-card orange">
        <div>Sắp hết</div>
        <b><?= $stats['warning'] ?></b>
    </div>

    <div class="stat-card purple">
        <div>Loại thuốc</div>
        <b><?= $stats['total_medicines'] ?></b>
    </div>

</div>

<!-- ================= MINI CHART ================= -->
<div class="chart-box">
    <canvas id="stockChart" height="90"></canvas>
</div>

<!-- ================= SEARCH ================= -->
<div class="toolbar">
<form method="GET">
    <input class="search"
           name="keyword"
           placeholder="Tìm thuốc / mã lô..."
           value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
</form>
</div>

<!-- ================= IMPORT ================= -->
<div class="import-box">

    <div>
        <b><i class="fa fa-file-excel"></i> Import thuốc</b>
        <div style="font-size:12px;color:#a16207;">
            CSV/Excel - tạo phiếu nhập tự động
        </div>
    </div>

    <form action="/quanlyphongyte/public/medicine/import"
          method="post"
          enctype="multipart/form-data">

        <input type="file" name="file" required>

        <button class="btn btn-import">
            <i class="fa fa-upload"></i> Import
        </button>
    </form>

</div>

<!-- ================= TABLE ================= -->
<table>

<thead>
<tr>
    <th>Mã lô</th>
    <th>Tên thuốc</th>
    <th>Đơn vị</th>
    <th>NSX</th>
    <th>HSD</th>
    <th>Số lượng</th>
    <th>Đơn giá</th>
    <th>Tổng tiền</th>
    <th>Trạng thái</th>
</tr>
</thead>

<tbody>

<?php if (!empty($medicines)): ?>

<?php foreach ($medicines as $m): ?>

<tr>

<td>
<a href="/quanlyphongyte/public/medicine/lot-detail?code=<?= urlencode($m['lot_code']) ?>">
    <?= htmlspecialchars($m['lot_code']) ?>
</a>
</td>

<td><?= htmlspecialchars($m['medicine_name']) ?></td>
<td><?= htmlspecialchars($m['unit']) ?></td>
<td><?= $m['manufacture_date'] ?? '--' ?></td>
<td><?= $m['expiry_date'] ?? '--' ?></td>

<td><?= (int)$m['total_quantity'] ?></td>

<td><?= number_format($m['unit_price'], 0, ',', '.') ?> đ</td>

<td><?= number_format($m['total_money'], 0, ',', '.') ?> đ</td>

<td>
<?php if ($m['status']=="ok"): ?>
    <span class="badge-ok">OK</span>
<?php elseif ($m['status']=="warning"): ?>
    <span class="badge-warning">Sắp hết</span>
<?php else: ?>
    <span class="badge-expired">Hết hạn</span>
<?php endif; ?>
</td>

</tr>

<?php endforeach; ?>

<?php else: ?>
<tr>
    <td colspan="9">Không có dữ liệu</td>
</tr>
<?php endif; ?>

</tbody>

</table>

</div>
</div>

</main>

</div>

<!-- ================= CHART SCRIPT ================= -->
<script>
const ctx = document.getElementById('stockChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_slice(array_column($medicines,'medicine_name'),0,6)) ?>,
        datasets: [{
            label: 'Tồn kho',
            data: <?= json_encode(array_slice(array_column($medicines,'total_quantity'),0,6)) ?>,
            backgroundColor: '#3b82f6',
            borderColor: '#2563eb',
            borderWidth: 1,
            borderRadius: 6
        }]
    },
    options: {
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

</body>
</html>