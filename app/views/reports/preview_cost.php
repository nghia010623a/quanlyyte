<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$importList = $importList ?? [];
$exportList = $exportList ?? [];
$expiredList = $expiredList ?? [];
$stockList = $stockList ?? [];

/* =========================
   LẤY PARAM TỪ INDEX
========================= */
$semester = $_GET['semester'] ?? '1';
$schoolYear = $_GET['school_year'] ?? '2025-2026';

/* =========================
   FORMAT KỲ BÁO CÁO CHUẨN HVNH
========================= */
if ($semester === 'all') {
    $reportPeriod = "BÁO CÁO TỔNG HỢP - NĂM HỌC $schoolYear";
} else {
    $reportPeriod = "BÁO CÁO HỌC KỲ $semester - NĂM HỌC $schoolYear";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Báo cáo chi phí thuốc</title>

<style>

body{
    font-family:"Times New Roman", serif;
    font-size:14px;
    background:#dcdcdc;
    margin:0;
    padding:20px;
}

/* BUTTON */
.export-btn{
    position:fixed;
    top:20px;
    right:20px;
}

.export-btn button{
    padding:10px 15px;
    background:#2563eb;
    color:#fff;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

/* A4 */
.paper{
    width:200mm;
    margin:0 auto;
    background:#fff;
    padding:10mm;
    box-sizing:border-box;
    line-height:1.6;
}
/* HEADER */
.top{
    display:flex;
    justify-content:space-between;
}

.left,.right{
    width:45%;
    text-align:center;
    font-weight:bold;
}

.line{
    width:120px;
    height:1px;
    background:#000;
    margin:5px auto;
}

/* TITLE */
.title{
    text-align:center;
    margin-top:15px;
}

.title h2{
    margin:0;
    font-size:18px;
    text-transform:uppercase;
}

/* META */
.meta{
    text-align:center;
    margin-top:8px;
    font-style:italic;
}

/* TEXT */
.justify{
    text-align:justify;
    text-indent:30px;
    margin-top:10px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
    font-size:12px;
    page-break-inside:auto;
}

th,td{
    border:1px solid #000;
    padding:5px;
    text-align:center;
}

tr{
    page-break-inside:avoid !important;
    page-break-after:auto;
}

td:nth-child(2),
th:nth-child(2){
    width:110px;
    word-break:break-word;
}

/* SECTION */
h3{
    margin-top:18px;
    font-size:15px;
}

/* SIGN */
.signature{
    margin-top:60px;
    text-align:right;
}
.action-bar{
    position:fixed;
    top:15px;
    right:15px;
    display:flex;
    gap:10px;
    z-index:999;
}

.btn{
    padding:10px 14px;
    border:none;
    border-radius:10px;
    font-weight:600;
    cursor:pointer;
    font-size:14px;
    transition:.2s;
    box-shadow:0 2px 8px rgba(0,0,0,.12);
}

/* BACK BUTTON */
.btn-back{
    background:#6b7280;
    color:#fff;
}

.btn-back:hover{
    background:#4b5563;
}

/* EXPORT BUTTON */
.btn-export{
    background:#2563eb;
    color:#fff;
}

.btn-export:hover{
    background:#1d4ed8;
}
/* PRINT */
@media print{
    body{background:#fff;padding:0;}
    .export-btn{display:none;}
    .paper{box-shadow:none;margin:0;width:100%;}
}
.paper{
    box-sizing:border-box;
    box-shadow:0 5px 25px rgba(0,0,0,.12);
}

/* PDF */

table{
    page-break-inside:auto;
}

tr{
    page-break-inside:avoid;
    page-break-after:auto;
}

h3{
    page-break-after:avoid;
}

.signature{
    page-break-inside:avoid;
}

.page-break{
    page-break-before:always;
}

/* Action bar */

.action-bar{
    position:fixed;
    top:20px;
    right:20px;
    display:flex;
    gap:10px;
    z-index:999;
}

.btn{
    padding:10px 16px;
    border:none;
    border-radius:10px;
    font-weight:600;
    cursor:pointer;
    font-size:14px;
    transition:.2s;
    box-shadow:0 2px 10px rgba(0,0,0,.15);
}

.btn:hover{
    transform:translateY(-2px);
}

.btn-back{
    background:#6b7280;
    color:#fff;
}

.btn-export{
    background:#dc2626;
    color:#fff;
}

</style>
</head>

<body>

<div class="action-bar">

    <button class="btn btn-back" onclick="goBack()">
        ⬅ Quay lại
    </button>

   <button class="btn btn-export" onclick="exportPDF()">
    📄 Xuất PDF
</button>

</div>
<div class="paper">

<!-- HEADER -->
<div class="top">
    <div class="left">
        HỌC VIỆN NGÂN HÀNG<br>PHÒNG Y TẾ
        <div class="line"></div>
    </div>

    <div class="right">
        CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM<br>
        Độc lập - Tự do - Hạnh phúc
        <div class="line"></div>
    </div>
</div>

<div class="title">
    <h2>BÁO CÁO CHI PHÍ SỬ DỤNG THUỐC</h2>
</div>

<div class="meta">
    <b><?= $reportPeriod ?></b>
</div>

<div class="meta">
    KÍNH GỬI: BAN GIÁM ĐỐC HỌC VIỆN NGÂN HÀNG
</div>

<div class="justify">
Báo cáo này tổng hợp tình hình nhập – xuất – tồn và chi phí sử dụng thuốc tại Phòng Y tế Học viện Ngân hàng trong kỳ báo cáo, phục vụ công tác quản lý tài chính và đánh giá hiệu quả sử dụng thuốc.
</div>

<?php
$t1=0;$t2=0;$t3=0;$t4=0;
?>

<!-- IMPORT -->
<h3>I. CHI PHÍ NHẬP THUỐC</h3>

<table>
<tr>
<th>Thuốc</th><th>Lô</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th>
</tr>

<?php foreach($importList as $i): $t1+=$i['total_price']; ?>
<tr>
<td><?= $i['medicine_name'] ?></td>
<td><?= $i['lot_code'] ?? '-' ?></td>
<td><?= $i['quantity'] ?></td>
<td><?= number_format($i['unit_price']) ?></td>
<td><?= number_format($i['total_price']) ?></td>
</tr>
<?php endforeach; ?>

<tr class="total">
<td colspan="4">TỔNG NHẬP</td>
<td><?= number_format($t1) ?></td>
</tr>
</table>

<!-- EXPORT -->
<h3>II. CHI PHÍ SỬ DỤNG</h3>

<table>
<tr>
<th>Thuốc</th><th>Lô</th><th>SL</th><th>Đơn giá</th><th>Giá trị</th>
</tr>

<?php foreach($exportList as $e): $t2+=$e['total_price']; ?>
<tr>
<td><?= $e['medicine_name'] ?></td>
<td><?= $e['lot_code'] ?? '-' ?></td>
<td><?= $e['quantity'] ?></td>
<td><?= number_format($e['unit_price']) ?></td>
<td><?= number_format($e['total_price']) ?></td>
</tr>
<?php endforeach; ?>

<tr class="total">
<td colspan="4">TỔNG SỬ DỤNG</td>
<td><?= number_format($t2) ?></td>
</tr>
</table>

<!-- EXPIRED -->
<h3>III. THUỐC HẾT HẠN</h3>

<table>
<tr>
<th>Thuốc</th><th>Lô</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th>
</tr>

<?php foreach($expiredList as $e):
$total=$e['quantity']*$e['unit_price'];
$t3+=$total;
?>
<tr>
<td><?= $e['medicine_name'] ?></td>
<td><?= $e['lot_code'] ?></td>
<td><?= $e['quantity'] ?></td>
<td><?= number_format($e['unit_price']) ?></td>
<td><?= number_format($total) ?></td>
</tr>
<?php endforeach; ?>

<tr class="total">
<td colspan="4">TỔNG HẾT HẠN</td>
<td><?= number_format($t3) ?></td>
</tr>
</table>

<!-- STOCK -->
<h3>IV. TỒN KHO</h3>

<table>
<tr>
<th>Thuốc</th><th>Lô</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th>
</tr>

<?php foreach($stockList as $s):
$total=$s['quantity']*$s['unit_price'];
$t4+=$total;
?>
<tr>
<td><?= $s['medicine_name'] ?></td>
<td><?= $s['lot_code'] ?></td>
<td><?= $s['quantity'] ?></td>
<td><?= number_format($s['unit_price']) ?></td>
<td><?= number_format($total) ?></td>
</tr>
<?php endforeach; ?>

<tr class="total">
<td colspan="4">TỔNG TỒN</td>
<td><?= number_format($t4) ?></td>
</tr>
</table>

<div class="page-break"></div>


<br><br>

<b>V. GHI CHÚ VÀ GIẢI PHÁP</b><br>
- Giá trị thuốc hết hạn phát sinh trong kỳ cần được xem là khoản chi phí tổn thất trực tiếp, do đó cần được theo dõi riêng biệt để phục vụ đánh giá hiệu quả sử dụng ngân sách thuốc.<br><br>

- Đối với tình trạng tồn kho kéo dài dẫn đến hết hạn sử dụng, cần rà soát lại kế hoạch nhập thuốc theo nhu cầu thực tế, tránh nhập vượt mức sử dụng trong từng kỳ học.<br><br>

- Ưu tiên áp dụng nguyên tắc “nhập theo nhu cầu – sử dụng theo vòng đời thuốc (FIFO)” nhằm giảm thiểu nguy cơ thuốc bị tồn đọng lâu ngày trong kho.<br><br>

- Định kỳ tổng hợp danh mục thuốc chậm luân chuyển để điều chỉnh kế hoạch phân bổ hoặc giảm số lượng nhập trong các kỳ tiếp theo, hạn chế phát sinh chi phí do hủy thuốc hết hạn.<br>


<!-- SIGN -->
<div class="signature">
<p>Hà Nội, ngày <?= date('d/m/Y') ?></p>
<b>NGƯỜI LẬP BÁO CÁO</b><br><br><br>
<b><?= $_SESSION['staff_name'] ?? '................' ?></b>
</div>

</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>

function goBack(){
    window.location.href = "/quanlyphongyte/public/reports";
}
function exportPDF(){

    const actionBar =
        document.querySelector('.action-bar');

    actionBar.style.display = 'none';

    const element =
        document.querySelector('.paper');

    const semester =
        "<?= $semester ?>";

    const schoolYear =
        "<?= $schoolYear ?>";

    const opt = {

        margin:[5,5,5,5],

        filename:
        `BaoCaoChiPhiThuoc_HK${semester}_${schoolYear}.pdf`,

        image:{
            type:'jpeg',
            quality:0.98
        },

        html2canvas:{
            scale:1.3,
            useCORS:true,
            letterRendering:true,
            scrollY:0
        },

        jsPDF:{
            unit:'mm',
            format:'a4',
            orientation:'portrait'
        },

        pagebreak:{
            mode:['avoid-all','css','legacy']
        }
    };

    html2pdf()
        .set(opt)
        .from(element)
        .save()
        .then(() => {
            actionBar.style.display = 'flex';
        });
}




</script>

</body>
</html>