<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Báo cáo đề xuất nhập kho thuốc</title>

<style>

body{
    background:#dcdcdc;
    font-family:"Times New Roman", serif;
    margin:0;
    padding:20px;
    font-size:13pt;
    color:#000;
}

/* A4 */
.paper{
    width:210mm;
    min-height:297mm;
    margin:auto;
    background:#fff;
    padding:25mm 20mm;
    box-shadow:0 0 15px rgba(0,0,0,.15);
    line-height:1.6;
}

/* button */
.btn-area{
    width:210mm;
    margin:auto;
    margin-bottom:15px;
    text-align:right;
}

.btn{
    background:#2563eb;
    color:#fff;
    border:none;
    padding:10px 18px;
    border-radius:6px;
    cursor:pointer;
    font-size:12pt;
}

/* header */
.top{
    display:flex;
    justify-content:space-between;
}

.left, .right{
    width:48%;
    text-align:center;
    font-size:13pt;
}

.left{ font-weight:bold; }

.right h4{
    margin:0;
    font-size:13pt;
    font-weight:bold;
}

.line{
    width:140px;
    height:1px;
    background:#000;
    margin:6px auto 0;
}

/* title */
.report-no{
    margin-top:15px;
    text-align:center;
}

.title{
    margin-top:25px;
    text-align:center;
}

.title h2{
    margin:0;
    font-size:18pt;
    text-transform:uppercase;
    font-weight:bold;
}

/* content */
.content{
    margin-top:20px;
    text-align:justify;
}

/* section */
.section-title{
    margin-top:20px;
    font-weight:bold;
}

/* table */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
    font-size:13pt;
}

table th, table td{
    border:1px solid #000;
    padding:6px;
}

table th{
    background:#f2f2f2;
    text-align:center;
}

/* center */
.center{
    text-align:center;
}

/* comment */
.comment{
    margin-top:15px;
    text-align:justify;
}

/* signature */
.signature{
    margin-top:60px;
    display:flex;
    justify-content:flex-end;
    font-size:13pt;
    age-break-inside: avoid;
    break-inside: avoid;
    page-break-inside: avoid;
}

.sign-box{
    width:260px;
    text-align:center;
}

.sign-box p{
    margin:5px 0;
}

table{
    page-break-inside: auto;
}

tr{
    page-break-inside: avoid;
    page-break-after: auto;
}
/* print */
/* ===== PRINT ===== */
@media print{
    body{
        background:#fff; 
        padding:0;
        margin:0;
    }
    .paper{
        box-shadow:none; 
        margin:0;
        width:210mm;
        /* Thay đổi quan trọng: Khử bỏ chiều cao tối thiểu khi in để nội dung co giãn tự nhiên */
        min-height: auto !important; 
        height: auto !important;
        padding: 20mm 20mm; /* Giảm nhẹ padding trên dưới khi in */
    }
    .btn-area{
        display:none;
    }
}

</style>
</head>

<body>

<div class="btn-area">
    <button class="btn" onclick="window.print()">In / Xuất PDF</button>
</div>

<div class="paper">

<!-- QUỐC HIỆU -->
<div class="top">

    <div class="left">
        HỌC VIỆN NGÂN HÀNG<br>
        PHÒNG Y TẾ
        <div class="line"></div>
    </div>

    <div class="right">
        <h4>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</h4>
        <strong>Độc lập - Tự do - Hạnh phúc</strong>
        <div class="line"></div>
    </div>

</div>

<div class="report-no">
    Số: ....../BC-PYT
</div>

<!-- TITLE -->
<div class="title">
    <h2>BÁO CÁO ĐỀ XUẤT NHẬP KHO THUỐC</h2>
    <p></p>
</div>

<!-- INTRO -->
<div class="content">
    <strong>Kính gửi:</strong> Ban Giám đốc Học viện Ngân hàng.

    <p>
        Căn cứ tình hình tồn kho thực tế, thuốc hết hạn và mức tồn tối thiểu,
        Phòng Y tế lập báo cáo đề xuất nhập bổ sung thuốc nhằm đảm bảo hoạt động khám chữa bệnh
        và dự trữ thuốc trong Học viện.
    </p>
</div>

<!-- TABLE -->
<div class="section-title">
I. Danh sách thuốc cần nhập bổ sung
</div>

<table>

<tr>
    <th>STT</th>
    <th>Tên thuốc</th>
    <th>Đơn vị</th>
    <th>Tồn hợp lệ</th>
    <th>Tồn hết hạn</th>
    <th>Mức tối thiểu</th>
    <th>Cần nhập</th>
    <th>Giá TB</th>
    <th>Thành tiền</th>
</tr>

<?php $stt = 1; $total = 0; ?>

<?php if (!empty($temp)): ?>
    <?php foreach ($temp as $row): ?>
        <?php $total += $row['total_cost']; ?>
        <tr>
            <td class="center"><?= $stt++ ?></td>
            <td><?= $row['medicine_name'] ?></td>
            <td class="center"><?= $row['unit'] ?></td>
            <td class="center"><?= $row['valid_stock'] ?></td>
            <td class="center"><?= $row['expired_stock'] ?></td>
            <td class="center"><?= $row['min_quantity'] ?></td>
            <td class="center"><?= $row['need_quantity'] ?></td>
            <td class="center"><?= number_format($row['avg_price']) ?></td>
            <td class="center"><?= number_format($row['total_cost']) ?></td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="9" class="center">Không có thuốc cần nhập thêm</td>
    </tr>
<?php endif; ?>

<!-- TOTAL -->
<tr>
    <td colspan="8" class="center"><b>TỔNG KINH PHÍ ĐỀ XUẤT</b></td>
    <td class="center"><b><?= number_format($total) ?> VNĐ</b></td>
</tr>

</table>

<!-- COMMENT -->
<div class="section-title">
II. Nhận xét và kiến nghị
</div>

<div class="comment">

<p>
Qua rà soát hệ thống kho thuốc, một số loại thuốc đã phát sinh thiếu hụt so với mức tồn tối thiểu
và một số lô thuốc đã hết hạn sử dụng cần loại bỏ.
</p>

<ul>
    <li>Tiến hành nhập bổ sung các thuốc thiếu so với định mức.</li>
    <li>Loại bỏ thuốc hết hạn theo quy định.</li>
    <li>Ưu tiên nhập các thuốc có mức thiếu cao.</li>
</ul>

</div>

<!-- SIGN -->
<div class="signature">

        <div class="sign-box">

            <p>
                Hà Nội, ngày <?= date('d') ?>
                tháng <?= date('m') ?>
                năm <?= date('Y') ?>
            </p>

            <p><strong>NGƯỜI LẬP BÁO CÁO</strong></p>

            <br><br><br><br>

            <p>
                <strong>
                    <?= $_SESSION['staff_name'] ?? '' ?>
                </strong>
            </p>

        </div>

    </div>

</div>

</body>
</html>