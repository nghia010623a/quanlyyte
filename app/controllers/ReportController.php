<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../models/ReportModel.php";
require_once __DIR__ . "/../models/Report.php"; // 👈 THÊM DÒNG NÀY


class ReportController
{
    private $model;

    public function __construct()
    {
        global $conn;

        if (!isset($conn)) {
            die("❌ Không tìm thấy biến \$conn. Kiểm tra database.php");
        }

        $this->model = new ReportModel($conn);
    }

    // 👉 trang danh sách báo cáo
    public function index()
    {
        require __DIR__ . "/../views/reports/index.php";
    }

    // 👉 preview báo cáo chi phí
    public function previewCost()
    {
        $year = $_GET['school_year'] ?? $this->getCurrentSchoolYear();
        $semester = $_GET['semester'] ?? $this->getCurrentSemester();

        [$from, $to] = $this->getRange($year, $semester);

        $data = [
            "year" => $year,
            "semester" => $semester,
            "from" => $from,
            "to" => $to,

            "importList" => $this->model->getImportList($from, $to),
            "exportList" => $this->model->getExportList($from, $to),
            "totalImport"  => $this->model->getTotalImport($from, $to),
            "totalExport"  => $this->model->getTotalExport($from, $to),
           "totalExpired" => $this->model->getTotalExpired($from, $to),
            "totalStock"   => $this->model->getTotalStock($from, $to),
            "expiredList" => $this->model->getExpiredList($from, $to),
            "stockList"   => $this->model->getStockList($from, $to),
        ];

        extract($data);

        require __DIR__ . "/../views/reports/preview_cost.php";
    }

    private function getCurrentSchoolYear()
    {
        $y = date('Y');
        return date('m') >= 8 ? "$y-" . ($y + 1) : ($y - 1) . "-$y";
    }

    private function getCurrentSemester()
    {
        return (date('m') >= 8 || date('m') <= 1) ? 1 : 2;
    }

    private function getRange($year, $semester)
    {
        [$startYear, $endYear] = explode('-', $year);

        if ($semester == 1) {
            return ["$startYear-08-01", "$endYear-01-31"];
        }

        return ["$endYear-02-01", "$endYear-07-31"];
    }

    public function previewMedicalRecord()
{
    $year =
        $_GET['school_year']
        ?? $this->getCurrentSchoolYear();

    $semester =
        $_GET['semester']
        ?? $this->getCurrentSemester();

    [$from, $to] =
        $this->getRange($year, $semester);

    $medicalRecords =
        $this->model->getMedicalRecordList($from, $to);

    $typeStats =
        $this->model->getMedicalRecordByType($from, $to);

    $facultyStats =
        $this->model->getMedicalRecordByFaculty($from, $to);

    $diseaseStats =
        $this->model->getTopDiseases($from, $to);

    require __DIR__
        . "/../views/reports/medical_record_report.php";
}
public function previewMedicine()
    {
        $reportModel = new Report();

        $expired = $reportModel->getExpiredMedicines();
        $expiring = $reportModel->getExpiringMedicines();
        $lowStock = $reportModel->getLowStockMedicines();
        $topUsed = $reportModel->getTopUsedMedicines();

        require __DIR__ . "/../views/reports/preview_medicine.php";
    }


    public function previewBudget()
{
    $reportModel = new Report();

    $budgetList = $reportModel->getReorderMedicineList();

    // tính tổng ngay từ list (không query lại)
    $total = 0;
    $temp = [];

    while ($row = $budgetList->fetch_assoc()) {
        $total += (float)$row['total_cost'];
        $temp[] = $row;
    }

    require __DIR__ . "/../views/reports/preview_budget.php";
}
}