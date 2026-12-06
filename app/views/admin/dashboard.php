<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>

    <link rel="stylesheet" href="<?= htmlspecialchars($GLOBALS['asset_base_url'] ?? '/quanlyphongyte/public') ?>/assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/admin.css') ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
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

            <a class="active" href="/quanlyphongyte/public/admin/dashboard">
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
                <h2>Dashboard tổng quan</h2>
                <p class="sub">Hệ thống quản lý phòng y tế HVNH</p>
            </div>

            <div class="user">
                <i class="fa fa-user-circle"></i>
                <?= $_SESSION['staff_name'] ?? 'Admin' ?>
            </div>

        </div>

        <!-- CONTENT -->
        <div class="content-box">

            <!-- STATS -->
            <div class="grid">

                <div class="card blue">
                    <i class="fa fa-users"></i>
                    <div>
                        <h3><?= $totalPatient ?></h3>
                        <p>Bệnh nhân</p>
                    </div>
                </div>

                <div class="card green">
                    <i class="fa fa-stethoscope"></i>
                    <div>
                        <h3><?= $todayVisit ?></h3>
                        <p>Khám hôm nay</p>
                    </div>
                </div>

                <div class="card orange">
                    <i class="fa fa-pills"></i>
                    <div>
                        <h3><?= $totalMedicine ?></h3>
                        <p>Thuốc tồn kho</p>
                    </div>
                </div>

                <div class="card purple">
                    <i class="fa fa-user-nurse"></i>
                    <div>
                        <h3><?= $totalStaff ?></h3>
                        <p>Nhân viên</p>
                    </div>
                </div>

            </div>

            <!-- LỊCH KHÁM -->
            <div class="panel">

                <div class="panel-title">
                    <h3>Lịch khám gần đây</h3>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Bệnh nhân</th>
                            <th>Ngày</th>
                            <th>Giờ</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($recentAppointments as $a) { 
                        $statusClass = 'badge';
                        $statusVal = $a['status'];
                        if ($statusVal === 'Đã khám' || $statusVal === 'completed' || $statusVal === 'Đã hoàn thành') {
                            $statusClass = 'badge-ok';
                        } elseif ($statusVal === 'Đã hủy' || $statusVal === 'cancelled' || $statusVal === 'Hủy') {
                            $statusClass = 'badge-expired';
                        } elseif ($statusVal === 'Chờ khám' || $statusVal === 'pending' || $statusVal === 'Chờ') {
                            $statusClass = 'badge-warning';
                        }
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($a['patient_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars(date('d/m/Y', strtotime($a['appointment_date']))) ?></td>
                            <td><?= htmlspecialchars($a['appointment_time']) ?></td>
                            <td><span class="<?= $statusClass ?>"><?= htmlspecialchars($statusVal) ?></span></td>
                        </tr>
                    <?php } ?>

                    </tbody>
                </table>

            </div>

            <!-- BỆNH ÁN -->
            <div class="panel">

                <div class="panel-title">
                    <h3>Bệnh án mới nhất</h3>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Bệnh nhân</th>
                            <th>Chẩn đoán</th>
                            <th>Ngày khám</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($recentRecords as $r) { ?>
                        <tr>
                            <td><?= htmlspecialchars($r['patient_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($r['diagnosis'] ?? '') ?></td>
                            <td><?= htmlspecialchars(date('d/m/Y', strtotime($r['examination_date']))) ?></td>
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