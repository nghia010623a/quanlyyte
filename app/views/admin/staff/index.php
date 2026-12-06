<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý nhân viên</title>

    <link rel="stylesheet" href="<?= htmlspecialchars($GLOBALS['asset_base_url'] ?? '/quanlyphongyte/public') ?>/assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/admin.css') ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .panel {
            background: white;
            padding: 22px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
            margin-top: 25px;
        }

        .chart-box {
            background: white;
            border: 1px solid #eef2f7;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.04);
            height: 350px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .btn-edit {
            background: rgba(59, 130, 246, 0.08);
            color: #3b82f6;
            border-color: rgba(59, 130, 246, 0.15);
            padding: 5px 10px;
            font-size: 12.5px;
        }

        .btn-edit:hover {
            background: #3b82f6;
            color: white;
        }

        .btn-password {
            background: rgba(245, 158, 11, 0.08);
            color: #f59e0b;
            border-color: rgba(245, 158, 11, 0.15);
            padding: 5px 10px;
            font-size: 12.5px;
        }

        .btn-password:hover {
            background: #f59e0b;
            color: white;
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.08);
            color: #ef4444;
            border-color: rgba(239, 68, 68, 0.15);
            padding: 5px 10px;
            font-size: 12.5px;
        }

        .btn-delete:hover {
            background: #ef4444;
            color: white;
        }

        .btn-view {
            background: rgba(13, 148, 136, 0.08);
            color: #0d9488;
            border-color: rgba(13, 148, 136, 0.15);
            padding: 5px 10px;
            font-size: 12.5px;
        }

        .btn-view:hover {
            background: #0d9488;
            color: white;
        }

        .alert {
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-success {
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-admin {
            background: #fee2e2;
            color: #b91c1c;
        }

        .badge-staff {
            background: #e0f2fe;
            color: #0369a1;
        }

        .badge-none {
            background: #f1f5f9;
            color: #64748b;
            font-style: italic;
        }
    </style>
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

            <a href="/quanlyphongyte/public/admin/medicine">
                <i class="fa fa-pills"></i>
                <span>Thuốc</span>
            </a>

            <a href="/quanlyphongyte/public/reports">
                <i class="fa fa-file"></i>
                <span>Báo cáo</span>
            </a>

            <a class="active" href="/quanlyphongyte/public/admin/staff">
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
                <h2>Quản lý nhân viên & tài khoản</h2>
                <p class="sub">Quản lý danh sách, phân quyền và mật khẩu nhân viên phòng y tế</p>
            </div>

            <div class="user-box">
                <i class="fa fa-user-circle" style="font-size: 24px;"></i>
                <?= htmlspecialchars($_SESSION['staff_name'] ?? 'Admin') ?>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="content-box">

            <!-- Alerts -->
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <span><?= htmlspecialchars($success) ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <!-- STATS & ACTIONS -->
            <div class="grid" style="margin-bottom: 25px;">
                <div class="card blue">
                    <i class="fa fa-user-nurse"></i>
                    <div>
                        <h3><?= $totalStaff ?></h3>
                        <p>Nhân viên hệ thống</p>
                    </div>
                </div>
            </div>

            <!-- DATE FILTER & CHART -->
            <div style="background: white; padding: 22px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.06); margin-bottom: 25px;">
                <h3 style="font-size: 16px; font-weight: 700; color: #0b3a66; margin-bottom: 15px;">
                    <i class="fa-solid fa-chart-bar" style="color: var(--accent);"></i> Biểu đồ số bệnh án đã tiếp nhận
                </h3>

                <form method="GET" action="/quanlyphongyte/public/admin/staff" class="premium-filter-bar">
                    <label><i class="fa fa-calendar-alt"></i> Lọc thời gian tiếp nhận:</label>
                    <input type="date" name="from_date" value="<?= htmlspecialchars($from_date ?? '') ?>">
                    <span class="divider">đến</span>
                    <input type="date" name="to_date" value="<?= htmlspecialchars($to_date ?? '') ?>">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-filter"></i> Lọc
                    </button>
                    <a href="/quanlyphongyte/public/admin/staff" class="btn btn-secondary">
                        <i class="fa fa-arrows-rotate"></i> Đặt lại
                    </a>
                </form>

                <div class="chart-box">
                    <canvas id="staffRecordsChart"></canvas>
                </div>
            </div>

            <!-- LIST PANEL -->
            <div class="panel">
                <div class="toolbar">
                    <h3 style="font-size: 16px; font-weight: 700; color: #0b3a66; margin-bottom: 0;">
                        <i class="fa-solid fa-list" style="color: var(--accent);"></i> Danh sách nhân viên
                    </h3>
                    <a href="/quanlyphongyte/public/admin/staff/create" class="btn btn-primary">
                        <i class="fa fa-user-plus"></i> Thêm nhân viên
                    </a>
                </div>

                <div style="overflow-x: auto; width: 100%;">
                    <table style="min-width: 1000px; width: 100%;">
                        <thead>
                            <tr>
                                <th style="white-space: nowrap;">Họ và Tên</th>
                                <th style="white-space: nowrap;">Chức vụ</th>
                                <th style="white-space: nowrap;">Email</th>
                                <th style="white-space: nowrap;">Số điện thoại</th>
                                <th style="white-space: nowrap;">Tài khoản đăng nhập</th>
                                <th style="white-space: nowrap;">Vai trò</th>
                                <th style="text-align: center; white-space: nowrap;">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($staffList)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 25px;">
                                        Không có nhân viên nào trên hệ thống
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($staffList as $s): ?>
                                    <tr>
                                        <td style="white-space: nowrap;"><strong><?= htmlspecialchars($s['staff_name']) ?></strong></td>
                                        <td style="white-space: nowrap;"><?= htmlspecialchars($s['position']) ?></td>
                                        <td><?= htmlspecialchars($s['email']) ?></td>
                                        <td style="white-space: nowrap;"><?= htmlspecialchars($s['phone']) ?></td>
                                        <td style="white-space: nowrap;">
                                            <?php if (!empty($s['username'])): ?>
                                                <code style="background: #f1f5f9; padding: 3px 6px; border-radius: 4px; font-weight: 600; color: #0b3a66;">
                                                    <?= htmlspecialchars($s['username']) ?>
                                                </code>
                                            <?php else: ?>
                                                <span class="badge badge-none">Chưa có tài khoản</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="white-space: nowrap;">
                                            <?php if (!empty($s['username'])): ?>
                                                <?php if ($s['role'] === 'admin'): ?>
                                                    <span class="badge badge-admin">Quản trị viên</span>
                                                <?php else: ?>
                                                    <span class="badge badge-staff">Nhân viên</span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td style="white-space: nowrap;">
                                            <div style="display: flex; gap: 8px; justify-content: center;">
                                            <a href="/quanlyphongyte/public/admin/staff/impersonate?id=<?= $s['staff_id'] ?>" class="btn btn-view">
                                                <i class="fa fa-sign-in-alt"></i> Vào giao diện
                                            </a>

                                            <a href="/quanlyphongyte/public/admin/staff/edit?id=<?= $s['staff_id'] ?>" class="btn btn-edit">
                                                <i class="fa fa-edit"></i> Sửa
                                            </a>
                                            
                                            <?php if (!empty($s['username'])): ?>
                                                <button type="button" class="btn btn-password" onclick="promptPassword(<?= $s['staff_id'] ?>, '<?= htmlspecialchars($s['staff_name'], ENT_QUOTES) ?>')">
                                                    <i class="fa fa-key"></i> Đổi mật khẩu
                                                </button>
                                            <?php endif; ?>

                                            <a href="/quanlyphongyte/public/admin/staff/delete?id=<?= $s['staff_id'] ?>" class="btn btn-delete" onclick="return confirm('Bạn có chắc chắn muốn xóa nhân viên này? Thao tác này cũng sẽ xóa tài khoản đăng nhập của họ.')">
                                                <i class="fa fa-trash"></i> Xóa
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>

        </div>

    </main>

</div>

<script>
// Load Column Chart using Chart.js
const chartData = <?= json_encode($chartData) ?>;
const labels = chartData.map(item => item.staff_name);
const counts = chartData.map(item => item.total_records);

new Chart(document.getElementById('staffRecordsChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Số bệnh án đã tiếp nhận',
            data: counts,
            backgroundColor: '#0b3a66',
            hoverBackgroundColor: '#0ea5a4',
            borderRadius: 6,
            borderWidth: 0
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
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

function promptPassword(staffId, staffName) {
    let newPassword = prompt("Nhập mật khẩu mới cho nhân viên: " + staffName);
    if (newPassword === null) return; // cancelled
    if (newPassword.trim() === "") {
        alert("Mật khẩu không được để trống!");
        return;
    }

    let form = document.createElement('form');
    form.method = 'POST';
    form.action = '/quanlyphongyte/public/admin/staff/change-password';

    let idInput = document.createElement('input');
    idInput.type = 'hidden';
    idInput.name = 'staff_id';
    idInput.value = staffId;
    form.appendChild(idInput);

    let passInput = document.createElement('input');
    passInput.type = 'hidden';
    passInput.name = 'new_password';
    passInput.value = newPassword;
    form.appendChild(passInput);

    document.body.appendChild(form);
    form.submit();
}
</script>

</body>
</html>
