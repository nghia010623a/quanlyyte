
<?php

require_once "../app/models/AdminMedicalRecord.php";

class AdminMedicalRecordController
{
    private $model;

    public function __construct()
    {
        $this->model = new AdminMedicalRecord();
    }

    /**
     * Trang thống kê bệnh án
     */
    
    public function index()
    {
        $mode = $_GET['mode'] ?? 'month';

        $from = $_GET['from'] ?? '';
        $to = $_GET['to'] ?? '';
        $patientType = $_GET['patient_type'] ?? '';
        $edited = $_GET['edited'] ?? '';

        // ===== CARD =====
        $totalRecords = $this->model->getTotalRecords();

        $yearRecords = $this->model->getYearRecords();

        $monthRecords = $this->model->getMonthRecords();

        $todayRecords = $this->model->getTodayRecords();

        // ===== BIỂU ĐỒ =====
        $chart = $this->model->getChartData($mode);

        // ===== THỐNG KÊ ĐỐI TƯỢNG =====
        $patientTypeStats = $this->model->getPatientTypeStats();

        // ===== TOP BỆNH =====
        $topDiseases = $this->model->getTopDiseases();

        // ===== DANH SÁCH BỆNH ÁN =====
        $records = $this->model->getRecords(
            $from,
            $to,
            $patientType,
            $edited
        );

        require "../app/views/admin/medical_records/index.php";
    }

    /**
     * Lịch sử chỉnh sửa bệnh án
     */
    public function history()
    {
        if (!isset($_GET['id'])) {

            header(
                "Location: /quanlyphongyte/public/admin/medical_records"
            );

            exit;
        }

        $recordId = (int)$_GET['id'];

        $record =
            $this->model->getRecordInfo($recordId);

        $logs =
            $this->model->getHistory($recordId);

        require "../app/views/admin/medical_records/history.php";
    }
    public function filter()
{
    $from = $_GET['from'] ?? '';
    $to = $_GET['to'] ?? '';
    $patientType = $_GET['patient_type'] ?? '';
    $edited = $_GET['edited'] ?? '';

    $records = $this->model->getRecords(
        $from,
        $to,
        $patientType,
        $edited
    );

    while($row = $records->fetch_assoc()) {

        echo "<tr>";

        echo "<td>{$row['record_id']}</td>";
        echo "<td>{$row['patient_name']}</td>";
        echo "<td>{$row['patient_type']}</td>";
        echo "<td>{$row['diagnosis']}</td>";
        echo "<td>{$row['examination_date']}</td>";

        echo "<td>";

        if($row['edit_count'] > 0){
            echo "<span class='badge-edit'>{$row['edit_count']} lần</span>";
        }else{
            echo "<span class='badge-no'>0 lần</span>";
        }

        echo "</td>";

        echo "<td>
        <a class='history-btn'
        href='/quanlyphongyte/public/admin/medical_records/history?id={$row['record_id']}'>
        Lịch sử
        </a>
        </td>";

        echo "</tr>";
    }

    exit;
}
public function chart()
{
    $mode =$_GET['mode']?? 'month';
    $year =$_GET['year']?? date('Y');
    $chart = $this->model ->getChartData($mode,$year);
    header('Content-Type: application/json');
    echo json_encode($chart);
}
}

