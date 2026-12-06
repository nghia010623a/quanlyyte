<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê bệnh án</title>

    <link rel="stylesheet" href="<?= htmlspecialchars($GLOBALS['asset_base_url'] ?? '/quanlyphongyte/public') ?>/assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../../../public/assets/css/admin.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
                <h2>Thống kê bệnh án</h2>
                <p class="sub">Quản lý và giám sát bệnh án hệ thống</p>
            </div>

            <div class="user">
                <i class="fa fa-user-circle"></i>
                <?= $_SESSION['staff_name'] ?? 'Admin' ?>
            </div>
        </div>

        <div class="content-box">

        <!-- CARDS -->
        <div class="grid">

            <div class="card blue">
                <i class="fa fa-file-medical"></i>
                <div>
                    <h3><?= $totalRecords ?></h3>
                    <p>Tổng bệnh án</p>
                </div>
            </div>

            <div class="card green">
                <i class="fa fa-calendar"></i>
                <div>
                    <h3><?= $yearRecords ?></h3>
                    <p>Năm nay</p>
                </div>
            </div>

            <div class="card orange">
                <i class="fa fa-calendar-days"></i>
                <div>
                    <h3><?= $monthRecords ?></h3>
                    <p>Tháng này</p>
                </div>
            </div>

            <div class="card purple">
                <i class="fa fa-clock"></i>
                <div>
                    <h3><?= $todayRecords ?></h3>
                    <p>Hôm nay</p>
                </div>
            </div>

        </div>

        <!-- CHART -->
        <div class="chart-panel">

            <h3>Thống kê số bệnh án theo thời gian</h3>

            <form id="chartForm" class="filter-box">

                <select name="mode">
                    <option value="month" selected>Theo tháng</option>
                    <option value="day">Theo ngày</option>
                </select>

                <select name="year">
                    <?php for($y=date('Y');$y>=2020;$y--){ ?>
                        <option value="<?= $y ?>"><?= $y ?></option>
                    <?php } ?>
                </select>

            </form>

            <canvas id="recordChart"></canvas>

        </div>

        <!-- INFO -->
        <div class="info-grid">

            <div class="info-panel">
                <h3>Thống kê đối tượng khám</h3>

                <?php while($row = $patientTypeStats->fetch_assoc()) { ?>
                <div class="stat-box">
                    <span><?= $row['patient_type'] ?></span>
                    <span class="stat-value"><?= $row['total'] ?></span>
                </div>
                <?php } ?>
            </div>

            <div class="info-panel">
                <h3>Top 5 bệnh thường gặp</h3>

                <?php while($row = $topDiseases->fetch_assoc()) { ?>
                <div class="disease-box">
                    <span><?= $row['diagnosis'] ?></span>
                    <span class="disease-count"><?= $row['total'] ?></span>
                </div>
                <?php } ?>
            </div>

        </div>

        <!-- TABLE -->
        <div class="table-panel">

            <form id="filterForm" class="filter-box">

                <input type="date" name="from">
                <input type="date" name="to">

                <select name="patient_type">
                    <option value="">Tất cả</option>
                    <option value="Sinh viên">Sinh viên</option>
                    <option value="Giảng viên">Giảng viên</option>
                    <option value="Cán bộ">Cán bộ</option>
                </select>

                <select name="edited">
                    <option value="">Tất cả</option>
                    <option value="1">Đã chỉnh sửa</option>
                    <option value="0">Chưa chỉnh sửa</option>
                </select>

                <button class="btn">Lọc</button>

            </form>

            <table>

                <thead>
                <tr>
                    <th>Mã BA</th>
                    <th>Bệnh nhân</th>
                    <th>Loại</th>
                    <th>Chẩn đoán</th>
                    <th>Ngày khám</th>
                    <th>Số lần sửa</th>
                    <th>Thao tác</th>
                </tr>
                </thead>

                <tbody id="recordTable">

                <?php while($row = $records->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['record_id'] ?></td>
                        <td><?= $row['patient_name'] ?></td>
                        <td><?= $row['patient_type'] ?></td>
                        <td><?= $row['diagnosis'] ?></td>
                        <td><?= $row['examination_date'] ?></td>

                        <td>
                            <?php if($row['edit_count'] > 0){ ?>
                                <span class="badge-edit"><?= $row['edit_count'] ?> lần</span>
                            <?php } else { ?>
                                <span class="badge-no">0 lần</span>
                            <?php } ?>
                        </td>

                        <td>
                            <a class="history-btn"
                               href="/quanlyphongyte/public/admin/medical_records/history?id=<?= $row['record_id'] ?>">
                                Lịch sử
                            </a>
                        </td>
                    </tr>
                <?php } ?>

                </tbody>

            </table>

        </div>
        </div>

    </main>
</div>

<script>
function drawChart(labels,values){
    if(window.chart) window.chart.destroy();

    window.chart = new Chart(document.getElementById("recordChart"),{
        type:"line",
        data:{
            labels:labels,
            datasets:[{
                label:"Số bệnh án",
                data:values,
                tension:0.35,
                fill:true,
                borderWidth:3,
                pointRadius:3
            }]
        },
        options:{
            responsive:true,
            maintainAspectRatio:false,
            scales:{ y:{ beginAtZero:true } }
        }
    });
}

drawChart(
    <?= json_encode($chart['labels']) ?>,
    <?= json_encode($chart['values']) ?>
);

document.getElementById("chartForm").addEventListener("change",function(){
    const params=new URLSearchParams(new FormData(this));
    fetch("/quanlyphongyte/public/admin/medical_records/chart?"+params)
        .then(res=>res.json())
        .then(data=>drawChart(data.labels,data.values));
});

document.getElementById("filterForm").addEventListener("submit",function(e){
    e.preventDefault();
    const params=new URLSearchParams(new FormData(this));
    fetch("/quanlyphongyte/public/admin/medical_records/filter?"+params)
        .then(res=>res.text())
        .then(html=>{
            document.getElementById("recordTable").innerHTML=html;
        });
});
</script>

</body>
</html>