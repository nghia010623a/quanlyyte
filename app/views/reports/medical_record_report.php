<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$medicalRecords = $medicalRecords ?? [];
$typeStats = $typeStats ?? [];
$facultyStats = $facultyStats ?? [];
$diseaseStats = $diseaseStats ?? [];

$semester = $_GET['semester'] ?? '1';
$schoolYear = $_GET['school_year'] ?? '2025-2026';

if ($semester === 'all') {
    $reportPeriod = "BÁO CÁO TỔNG HỢP - NĂM HỌC $schoolYear";
} else {
    $reportPeriod = "BÁO CÁO BỆNH ÁN HỌC KỲ $semester - NĂM HỌC $schoolYear";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Báo cáo bệnh án</title>

<style>
body{
    font-family:"Times New Roman", serif;
    font-size:14px;
    background:#dcdcdc;
    margin:0;
    padding:20px;
}

/* ACTION BAR */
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

/* A4 */
.paper{
    width:190mm;
    min-height:277mm;
    margin:0 auto;
    background:#fff;
    padding:10mm 5mm 10mm 10mm;
    box-sizing:border-box;
    line-height:1.6;
    box-shadow:0 5px 25px rgba(0,0,0,.12);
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

/* SECTION */
h3{
    margin-top:18px;
    font-size:15px;
    font-weight:bold;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
    font-size:12px;
    page-break-inside:auto;
    table-layout:fixed;
}

th,td{
    border:1px solid #000;
    padding:5px;
    text-align:center;
}
th,td{
    border:1px solid #000;
    padding:5px;
    text-align:center;

    word-break:break-word;
    overflow-wrap:break-word;
}

th{
    background:#f3f3f3;
}

/* SIGN */
.signature{
    margin-top:60px;
    text-align:right;
    page-break-inside:avoid;
}


/* PDF */

@media print{
    body{
        background:#fff;
        padding:0;
    }

    .paper{
        width:100%;
        box-shadow:none;
        margin:0;
    }

    .action-bar{
        display:none;
    }
}
</style>
</head>

<body>

<div class="action-bar">
    <button class="btn btn-back" onclick="goBack()">⬅ Quay lại</button>
    <button class="btn btn-export" onclick="exportPDF()">📄 Xuất PDF</button>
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
    <h2>BÁO CÁO BỆNH ÁN</h2>
</div>

<div class="meta">
    <b><?= $reportPeriod ?></b>
</div>

<div class="meta">
    KÍNH GỬI: BAN GIÁM ĐỐC HỌC VIỆN NGÂN HÀNG
</div>

<div class="justify">
Báo cáo này tổng hợp tình hình khám chữa bệnh và quản lý hồ sơ bệnh án tại Phòng Y tế Học viện Ngân hàng trong kỳ báo cáo, phục vụ công tác theo dõi sức khỏe, đánh giá tình hình bệnh tật và hỗ trợ công tác quản lý y tế.
</div>

<!-- I -->
<h3>I. TỔNG QUAN BỆNH ÁN</h3>
<p>
Trong kỳ báo cáo, hệ thống ghi nhận <b><?= count($medicalRecords) ?></b> hồ sơ bệnh án.
Dữ liệu phục vụ công tác theo dõi sức khỏe và thống kê y tế.
</p>

<!-- II -->
<h3>II. DANH SÁCH BỆNH ÁN</h3>

<table>
<tr>
    <th>STT</th>
    <th>Mã BN</th>
    <th>Họ tên</th>
    <th>Đối tượng</th>
    <th>Khoa</th>
    <th>Chẩn đoán</th>
    <th>Ngày khám</th>
</tr>

<?php $stt = 1; foreach($medicalRecords as $r): ?>
<tr>
    <td><?= $stt++ ?></td>
    <td><?= $r['identifier'] ?></td>
    <td><?= $r['patient_name'] ?></td>
    <td><?= $r['patient_type'] ?></td>
    <td><?= $r['faculty'] ?></td>
    <td><?= $r['diagnosis'] ?></td>
    <td><?= date('d/m/Y', strtotime($r['examination_date'])) ?></td>
</tr>
<?php endforeach; ?>
</table>

<!-- III -->
<h3>III. THỐNG KÊ THEO ĐỐI TƯỢNG</h3>
<table>
<tr><th>Đối tượng</th><th>Số lượng</th></tr>
<?php foreach($typeStats as $t): ?>
<tr>
    <td><?= $t['patient_type'] ?></td>
    <td><?= $t['total'] ?></td>
</tr>
<?php endforeach; ?>
</table>

<!-- IV -->
<h3>IV. THỐNG KÊ THEO KHOA</h3>
<table>
<tr><th>Khoa</th><th>Số lượt</th></tr>
<?php foreach($facultyStats as $f): ?>
<tr>
    <td><?= $f['faculty'] ?></td>
    <td><?= $f['total'] ?></td>
</tr>
<?php endforeach; ?>
</table>

<!-- V -->
<h3>V. THỐNG KÊ BỆNH PHỔ BIẾN</h3>
<table>
<tr><th>Bệnh</th><th>Số ca</th></tr>
<?php foreach($diseaseStats as $d): ?>
<tr>
    <td><?= $d['diagnosis'] ?></td>
    <td><?= $d['total'] ?></td>
</tr>
<?php endforeach; ?>
</table>
<!-- VI -->
<h3>VI. NHẬN XÉT ĐÁNH GIÁ</h3>

<ul>
    <li>Trong kỳ báo cáo, Phòng Y tế đã thực hiện tiếp nhận, khám chữa bệnh và quản lý hồ sơ bệnh án theo đúng quy trình chuyên môn.</li>

    <li>Toàn bộ hồ sơ bệnh án được cập nhật và lưu trữ đầy đủ, phục vụ công tác theo dõi sức khỏe, thống kê và quản lý y tế trong Học viện.</li>

    <li>Kết quả thống kê cho thấy nhu cầu khám chữa bệnh phát sinh thường xuyên, chủ yếu tập trung ở các bệnh lý thông thường và các vấn đề sức khỏe học đường.</li>

    <li>Việc phân loại bệnh án theo đối tượng và đơn vị đào tạo đã hỗ trợ hiệu quả cho công tác tổng hợp, đánh giá tình hình sức khỏe và xây dựng kế hoạch chăm sóc sức khỏe phù hợp.</li>

    <li>Trong kỳ báo cáo không ghi nhận các trường hợp dịch bệnh nghiêm trọng ảnh hưởng đến hoạt động học tập và công tác của Học viện.</li>
</ul>

<!-- VII -->
<h3>VII. KIẾN NGHỊ</h3>

<ul>
    <li>Tiếp tục hoàn thiện và nâng cao hiệu quả quản lý hồ sơ bệnh án điện tử nhằm bảo đảm tính chính xác, đầy đủ và thuận tiện trong công tác tra cứu.</li>

    <li>Tăng cường công tác tuyên truyền, giáo dục sức khỏe và phòng chống bệnh theo mùa cho sinh viên, học viên và cán bộ.</li>

    <li>Thường xuyên theo dõi các nhóm bệnh có tần suất xuất hiện cao để chủ động triển khai các biện pháp phòng ngừa phù hợp.</li>

    <li>Định kỳ rà soát, cập nhật dữ liệu bệnh án nhằm phục vụ tốt hơn công tác thống kê, báo cáo và quản lý sức khỏe cộng đồng trong Học viện.</li>
</ul>

<div class="signature">
    <p>Hà Nội, ngày <?= date('d/m/Y') ?></p>
    <b>NGƯỜI LẬP BÁO CÁO</b><br><br><br>
    <b><?= $_SESSION['staff_name'] ?? '' ?></b>
</div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
function goBack(){
    window.location.href="/quanlyphongyte/public/reports";
}

function exportPDF(){

    const bar = document.querySelector('.action-bar');
    bar.style.display = 'none';

    html2pdf().set({

        margin:[10,10,10,10],

        filename:`BaoCaoBenhAn_<?= $semester ?>_<?= $schoolYear ?>.pdf`,

        image:{
            type:'jpeg',
            quality:0.98
        },

        html2canvas:{
            scale:2,
            useCORS:true
        },

        jsPDF:{
            unit:'mm',
            format:'a4',
            orientation:'portrait'
        },

        pagebreak:{
            mode:['css']
        }

    })
    .from(document.querySelector('.paper'))
    .save()
    .then(()=>{
        bar.style.display='flex';
    });
}
</script>

</body>
</html>