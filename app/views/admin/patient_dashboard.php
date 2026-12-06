<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$total = $total ?? 0;
$typeStats = $typeStats ?? [];
$facultyStats = $facultyStats ?? [];
$patientTimeStats = $patientTimeStats ?? [];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Dashboard Bệnh nhân</title>

<link rel="stylesheet" href="<?= htmlspecialchars($GLOBALS['asset_base_url'] ?? '/quanlyphongyte/public') ?>/assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/admin.css') ?>">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


</head>

<body>

<div class="layout">

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="logo">
        <img src="<?= htmlspecialchars($GLOBALS['asset_base_url'] ?? '/quanlyphongyte/public') ?>/assets/img/logo_hvnh.png">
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
        <h2>Dashboard Bệnh nhân</h2>
        <p class="sub">Thống kê hệ thống phòng y tế</p>
    </div>

    <div class="user">
        <i class="fa fa-user-circle"></i>
        <?= $_SESSION['staff_name'] ?? 'Admin' ?>
    </div>
</div>
<?php if(isset($_SESSION['success'])) { ?>
    <div class="flash-success">
        <i class="fa fa-check-circle"></i>
        <?= htmlspecialchars($_SESSION['success']) ?>
    </div>
<?php unset($_SESSION['success']); } ?>

<div class="content-box">

    <div class="action-grid">

        <form class="action-card" method="POST"
              action="/quanlyphongyte/public/admin/import"
              enctype="multipart/form-data">

            <i class="fa fa-file-import"></i>

            <div>
                <h4>Import bệnh nhân</h4>
                <p>Upload file CSV để cập nhật dữ liệu</p>
            </div>

            <input type="file" name="file" hidden onchange="this.form.submit()">

            <button type="button"
                    onclick="this.previousElementSibling.click()">
                Chọn file
            </button>

        </form>

        <a href="/quanlyphongyte/public/admin/patients/import-history"
           class="action-card history-card">

            <i class="fa fa-clock"></i>

            <div>
                <h4>Lịch sử import bệnh nhân</h4>
                <p>Xem toàn bộ file CSV đã import vào hệ thống</p>
            </div>

            <button type="button">
                Xem ngay
            </button>

        </a>

    </div>

    <div class="grid">

        <div class="card blue">
            <i class="fa fa-users"></i>
            <div>
                <h3><?= $total ?></h3>
                <p>Tổng bệnh nhân</p>
            </div>
        </div>

        <div class="card green">
            <i class="fa fa-user-graduate"></i>
            <div>
                <h3><?= $typeStats['Sinh viên'] ?? 0 ?></h3>
                <p>Sinh viên</p>
            </div>
        </div>

        <div class="card orange">
            <i class="fa fa-user-tie"></i>
            <div>
                <h3><?= $typeStats['Giảng viên'] ?? 0 ?></h3>
                <p>Giảng viên</p>
            </div>
        </div>

        <div class="card purple">
            <i class="fa fa-building"></i>
            <div>
                <h3><?= $typeStats['Cán bộ'] ?? 0 ?></h3>
                <p>Cán bộ</p>
            </div>
        </div>

    </div>

    <!-- CHART -->
    <div class="chart">

        <div class="chart-panel">
            <h3>Phân loại bệnh nhân</h3>
            <canvas id="pieChart"></canvas>
        </div>

        <div class="chart-panel">
            <h3>Sinh viên theo khoa</h3>
            <canvas id="barChart"></canvas>
        </div>

        <div class="chart-panel">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h3 style="margin-bottom: 0;">Bệnh nhân theo khoa</h3>
                <select id="timeFilter" style="padding: 6px 12px; border-radius: 8px; border: 1px solid var(--border-color); font-size: 13px; font-weight: 600; color: var(--text-main); background-color: #ffffff; outline: none; cursor: pointer;">
                    <option value="month">Tháng hiện tại</option>
                    <option value="semester">Học kỳ hiện tại</option>
                    <option value="year" selected>Năm học hiện tại</option>
                    <option value="all">Tất cả thời gian</option>
                </select>
            </div>
            <canvas id="timeChart"></canvas>
        </div>

    </div>

</div>

</main>
</div>

<script>
// PIE
new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_keys($typeStats)) ?>,
        datasets: [{
            data: <?= json_encode(array_values($typeStats)) ?>,
            backgroundColor:[
                '#3b82f6',
                '#10b981',
                '#f59e0b',
                '#8b5cf6'
            ],
            borderWidth:0
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        cutout:'65%'
    }
});

// BAR
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($facultyStats, 'faculty')) ?>,
        datasets:[{
    label:'Sinh viên',
    data: <?= json_encode(array_column($facultyStats,'total')) ?>,
    backgroundColor:'#3b82f6',
    borderRadius:8
}]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

// TIME-BASED PATIENTS BY DEPARTMENT CHART
const timeStatsData = <?= json_encode($patientTimeStats) ?>;
const timeCtx = document.getElementById('timeChart').getContext('2d');
let timeChart = null;

function renderTimeChart(filterType) {
    const dataSet = timeStatsData[filterType] || [];
    const labels = dataSet.map(item => item.faculty_name);
    const dataValues = dataSet.map(item => parseInt(item.total));

    if (timeChart) {
        timeChart.destroy();
    }

    timeChart = new Chart(timeCtx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Số bệnh nhân khám',
                data: dataValues,
                backgroundColor: '#8b5cf6',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
}

// Initial render with Year range
renderTimeChart(document.getElementById('timeFilter').value);

// Event listener for filter change
document.getElementById('timeFilter').addEventListener('change', function(e) {
    renderTimeChart(e.target.value);
});
</script>

</body>
</html>