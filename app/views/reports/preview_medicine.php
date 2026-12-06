<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Báo cáo tình trạng kho thuốc</title>

<style>

body{
    background:#dcdcdc;
    font-family:"Times New Roman", serif;
    margin:0;
    padding:20px;
}

.paper{
    width:210mm;
    min-height:297mm;
    margin:auto;
    background:#fff;
    padding:25mm 20mm;
    box-shadow:0 0 15px rgba(0,0,0,.15);
    line-height:1.6;
}

.btn-area{
    width:210mm;
    margin:auto;
    margin-bottom:15px;
    text-align:right;
}

.btn{
    background:#2563eb;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:6px;
    cursor:pointer;
}

.top{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
}

.left{
    width:40%;
    text-align:center;
    font-weight:bold;
}

.right{
    width:50%;
    text-align:center;
}

.right h4{
    margin:0;
    font-size:18px;
}

.line{
    width:120px;
    height:1px;
    background:black;
    margin:5px auto 0;
}

.report-no{
    margin-top:15px;
    text-align:center;
}

.title{
    margin-top:30px;
    text-align:center;
}

.title h2{
    margin:0;
    text-transform:uppercase;
}

.title p{
    margin-top:10px;
}

.content{
    margin-top:25px;
    text-align:justify;
}

.section-title{
    margin-top:25px;
    font-weight:bold;
    font-size:18px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

table th,
table td{
    border:1px solid #000;
    padding:8px;
}

table th{
    text-align:center;
    background:#f3f3f3;
}

.center{
    text-align:center;
}

.comment{
    margin-top:25px;
    text-align:justify;
}

.signature{
    margin-top:50px;
    display:flex;
    justify-content:flex-end;
}

.sign-box{
    width:250px;
    text-align:center;
}

.sign-box p{
    margin:4px 0;
}

.print-hide{
    display:block;
}

@media print{

    body{
        background:white;
        padding:0;
    }

    .paper{
        box-shadow:none;
        width:auto;
        min-height:auto;
        margin:0;
        padding:0;
    }

    .print-hide{
        display:none;
    }
}

</style>
</head>
<body>

<div class="btn-area print-hide">
    <button class="btn" onclick="window.print()">
        In / Xuất PDF
    </button>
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

    <!-- TIÊU ĐỀ -->

    <div class="title">

        <h2>
            BÁO CÁO TÌNH TRẠNG KHO THUỐC
        </h2>

        <p>
            Ngày lập báo cáo:
            <?= date('d/m/Y') ?>
        </p>

    </div>

    <!-- KÍNH GỬI -->

    <div class="content">

        <strong>Kính gửi:</strong>
        Ban Giám đốc Học viện Ngân hàng.

        <p>
            Phòng Y tế tiến hành rà soát và kiểm kê tình trạng kho thuốc
            hiện có nhằm phục vụ công tác quản lý, sử dụng và đề xuất bổ sung
            thuốc phục vụ chăm sóc sức khỏe sinh viên và cán bộ trong Học viện.
        </p>

    </div>

    <!-- PHẦN I -->

    <div class="section-title">
        I. Danh sách thuốc đã hết hạn
    </div>

    <table>

        <tr>
            <th width="60">STT</th>
            <th>Tên thuốc</th>
            <th>Mã lô</th>
            <th>Hạn sử dụng</th>
            <th>Số lượng</th>
        </tr>

        <?php
        $stt = 1;
        while($row = $expired->fetch_assoc()):
        ?>

        <tr>
            <td class="center"><?= $stt++ ?></td>
            <td><?= $row['medicine_name'] ?></td>
            <td><?= $row['lot_code'] ?></td>
            <td class="center">
                <?= date('d/m/Y', strtotime($row['expiry_date'])) ?>
            </td>
            <td class="center"><?= $row['quantity'] ?></td>
        </tr>

        <?php endwhile; ?>

    </table>

    <!-- PHẦN II -->

    <div class="section-title">
        II. Danh sách thuốc sắp hết hạn (30 ngày)
    </div>

    <table>

        <tr>
            <th width="60">STT</th>
            <th>Tên thuốc</th>
            <th>Mã lô</th>
            <th>Hạn sử dụng</th>
            <th>Số lượng</th>
        </tr>

        <?php
        $stt = 1;
        while($row = $expiring->fetch_assoc()):
        ?>

        <tr>
            <td class="center"><?= $stt++ ?></td>
            <td><?= $row['medicine_name'] ?></td>
            <td><?= $row['lot_code'] ?></td>
            <td class="center">
                <?= date('d/m/Y', strtotime($row['expiry_date'])) ?>
            </td>
            <td class="center"><?= $row['quantity'] ?></td>
        </tr>

        <?php endwhile; ?>

    </table>

    <!-- PHẦN III -->

    <div class="section-title">
        III. Danh sách thuốc tồn kho thấp
    </div>

    <table>

        <tr>
            <th width="60">STT</th>
            <th>Tên thuốc</th>
            <th>Tổng số lượng tồn</th>
        </tr>

        <?php
        $stt = 1;
        while($row = $lowStock->fetch_assoc()):
        ?>

        <tr>
            <td class="center"><?= $stt++ ?></td>
            <td><?= $row['medicine_name'] ?></td>
            <td class="center"><?= $row['total_quantity'] ?></td>
        </tr>

        <?php endwhile; ?>

    </table>

    <!-- NHẬN XÉT -->

    <div class="section-title">
        IV. Nhận xét và kiến nghị
    </div>

    <div class="comment">

        <p>
            Qua kiểm kê kho thuốc tại thời điểm lập báo cáo,
            Phòng Y tế ghi nhận một số lô thuốc đã hết hạn sử dụng,
            một số lô thuốc sắp hết hạn trong vòng 30 ngày
            và một số loại thuốc có số lượng tồn kho thấp.
        </p>

        <p>
            Đề nghị Ban Giám đốc xem xét cho phép:
        </p>

        <ul>
            <li>Tiến hành xử lý các thuốc đã hết hạn theo quy định.</li>
            <li>Ưu tiên sử dụng các thuốc sắp hết hạn.</li>
            <li>Bổ sung kinh phí để nhập các thuốc tồn kho thấp.</li>
        </ul>

    </div>

    <!-- CHỮ KÝ -->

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