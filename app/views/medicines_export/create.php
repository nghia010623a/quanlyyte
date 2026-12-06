<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isView = ($mode === "view");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $isView ? "Chi tiết đơn thuốc" : "Kê đơn thuốc" ?></title>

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

/* ================= MAIN ================= */
.main {
    margin-left: 250px;
    min-height: 100vh;
}

/* ================= HEADER ================= */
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

/* CONTAINER */
.container {
    padding: 30px;
    display: flex;
    justify-content: center;
}

/* CARD */
.card {
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02);
    width: 100%;
    max-width: 750px;
}

.card h2 {
    font-size: 20px;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1.5px solid var(--border);
    padding-bottom: 15px;
}

/* MEDICINE ITEM */
.medicine-item {
    border: 1px solid var(--border);
    padding: 20px;
    margin-bottom: 16px;
    border-radius: 12px;
    background: #f8fafc;
    position: relative;
    transition: all 0.2s ease;
}

.medicine-item:hover {
    border-color: var(--accent);
    box-shadow: 0 4px 12px rgba(13, 148, 136, 0.05);
}

.remove-btn {
    position: absolute;
    top: 6px;
    right: 6px;
    background: transparent;
    border: none;
    color: var(--text-muted);
    cursor: pointer;
    font-size: 14px;
    transition: all 0.2s ease;
    padding: 4px 6px;
    border-radius: 6px;
}

.remove-btn:hover {
    color: #ef4444;
    background: rgba(239, 68, 68, 0.08);
}

.autocomplete-wrapper {
    position: relative;
    width: 100%;
}

.autocomplete-wrapper input {
    margin-top: 0 !important;
}

.suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    max-height: 220px;
    overflow-y: auto;
    z-index: 1000;
    display: none;
    margin-top: 4px;
}

.suggestions div {
    padding: 10px 14px;
    font-size: 14px;
    color: var(--text-main);
    cursor: pointer;
    transition: background-color 0.2s;
    text-align: left;
}

.suggestions div:hover {
    background-color: #f1f5f9;
    color: var(--accent);
}

.row {
    display: flex;
    gap: 12px;
    margin-top: 10px;
}

/* FORM CONTROLS */
input, select {
    padding: 10px 14px;
    width: 100%;
    border: 1px solid var(--border);
    border-radius: 8px;
    font-family: inherit;
    font-size: 14px;
    background-color: #ffffff;
    color: var(--text-main);
    transition: all 0.2s ease;
    outline: none;
}

select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml;utf8,<svg fill='%2364748b' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/><path d='M0 0h24v24H0z' fill='none'/></svg>");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 18px;
    padding-right: 36px;
    cursor: pointer;
}

input:focus, select:focus {
    border-color: var(--accent);
    background-color: #ffffff;
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
}

select:focus {
    background-image: url("data:image/svg+xml;utf8,<svg fill='%230d9488' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/><path d='M0 0h24v24H0z' fill='none'/></svg>");
}

input:disabled, select:disabled {
    background-color: #f1f5f9;
    color: var(--text-muted);
    cursor: not-allowed;
}

.medicine-item input[type="text"] {
    margin-top: 10px;
}

.medicine-item input[type="text"]:first-child {
    margin-top: 0;
}

.medicine-item .row {
    margin-top: 10px;
}

.unit-box {
    background-color: #e2e8f0;
    color: var(--text-main);
    font-weight: 600;
    text-align: center;
    width: 100px;
    flex-shrink: 0;
}

/* BUTTONS */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 20px;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    width: 100%;
    margin-top: 12px;
}

.add-btn {
    background: rgba(13, 148, 136, 0.08);
    color: var(--accent);
    border: 1px solid rgba(13, 148, 136, 0.2);
}

.add-btn:hover {
    background: var(--accent);
    color: #ffffff;
    border-color: var(--accent);
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(13, 148, 136, 0.2);
}

.submit-btn {
    background: var(--primary);
    color: #ffffff;
}

.submit-btn:hover {
    background: #002244;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(0, 51, 102, 0.2);
}

.lock-btn {
    background: #e2e8f0;
    color: var(--text-muted);
    cursor: not-allowed;
    border: 1px solid var(--border);
}

@media (max-width: 900px) {
    .sidebar { width: 70px; padding: 20px 10px; }
    .sidebar span { display: none; }
    .sidebar-logo { border-bottom: none; padding-bottom: 0; }
    .logo-circle { width: 50px; height: 50px; margin-bottom: 0; }
    .main { margin-left: 70px; }
    .nav { gap: 15px; }
    .header { padding: 0 15px; }
    .row { flex-direction: column; gap: 8px; }
    .unit-box { width: 100%; }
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

    <a href="/quanlyphongyte/public/home">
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

    <!-- HEADER -->
    <div class="header">
        <div class="nav">
            <a href="/quanlyphongyte/public/home">Bệnh nhân</a>
            <a href="/quanlyphongyte/public/appointments">Lịch khám</a>
            <a href="/quanlyphongyte/public/medical_report/list" class="active">Bệnh án</a>
        </div>

        <div class="right">
            <div class="search">
                <form method="GET" action="/quanlyphongyte/public/medical_report/list">
                    <input
                        type="text"
                        name="keyword"
                        placeholder="Tìm kiếm bệnh án..."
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

    <!-- CONTENT CONTAINER -->
    <div class="container">
        <div class="card">
            <h2>
                <i class="fa-solid <?= $isView ? 'fa-receipt' : 'fa-pills' ?>" style="color: var(--accent);"></i>
                <?= $isView ? "Chi tiết đơn thuốc đã kê" : "Kê đơn thuốc cho bệnh án" ?>
            </h2>

            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert-error" style="background-color: #fef2f2; border: 1px solid #fee2e2; color: #b91c1c; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13.5px; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span><?= htmlspecialchars($_SESSION['error']) ?></span>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <!-- JS Validation Error Box (Client side) -->
            <div id="js_error_msg" style="display: none; background-color: #fef2f2; border: 1px solid #fee2e2; color: #b91c1c; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13.5px; align-items: flex-start; gap: 8px;">
                <i class="fa-solid fa-triangle-exclamation" style="margin-top: 3px;"></i>
                <div class="error-content" style="text-align: left;"></div>
            </div>

            <!-- ================= VIEW MODE ================= -->
            <?php if ($isView): ?>

                <?php foreach ($details as $d): ?>
                <div class="medicine-item">
                    <input type="text" value="<?= htmlspecialchars($d['medicine_name']) ?>" disabled>

                    <div class="row">
                        <input type="number" value="<?= htmlspecialchars($d['quantity']) ?>" disabled>
                        <input type="text" value="<?= htmlspecialchars($d['unit']) ?>" class="unit-box" disabled>
                    </div>

                    <input type="text" value="<?= htmlspecialchars($d['dosage']) ?>" disabled style="margin-top: 10px;">
                </div>
                <?php endforeach; ?>

                <button class="btn lock-btn" disabled><i class="fa-solid fa-lock"></i> Đơn thuốc đã được lưu và khóa</button>

            <!-- ================= EDIT/CREATE MODE ================= -->
            <?php else: ?>

                <form method="POST" action="/quanlyphongyte/public/medicines_export/store">
                    <input type="hidden" name="record_id" value="<?= htmlspecialchars($record_id) ?>">

                    <!-- Dynamic Mapping Data -->
                    <script>
                    const medicineMap = {
                    <?php
                    require_once __DIR__ . '/../../../config/database.php';
                    $conn = $GLOBALS['conn'];
                    $result = mysqli_query($conn,"SELECT * FROM medicines");

                    while($row = mysqli_fetch_assoc($result)) {
                        echo '"'.addslashes($row['medicine_name']).'": {
                            id: '.$row['medicine_id'].',
                            unit: "'.addslashes($row['unit']).'"
                        },';
                    }
                    ?>
                    };
                    const BASE_URL = "/quanlyphongyte/public";
                    </script>

                    <div id="medicine-list">
                        <div class="medicine-item">
                            <div class="autocomplete-wrapper">
                                <input type="text"
                                       name="medicine_name[]"
                                       class="medicine-input"
                                       placeholder="Nhập tên thuốc..."
                                       oninput="showSuggestions(this)"
                                       onfocus="showSuggestions(this)"
                                       onblur="setTimeout(() => hideSuggestions(this), 200)"
                                       autocomplete="off"
                                       required>
                                <div class="suggestions"></div>
                            </div>

                            <input type="hidden" name="medicine_id[]" class="medicine-id">
                            <input type="hidden" name="unit_type[]" class="unit-hidden">

                            <div class="row">
                                <input type="number" name="quantity[]" min="1" placeholder="Số lượng" required>

                                <select name="lot_id[]" class="lot-select" required>
                                    <option value="">-- Chọn lô --</option>
                                </select>

                                <input type="text" class="unit-display unit-box" placeholder="Đơn vị" disabled>
                            </div>

                            <input type="text" name="dosage[]" placeholder="Liều dùng (ví dụ: Sáng 1 viên, Tối 1 viên)" required>
                        </div>
                    </div>

                    <button type="button" class="btn add-btn" onclick="addRow()"><i class="fa fa-plus"></i> Thêm thuốc</button>
                    <button type="submit" class="btn submit-btn"><i class="fa fa-save"></i> Lưu đơn thuốc</button>
                </form>

            <?php endif; ?>

        </div>
    </div>

</div>

<!-- ================= JS ================= -->
<?php if (!$isView): ?>
<script>
function syncMedicine(input) {
    let row = input.closest(".medicine-item");

    let hiddenId = row.querySelector(".medicine-id");
    let unitHidden = row.querySelector(".unit-hidden");
    let unitDisplay = row.querySelector(".unit-display");
    let lotSelect = row.querySelector(".lot-select");

    let data = medicineMap[input.value];

    if (!data) {
        hiddenId.value = "";
        unitHidden.value = "";
        unitDisplay.value = "";
        lotSelect.innerHTML = `<option value="">-- Chọn lô --</option>`;
        return;
    }

    hiddenId.value = data.id;
    unitHidden.value = data.unit;
    unitDisplay.value = data.unit;

    const medicineId = data.id;

    fetch(`${BASE_URL}/medicines_export/getLots?medicine_id=${medicineId}`)
        .then(res => res.json())
        .then(lots => {
            lotSelect.innerHTML = `<option value="">-- Chọn lô --</option>`;

            if (!Array.isArray(lots) || lots.length === 0) {
                lotSelect.innerHTML = `<option value="">Không có lô còn hạn</option>`;
                return;
            }

            lots.forEach(lot => {
                let opt = document.createElement("option");
                opt.value = lot.lot_id;
                opt.textContent =
                    `Lô ${lot.lot_id} | HSD: ${lot.expiry_date} | SL: ${lot.quantity}`;

                lotSelect.appendChild(opt);
            });
        })
        .catch(err => {
            console.error("Load lot error:", err);
            lotSelect.innerHTML = `<option value="">Lỗi tải lô</option>`;
        });
}

function addRow() {
    let container = document.getElementById("medicine-list");

    let div = document.createElement("div");
    div.classList.add("medicine-item");

    div.innerHTML = `
        <button type="button" class="remove-btn" onclick="removeRow(this)" title="Xóa dòng này">
            <i class="fa fa-times"></i>
        </button>

        <div class="autocomplete-wrapper">
            <input type="text"
                   name="medicine_name[]"
                   class="medicine-input"
                   placeholder="Nhập tên thuốc..."
                   oninput="showSuggestions(this)"
                   onfocus="showSuggestions(this)"
                   onblur="setTimeout(() => hideSuggestions(this), 200)"
                   autocomplete="off"
                   required>
            <div class="suggestions"></div>
        </div>

        <input type="hidden" name="medicine_id[]" class="medicine-id">
        <input type="hidden" name="unit_type[]" class="unit-hidden">

        <div class="row">
            <input type="number" name="quantity[]" min="1" placeholder="Số lượng" required>

            <select name="lot_id[]" class="lot-select" required>
                <option value="">-- Chọn lô --</option>
            </select>

            <input type="text" class="unit-display unit-box" placeholder="Đơn vị" disabled>
        </div>

        <input type="text" name="dosage[]" placeholder="Liều dùng (ví dụ: Sáng 1 viên, Tối 1 viên)" required>
    `;

    container.appendChild(div);
}

function removeRow(btn) {
    let row = btn.closest(".medicine-item");
    if (row) {
        row.remove();
    }
}

function showSuggestions(input) {
    let row = input.closest(".medicine-item");
    let suggBox = row.querySelector(".suggestions");
    let query = input.value.trim().toLowerCase();

    suggBox.innerHTML = "";

    let matches = [];
    for (let name in medicineMap) {
        if (name.toLowerCase().includes(query)) {
            matches.push(name);
        }
    }

    if (matches.length === 0) {
        suggBox.style.display = "none";
        return;
    }

    matches.forEach(name => {
        let div = document.createElement("div");
        div.textContent = name;
        div.onmousedown = function() {
            selectMedicine(input, name);
        };
        suggBox.appendChild(div);
    });

    suggBox.style.display = "block";
}

function hideSuggestions(input) {
    let row = input.closest(".medicine-item");
    let suggBox = row.querySelector(".suggestions");
    suggBox.style.display = "none";
}

function selectMedicine(input, name) {
    input.value = name;
    syncMedicine(input);
    
    let row = input.closest(".medicine-item");
    let suggBox = row.querySelector(".suggestions");
    suggBox.style.display = "none";
}

document.querySelector("form")?.addEventListener("submit", function(e){
    document.querySelectorAll("input[name='medicine_name[]']").forEach(i => {
        syncMedicine(i);
    });

    const items = document.querySelectorAll(".medicine-item");
    const errBox = document.getElementById("js_error_msg");

    if (items.length === 0) {
        e.preventDefault();
        errBox.querySelector(".error-content").innerHTML = "<strong>Lỗi:</strong> Đơn thuốc phải có ít nhất một loại thuốc!";
        errBox.style.display = "flex";
        errBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
    }

    let missing = [];
    for (let i = 0; i < items.length; i++) {
        const item = items[i];
        const medName = item.querySelector(".medicine-input").value.trim();
        const medId = item.querySelector(".medicine-id").value.trim();
        const qtyInput = item.querySelector("input[name='quantity[]']");
        const lotSelect = item.querySelector(".lot-select");
        const dosageInput = item.querySelector("input[name='dosage[]']");

        const qty = parseInt(qtyInput.value) || 0;
        const lotId = lotSelect.value;
        const dosage = dosageInput.value.trim();

        if (!medName) {
            missing.push(`Dòng ${i + 1}: Thiếu tên thuốc!`);
        } else if (!medId) {
            missing.push(`Dòng ${i + 1}: Thuốc "${medName}" không hợp lệ hoặc không có trong danh mục!`);
        }
        if (qty <= 0) {
            missing.push(`Dòng ${i + 1}: Số lượng thuốc phải lớn hơn 0!`);
        }
        if (!lotId) {
            missing.push(`Dòng ${i + 1}: Vui lòng chọn lô thuốc còn hạn!`);
        }
        if (!dosage) {
            missing.push(`Dòng ${i + 1}: Vui lòng điền liều dùng!`);
        }
    }

    if (missing.length > 0) {
        e.preventDefault();
        errBox.querySelector(".error-content").innerHTML = 
            "<strong>Vui lòng điền đầy đủ thông tin đơn thuốc:</strong><br>- " + missing.join("<br>- ");
        errBox.style.display = "flex";
        
        // Scroll smoothly to error message
        errBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    } else {
        errBox.style.display = "none";
    }
});
</script>
<?php endif; ?>

</body>
</html>