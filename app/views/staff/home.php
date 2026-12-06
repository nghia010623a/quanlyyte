<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hệ thống Phòng Y Tế - HVNH</title>

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
:root {
    --primary: #003366;       /* Navy - Học viện Ngân hàng */
    --accent: #0d9488;        /* Teal - Y tế */
    --accent-hover: #0f766e;
    --dark: #0f172a;          /* Slate 900 */
    --sidebar-bg: #0f172a;
    --bg: #f8fafc;            /* Slate 50 */
    --border: #e2e8f0;        /* Slate 200 */
    --text-main: #1e293b;     /* Slate 800 */
    --text-muted: #64748b;    /* Slate 500 */
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Be Vietnam Pro', sans-serif;
    background: var(--bg);
    color: var(--text-main);
}

/* ================= SIDEBAR ================= */
.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    background: linear-gradient(180deg, #003366 0%, #00529c 100%);
    display: flex;
    flex-direction: column;
    padding: 24px 16px;
    box-shadow: 4px 0 15px rgba(0, 51, 102, 0.05);
    z-index: 100;
}

.sidebar-logo {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-bottom: 20px;
    margin-bottom: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.logo-circle {
    width: 76px;
    height: 76px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    margin-bottom: 12px;
    border: 2px solid rgba(255, 255, 255, 0.2);
}

.logo-circle img {
    width: 75%;
    height: 75%;
    object-fit: contain;
}

.sidebar-logo span {
    color: white;
    font-weight: 700;
    font-size: 15px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

/* MENU SIDEBAR */
.sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    margin-bottom: 6px;
    border-radius: 10px;
    text-decoration: none;
    color: #cbd5e1;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.sidebar a:hover {
    background: rgba(255, 255, 255, 0.08);
    color: white;
    transform: translateX(3px);
}

.sidebar a.logout {
    margin-top: auto;
    background: rgba(239, 68, 68, 0.1);
    color: #fca5a5;
}
.sidebar a.logout:hover {
    background: #ef4444;
    color: white;
    transform: none;
}

.sidebar a.active {
    background: rgba(255, 255, 255, 0.15);
    color: white;
    font-weight: 600;
}

/* ================= MAIN ================= */
.main {
    margin-left: 250px;
    min-height: 100vh;
}

/* ================= HEADER (WHITE PORTAL HEADER) ================= */
.header {
    height: 70px;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
    color: var(--text-main);
    border-bottom: 1px solid var(--border);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
}

/* ================= NAV NGANG ================= */
.nav {
    display: flex;
    align-items: center;
    gap: 24px;
}

.nav a {
    font-family: inherit;
    font-size: 14px;
    font-weight: 500;
    color: var(--text-muted);
    text-decoration: none;
    height: 70px;
    display: flex;
    align-items: center;
    padding: 0 4px;
    position: relative;
    transition: color 0.2s ease;
}

.nav a:hover {
    color: var(--primary);
}

.nav a.active {
    color: var(--primary);
    font-weight: 600;
}

.nav a.active::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background-color: var(--accent);
    border-radius: 3px 3px 0 0;
}

/* RIGHT */
.right {
    display: flex;
    align-items: center;
    gap: 20px;
}

/* SEARCH */
.search form {
    position: relative;
}

.search input {
    padding: 9px 40px 9px 16px;
    border-radius: 10px;
    border: 1px solid var(--border);
    outline: none;
    width: 240px;
    font-family: inherit;
    font-size: 13.5px;
    background-color: #f8fafc;
    color: var(--text-main);
    transition: all 0.2s ease;
}

.search input:focus {
    border-color: var(--accent);
    background-color: #ffffff;
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
    width: 270px;
}

.search button {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    cursor: pointer;
}

.search button i {
    color: var(--text-muted);
    font-size: 14px;
    transition: color 0.2s;
}

.search button:hover i {
    color: var(--accent);
}

.user-badge {
    font-size: 14px;
    font-weight: 600;
    color: var(--text-main);
    background-color: #f1f5f9;
    padding: 6px 12px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    gap: 6px;
    border: 1px solid var(--border);
}

/* CONTENT */
.container {
    padding: 30px;
}

.grid {
    display: grid;
    grid-template-columns: 1.8fr 1.2fr;
    gap: 24px;
}

/* CARD */
.card {
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
}

.card h3 {
    font-size: 16px;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

th {
    background: #f8fafc;
    color: var(--text-muted);
    text-align: left;
    font-size: 11.5px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 12px 16px;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}

td {
    padding: 14px 16px;
    font-size: 13.5px;
    color: var(--text-main);
    border-bottom: 1px solid #f1f5f9;
}

.text-nowrap {
    white-space: nowrap;
}

tr:last-child td {
    border-bottom: none;
}

tr:hover td {
    background-color: #fafafa;
}

/* BUTTONS */
.detail-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(13, 148, 136, 0.08);
    color: var(--accent);
    border: 1px solid rgba(13, 148, 136, 0.15);
    padding: 6px 12px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.detail-btn:hover {
    background: var(--accent);
    color: #ffffff;
    border-color: var(--accent);
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(13, 148, 136, 0.2);
}

.detail-btn:active {
    transform: translateY(0);
}

/* STATUS */
.status {
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;
    display: inline-block;
}

.done { background: #dcfce7; color: #15803d; }
.wait { background: #fef3c7; color: #b45309; }
.missed { background: #fee2e2; color: #b91c1c; }

@media (max-width: 900px) {
    .sidebar { width: 70px; padding: 20px 10px; }
    .sidebar span { display: none; }
    .sidebar-logo { border-bottom: none; padding-bottom: 0; }
    .logo-circle { width: 50px; height: 50px; margin-bottom: 0; }
    .main { margin-left: 70px; }
    .grid { grid-template-columns: 1fr; }
    .nav { gap: 15px; }
    .header { padding: 0 15px; }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="sidebar-logo">
        <div class="logo-circle">
            <img src="<?= htmlspecialchars($GLOBALS['asset_base_url'] ?? '/quanlyphongyte/public') ?>/assets/img/logo_hvnh.png" alt="HVNH Logo">
        </div>
        <span>Phòng Y Tế</span>
    </div>

    <a href="/quanlyphongyte/public/home" class="active">
        <i class="fa fa-house"></i>
        <span>Trang chủ</span>
    </a>

    <a href="/quanlyphongyte/public/medical_report/create">
        <i class="fa fa-file-medical"></i>
        <span>Tiếp nhận bệnh án</span>
    </a>

    <a href="/quanlyphongyte/public/appointments">
        <i class="fa fa-calendar"></i>
        <span>Lịch hẹn</span>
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

</div>

<!-- MAIN -->
<div class="main">

    <div class="header">

        <div class="nav">
            <a href="/quanlyphongyte/public/home" class="active">Bệnh nhân</a>
            <a href="/quanlyphongyte/public/appointments">Lịch khám</a>
            <a href="/quanlyphongyte/public/medical_report/list">Bệnh án</a>
        </div>

        <div class="right">

            <div class="search">
                <form method="GET">
                    <input
                        type="text"
                        name="keyword"
                        placeholder="Tìm kiếm bệnh nhân..."
                        value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>"
                    >
                    <button type="submit">
                        <i class="fa fa-search"></i>
                    </button>
                </form>
            </div>

            <div class="user-badge">
                <i class="fa-regular fa-user"></i>
                <span><?= isset($_SESSION['staff_name']) ? htmlspecialchars($_SESSION['staff_name']) : 'Nhân viên' ?></span>
            </div>

            

        </div>

    </div>

    <div class="container">

        <?php if (isset($_SESSION['success'])): ?>
            <div style="background: #dcfce7; color: #15803d; padding: 14px 20px; border-radius: 12px; margin-bottom: 20px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px; border: 1px solid #bbf7d0; box-shadow: 0 4px 6px -1px rgba(21, 128, 61, 0.05);">
                <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
                <span><?= htmlspecialchars($_SESSION['success']) ?></span>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="grid">

            <!-- PATIENT LIST -->
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
                    <h3 style="margin-bottom: 0;"><i class="fa-solid fa-users" style="color:var(--accent);"></i> Danh sách bệnh nhân</h3>
                    <a href="/quanlyphongyte/public/patients/create" class="detail-btn" style="padding: 8px 16px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none;">
                        <i class="fa fa-user-plus"></i> Thêm bệnh nhân
                    </a>
                </div>
                <?php
                require_once __DIR__ . '/../../../config/database.php';
                $conn = $GLOBALS['conn'];

                $keyword = "";

                if(isset($_GET['keyword'])){
                    $keyword = trim($_GET['keyword']);
                }

                // Cấu hình phân trang
                $limit = 15;
                $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
                $offset = ($page - 1) * $limit;

                // Query lấy tổng số hàng
                $count_sql = "SELECT COUNT(*) as total FROM patients";
                if($keyword != ""){
                    $keyword_safe = mysqli_real_escape_string($conn, $keyword);
                    $count_sql .= " WHERE 
                        patient_name LIKE '%$keyword_safe%'
                        OR identifier LIKE '%$keyword_safe%'
                    ";
                }
                $count_res = mysqli_query($conn, $count_sql);
                $total_rows = mysqli_fetch_assoc($count_res)['total'] ?? 0;
                $total_pages = ceil($total_rows / $limit);

                // Query lấy dữ liệu phân trang
                $sql = "SELECT * FROM patients";
                if($keyword != ""){
                    $sql .= " WHERE 
                        patient_name LIKE '%$keyword_safe%'
                        OR identifier LIKE '%$keyword_safe%'
                    ";
                }
                $sql .= " LIMIT $limit OFFSET $offset";
                $result = mysqli_query($conn, $sql);
                ?>

                <table>
                <tr>
                    <th>STT</th>
                    <th>Mã định danh</th>
                    <th>Họ và Tên</th>
                    <th>CCCD</th>
                    <th>Gmail</th>
                    <th>Chức vụ</th>
                    <th>Hành động</th>
                </tr>

                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td class="text-nowrap"><?= $row['patient_id'] ?></td>
                    <td class="text-nowrap"><?= htmlspecialchars($row['identifier']) ?></td>
                    <td class="text-nowrap"><strong><?= htmlspecialchars($row['patient_name']) ?></strong></td>
                    <td class="text-nowrap"><?= htmlspecialchars($row['cccd']) ?></td>
                    <td class="text-nowrap"><?= htmlspecialchars($row['gmail']) ?></td>
                    <td class="text-nowrap"><?= htmlspecialchars($row['patient_type']) ?></td>
                    <td class="text-nowrap">
                        <button class="detail-btn" onclick="loadPatient(<?= $row['patient_id'] ?>)">
                            <i class="fa fa-eye"></i> Xem hồ sơ
                        </button>
                    </td>
                </tr>
                <?php } ?>

                </table>

                <!-- Phân trang UI -->
                <?php if ($total_pages > 1): ?>
                <div style="display: flex; gap: 8px; margin-top: 15px; justify-content: center;">
                    <?php if ($page > 1): ?>
                        <a href="?keyword=<?= urlencode($keyword) ?>&page=<?= $page - 1 ?>" class="detail-btn" style="padding: 4px 8px; text-decoration: none;"><i class="fa fa-chevron-left"></i> Trước</a>
                    <?php endif; ?>
                    
                    <span style="font-size: 13px; align-self: center; color: var(--text-muted); font-weight: 500;">Trang <?= $page ?> / <?= $total_pages ?></span>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?keyword=<?= urlencode($keyword) ?>&page=<?= $page + 1 ?>" class="detail-btn" style="padding: 4px 8px; text-decoration: none;">Sau <i class="fa fa-chevron-right"></i></a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- RIGHT PANEL (TODAY APPOINTMENTS OR PATIENT DETAIL) -->
            <div class="card" id="right-panel">
                <h3><i class="fa-solid fa-calendar-check" style="color:var(--accent);"></i> Lịch hôm nay</h3>

                <?php
                $today = date('Y-m-d');
                $sql = "
                    SELECT a.*, p.patient_name
                    FROM appointments a
                    JOIN patients p ON a.patient_id = p.patient_id
                    WHERE a.appointment_date = '$today'
                    ORDER BY a.appointment_time ASC
                ";

                $resultToday = mysqli_query($conn, $sql);
                ?>

                <table>
                    <tr>
                        <th>Bệnh nhân</th>
                        <th>Giờ</th>
                        <th>Trạng thái</th>
                    </tr>

                    <?php if (mysqli_num_rows($resultToday) == 0) { ?>
                        <tr>
                            <td colspan="3" style="text-align:center;color:var(--text-muted);padding:20px;">
                                Không có lịch hẹn hôm nay
                            </td>
                        </tr>
                    <?php } ?>

                    <?php while ($row = mysqli_fetch_assoc($resultToday)) { ?>

                        <?php
                            // auto missed nếu quá giờ mà vẫn pending
                            $now = date('H:i:s');
                            if ($row['status'] == 'pending' && $row['appointment_time'] < $now) {
                                $row['status'] = 'missed';
                            }
                        ?>

                        <tr>
                            <td><strong><?= htmlspecialchars($row['patient_name']) ?></strong></td>
                            <td><?= htmlspecialchars($row['appointment_time']) ?></td>
                            <td>
                                <span class="status <?= $row['status'] ?>">
                                    <?= strtoupper($row['status']) ?>
                                </span>
                            </td>
                        </tr>

                    <?php } ?>
                </table>
            </div>

        </div>

    </div>

</div>

<!-- AJAX SCRIPTS -->
<script>
function loadPatient(id){
    fetch('/quanlyphongyte/public/staff/patientAjax?id=' + id)
    .then(res => res.json())
    .then(data => {
        let patient = data.patient;
        let records = data.records;
        let medicines = data.medicines;

        function box(label, value){
            return `
                <div style="
                    background:#f8fafc;
                    border:1.5px solid #f1f5f9;
                    border-radius:12px;
                    padding:12px 14px;
                    transition: all 0.2s ease;
                ">
                    <div style="font-size:11px;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px;">
                        ${label}
                    </div>
                    <div style="font-size:13.5px;font-weight:600;color:#0f172a;">
                        ${value ?? '---'}
                    </div>
                </div>
            `;
        }

        let html = `
        <!-- HEADER PROFILE -->
        <div style="
            display:flex;
            align-items:center;
            gap:16px;
            padding:20px;
            border-radius:16px;
            background:linear-gradient(135deg, #003366 0%, #0d9488 100%);
            color: white;
            box-shadow:0 10px 15px -3px rgba(0,51,102,0.15);
            margin-bottom:20px;
        ">
            <div style="
                width:56px;
                height:56px;
                border-radius:50%;
                background:rgba(255, 255, 255, 0.2);
                backdrop-filter: blur(8px);
                border: 2px solid rgba(255, 255, 255, 0.4);
                color:white;
                display:flex;
                align-items:center;
                justify-content:center;
                font-size:22px;
                font-weight:bold;
            ">
                ${patient.patient_name?.charAt(0) || "?"}
            </div>

            <div>
                <h2 style="margin:0;font-size:18px;font-weight:700;color:#ffffff;letter-spacing:0.3px;">
                    ${patient.patient_name}
                </h2>
                <div style="color:rgba(255, 255, 255, 0.85);font-size:12px;font-weight:500;text-transform:uppercase;letter-spacing:0.5px;margin-top:2px;">
                    ${patient.patient_type || '---'}
                </div>
            </div>
        </div>

        <!-- INFO GRID -->
        <div style="
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:10px;
            margin-bottom:18px;
        ">
            ${box("Mã định danh", patient.identifier)}
            ${box("CCCD", patient.cccd)}
            ${box("Gmail", patient.gmail)}
            ${box("Nhóm máu", patient.blood_type)}
            ${box("Khoa", patient.faculty)}
            ${box("Địa chỉ", patient.address)}
        </div>

        <!-- HISTORY -->
        <div style="
            font-size:14px;
            font-weight:700;
            color:#003366;
            margin:24px 0 10px;
            display:flex;
            align-items:center;
            gap:6px;
        ">
            <i class="fa fa-file-waveform" style="color:#0d9488"></i> Lịch sử khám
        </div>

        <table style="
            width:100%;
            border-collapse:collapse;
            border: 1px solid #e2e8f0;
            border-radius:12px;
            overflow:hidden;
        ">
            <tr style="background:#f8fafc;">
                <th style="padding:10px 12px;font-size:11px;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Ngày khám</th>
                <th style="padding:10px 12px;font-size:11px;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Chẩn đoán</th>
            </tr>
        `;

        if(records.length === 0){
            html += `
                <tr>
                    <td colspan="2" style="text-align:center;color:#94a3b8;padding:12px;font-size:13px;border-bottom:none;">
                        <i class="fa fa-inbox"></i> Chưa có bệnh án
                    </td>
                </tr>
            `;
        }

        records.forEach(r => {
            html += `
                <tr>
                    <td style="padding:10px 12px;font-size:13px;border-bottom:1px solid #e2e8f0;">${r.examination_date}</td>
                    <td style="padding:10px 12px;font-size:13px;border-bottom:1px solid #e2e8f0;">${r.diagnosis}</td>
                </tr>
            `;
        });

        html += `</table>`;

        // MEDICINES
        html += `
        <div style="
            font-size:14px;
            font-weight:700;
            color:#003366;
            margin:24px 0 10px;
            display:flex;
            align-items:center;
            gap:6px;
        ">
            <i class="fa-solid fa-pills" style="color:#0d9488"></i> Đơn thuốc gần đây
        </div>

        <table style="
            width:100%;
            border-collapse:collapse;
            border: 1px solid #e2e8f0;
            border-radius:12px;
            overflow:hidden;
        ">
            <tr style="background:#f8fafc;">
                <th style="padding:10px 12px;font-size:11px;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Thuốc</th>
                <th style="padding:10px 12px;font-size:11px;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;">Liều dùng</th>
            </tr>
        `;

        if(medicines.length === 0){
            html += `
                <tr>
                    <td colspan="2" style="text-align:center;color:#94a3b8;padding:12px;font-size:13px;border-bottom:none;">
                        <i class="fa fa-prescription-bottle-medical"></i> Chưa có đơn thuốc
                    </td>
                </tr>
            `;
        }

        medicines.forEach(m => {
            html += `
                <tr>
                    <td style="padding:10px 12px;font-size:13px;border-bottom:1px solid #e2e8f0;">${m.medicine_name}</td>
                    <td style="padding:10px 12px;font-size:13px;border-bottom:1px solid #e2e8f0;">${m.dosage}</td>
                </tr>
            `;
        });

        html += `</table>`;

        document.getElementById('right-panel').innerHTML = html;
    });
}
</script>

</body>
</html>
