<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$semester = $_GET['semester'] ?? '1';
$year = $_GET['school_year'] ?? '2025-2026';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý báo cáo</title>

<link rel="stylesheet" href="<?= htmlspecialchars($GLOBALS['asset_base_url'] ?? '/quanlyphongyte/public') ?>/assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/admin.css') ?>">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">


</head>

<body>

<div class="layout">

<!-- SIDEBAR -->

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

            <a class="active" href="/quanlyphongyte/public/reports">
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
        <h2>Quản lý báo cáo</h2>
        <p class="sub">Xuất và theo dõi báo cáo phòng y tế</p>
    </div>

    <div class="user">
        <i class="fa fa-user-circle"></i>
        <?= $_SESSION['staff_name'] ?? 'Admin' ?>
    </div>
</div>

<div class="content-box">

<!-- FILTER (KHÔNG AUTO) -->
<div class="report-filter">

    <div class="group">
        <label>Năm học</label>
        <select id="year">
            <option value="2025-2026" <?= ($year=='2025-2026')?'selected':'' ?>>2025 - 2026</option>
            <option value="2024-2025" <?= ($year=='2024-2025')?'selected':'' ?>>2024 - 2025</option>
            <option value="2023-2024" <?= ($year=='2023-2024')?'selected':'' ?>>2023 - 2024</option>
        </select>
    </div>

    <div class="group">
        <label>Học kỳ</label>
        <select id="semester">
            <option value="1" <?= ($semester=='1')?'selected':'' ?>>Kỳ 1</option>
            <option value="2" <?= ($semester=='2')?'selected':'' ?>>Kỳ 2</option>
            <option value="all" <?= ($semester=='all')?'selected':'' ?>>Cả năm</option>
        </select>
    </div>

</div>

<!-- GRID (GIỮ 4 CARD NHƯ CŨ) -->
<div class="report-grid">

    <!-- THUỐC -->
    <div class="report-card">

        <div class="report-icon icon-blue">
            <i class="fa-solid fa-pills"></i>
        </div>

        <div class="report-title">
            Báo cáo thuốc
        </div>

        <div class="report-actions">
            <button
                class="btn btn-preview"
                onclick="window.location.href='/quanlyphongyte/public/reports/preview-medicine'">
                    <i class="fa fa-eye"></i> Xem
            </button>
            <button class="btn btn-export">
                <i class="fa fa-file-pdf"></i> PDF
            </button>
        </div>

    </div>

    <!-- ĐỀ XUẤT -->
    <div class="report-card">

        <div class="report-icon icon-orange">
            <i class="fa-solid fa-file-invoice-dollar"></i>
        </div>

        <div class="report-title">
            Báo cáo đề xuất chi phí
        </div>

        <div class="report-actions">
            <button
                class="btn btn-preview"
                onclick="window.location.href='/quanlyphongyte/public/reports/preview-budget'">
                    <i class="fa fa-eye"></i> Xem
            </button>
            <button class="btn btn-export">
                <i class="fa fa-file-pdf"></i> PDF
            </button>
        </div>

    </div>

    <!-- CHI PHÍ -->
    <div class="report-card">
        <div class="report-icon icon-green">
            <i class="fa-solid fa-money-bill-wave"></i>
        </div>
        <div class="report-title">Báo cáo chi phí</div>
        <div class="report-actions">
            <button class="btn btn-preview" onclick="openReport()">
                <i class="fa fa-eye"></i> Xem
            </button>
            <button class="btn btn-export" onclick="openReport()">
                <i class="fa fa-file-pdf"></i> PDF
            </button>
        </div>
    </div>

    <!-- BỆNH ÁN -->
    <div class="report-card">
        <div class="report-icon icon-red">
            <i class="fa-solid fa-notes-medical"></i>
        </div>
        <div class="report-title">Báo cáo bệnh án</div>
        <div class="report-actions">
            <button class="btn btn-preview" onclick="openMedicalRecordReport()">
                <i class="fa fa-eye"></i> Xem
            </button>
            <button class="btn btn-export" onclick="openMedicalRecordReport()">
                <i class="fa fa-file-pdf"></i> PDF
            </button>
        </div>
    </div>

</div>
</div>

</main>
</div>

<script>
function getParams(){
    const year = document.getElementById("year").value;
    const semester = document.getElementById("semester").value;

    return `?school_year=${year}&semester=${semester}`;
}

function openReport(){
    window.location.href =
        "/quanlyphongyte/public/reports/preview_cost" + getParams();
}
</script>
<script>

function getParams(){
    const year =
        document.getElementById("year").value;

    const semester =
        document.getElementById("semester").value;

    return `?school_year=${year}&semester=${semester}`;
}

function openReport(){
    window.location.href =
        "/quanlyphongyte/public/reports/preview_cost"
        + getParams();
}

function openMedicalRecordReport(){
    window.location.href =
        "/quanlyphongyte/public/reports/medical-record-report"
        + getParams();
}

</script>

</body>
</html>