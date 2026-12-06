<?php
require_once "../app/models/MedicalReport.php";

class MedicalReportController {

 
    // ================= LIST =================
   public function list() {

    $model = new MedicalReport();

    // lấy keyword từ ô search
    $keyword = "";

    if(isset($_GET['keyword'])) {
        $keyword = trim($_GET['keyword']);
    }

    // nếu có keyword thì search
    if($keyword != "") {

        $reports = $model->searchByPatientName($keyword);

    } else {

        // không search thì hiện toàn bộ
        $reports = $model->getAll();
    }

    require "../app/views/medical_report/list.php";
}

    // ================= CREATE =================
    public function create() {
        require "../app/views/medical_report/create.php";
    }

    // ================= STORE =================
    public function store() {

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: /quanlyphongyte/public/medical_report/create");
        exit;
    }

    if (!isset($_SESSION['staff_id']) && !isset($_SESSION['user']['staff_id'])) {
        header("Location: /quanlyphongyte/public/login");
        exit;
    }

    $staff_id = $_SESSION['staff_id'] ?? $_SESSION['user']['staff_id'];

    $patient_id = $_POST['patient_id'] ?? null;
    $diagnosis = trim($_POST['diagnosis'] ?? '');
    $symptoms = trim($_POST['symptoms'] ?? '');
    $examination_date = $_POST['examination_date'] ?? null;

    if (empty($patient_id) || empty($diagnosis) || empty($symptoms) || empty($examination_date)) {
        $_SESSION['error'] = "Vui lòng điền đầy đủ các trường dữ liệu bắt buộc (Bệnh nhân, Chẩn đoán, Triệu chứng, Ngày khám).";
        header("Location: /quanlyphongyte/public/medical_report/create");
        exit;
    }

    $model = new MedicalReport();

    $model->insert(
        $patient_id,
        $staff_id,
        $diagnosis,
        $symptoms,
        $examination_date
    );

    header("Location: /quanlyphongyte/public/medical_report/list");
    exit;
}

    // ================= EDIT =================
    public function edit() {

        if (!isset($_GET['id'])) {
            die("❌ Không tìm thấy ID");
        }

        $id = $_GET['id'];

        $model = new MedicalReport();
        $report = $model->find($id);

        if (!$report) {
            die("❌ Không tồn tại bệnh án");
        }

        require "../app/views/medical_report/edit.php";
    }

    // ================= UPDATE =================
    public function update() {

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: /quanlyphongyte/public/medical_report/list");
        exit;
    }

    // ✅ SỬA CHECK SESSION
    if (!isset($_SESSION['staff_id'])) {
        header("Location: /quanlyphongyte/public/login");
        exit;
    }

    $id = $_POST['id'] ?? null;
    if (!$id) die("❌ Thiếu ID");

    $staff_id = $_SESSION['staff_id'];

    $patient_id = $_POST['patient_id'] ?? null;
    $diagnosis = trim($_POST['diagnosis'] ?? '');
    $symptoms = trim($_POST['symptoms'] ?? '');
    $examination_date = $_POST['examination_date'] ?? null;

    if (empty($patient_id) || empty($diagnosis) || empty($symptoms) || empty($examination_date)) {
        $_SESSION['error'] = "Vui lòng điền đầy đủ các trường dữ liệu bắt buộc (Chẩn đoán, Triệu chứng, Ngày khám).";
        header("Location: /quanlyphongyte/public/medical_report/edit?id=" . $id);
        exit;
    }

    $model = new MedicalReport();

    $old = $model->find($id);
    if (!$old) die("❌ Không tìm thấy dữ liệu cũ");

    $model->insertLog(
        $id,
        $old['diagnosis'],
        $old['symptoms'],
        $staff_id
    );

    $model->update(
        $id,
        $patient_id,
        $staff_id,
        $diagnosis,
        $symptoms,
        $examination_date
    );

    header("Location: /quanlyphongyte/public/medical_report/list");
    exit;
}


    // ================= DELETE (THÊM CHO ĐỦ CRUD) =================
    public function delete() {

        if (!isset($_GET['id'])) {
            die("❌ Thiếu ID");
        }

        $id = $_GET['id'];

        $model = new MedicalReport();
        $model->delete($id);

        header("Location: /quanlyphongyte/public/medical_report/list");
        exit;
    }
    public function detail() {

    require_once "../app/models/MedicalReport.php";
    $model = new MedicalReport();

    $id = $_GET['id'];

    $data = $model->getDetail($id);
    $prescriptions = $model->getPrescriptions($id);

    require "../app/views/medical_report/detail.php";
}
}
?>