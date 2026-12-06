<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử chỉnh sửa bệnh án</title>

    <link rel="stylesheet"
          href="<?= htmlspecialchars($GLOBALS['asset_base_url'] ?? '/quanlyphongyte/public') ?>/assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/admin.css') ?>">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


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

        <a class="active" href="/quanlyphongyte/public/admin/medical_records">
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
                <h2>Lịch sử chỉnh sửa bệnh án</h2>
                <p class="sub">Theo dõi toàn bộ thay đổi dữ liệu bệnh án theo thời gian</p>
            </div>

            <div class="user">
                <i class="fa fa-user-circle"></i>
                <?= $_SESSION['staff_name'] ?? 'Admin' ?>
            </div>

        </div>

        <a href="/quanlyphongyte/public/admin/medical_records"
           class="back-btn">
            <i class="fa fa-arrow-left"></i>
            Quay lại
        </a>

        <div class="content-box">

        <!-- INFO -->
        <div class="history-card">

            <h3>Thông tin bệnh án</h3>

            <table class="info-table">

                <tr>
                    <td>Mã bệnh án</td>
                    <td><?= $record['record_id'] ?></td>
                </tr>

                <tr>
                    <td>Bệnh nhân</td>
                    <td><?= $record['patient_name'] ?></td>
                </tr>

                <tr>
                    <td>Loại bệnh nhân</td>
                    <td><?= $record['patient_type'] ?></td>
                </tr>

                <tr>
                    <td>Ngày khám</td>
                    <td><?= $record['examination_date'] ?></td>
                </tr>

                <tr>
                    <td>Chẩn đoán hiện tại</td>
                    <td><?= $record['diagnosis'] ?></td>
                </tr>

                <tr>
                    <td>Triệu chứng hiện tại</td>
                    <td><?= $record['symptoms'] ?></td>
                </tr>

            </table>

        </div>

        <!-- LOGS -->
        <div class="history-card">

            <h3>Danh sách chỉnh sửa</h3>

            <?php if($logs->num_rows == 0){ ?>
                <div class="empty">
                    <i class="fa fa-circle-info"></i>
                    Bệnh án này chưa từng được chỉnh sửa.
                </div>
            <?php } ?>

            <?php while($log = $logs->fetch_assoc()) { ?>

                <div class="log-item">

                    <div class="log-time">
                        <i class="fa fa-clock"></i>
                        <?= $log['updated_at'] ?>
                        |
                        Người sửa:
                        <strong><?= $log['staff_name'] ?? 'Không xác định' ?></strong>
                    </div>

                    <div>
                        <strong>Chẩn đoán trước khi sửa</strong>
                        <div class="old-box">
                            <?= nl2br($log['old_diagnosis']) ?>
                        </div>
                    </div>

                    <br>

                    <div>
                        <strong>Triệu chứng trước khi sửa</strong>
                        <div class="old-box">
                            <?= nl2br($log['old_symptoms']) ?>
                        </div>
                    </div>

                </div>

            <?php } ?>

        </div>
        </div>

    </main>
</div>

</body>
</html>