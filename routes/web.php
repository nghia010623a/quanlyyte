<?php

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// bỏ project name nếu có
$uri = str_replace('/quanlyphongyte/public', '', $uri);
$uri = str_replace('/quanlyphongyte', '', $uri);

// chuẩn hoá slash
$uri = rtrim($uri, '/');

if ($uri === '') {
    $uri = '/';
}


switch ($uri) {

    case '/':
    case '/login':
        require_once "../app/controllers/AuthController.php";
        $controller = new AuthController();
        $controller->login();
        break;

    case '/dashboard':
        echo "Trang chủ (sau login)";
        break;

    case '/home':
    case '/home.php':
        require_once "../app/views/staff/home.php";
    break;
    case '/staff/patientAjax':
    require "../app/controllers/StaffController.php";
    $controller = new StaffController();
    $controller->patientAjax();
    break;
    // ⭐ THÊM CÁI NÀY
    case '/admin/dashboard':
        require_once "../app/controllers/AdminController.php";
        $controller = new AdminController();
        $controller->dashboard();
        break;

    case '/staff/home':
        require_once "../app/controllers/StaffController.php";
        $controller = new StaffController();
        $controller->index();
        break;
case '/admin/import':
    require_once "../app/controllers/PatientController.php";
    $controller = new PatientController();
    $controller->import();
    break;

      case '/medical_report/create':
    require_once "../app/controllers/MedicalReportController.php";
    $controller = new MedicalReportController();
    $controller->create();
    break;

case '/medical_report/store':
    require_once "../app/controllers/MedicalReportController.php";
    $controller = new MedicalReportController();
    $controller->store();
    break;

case '/medical_report/list':
    require_once "../app/controllers/MedicalReportController.php";
    $controller = new MedicalReportController();
    $controller->list();
    break;

case '/logout':
    require_once "../app/controllers/AuthController.php";
    $controller = new AuthController();
    $controller->logout();
    break;

// ===== APPOINTMENTS =====

case '/appointments':
    require_once "../app/controllers/AppointmentController.php";
    $controller = new AppointmentController();
    $controller->index();
    break;

case '/appointments/create':
    require_once "../app/controllers/AppointmentController.php";
    $controller = new AppointmentController();
    $controller->create();
    break;

case '/appointments/store':
    require_once "../app/controllers/AppointmentController.php";
    $controller = new AppointmentController();
    $controller->store();
    break;

case '/appointments/complete':
    require_once "../app/controllers/AppointmentController.php";
    $controller = new AppointmentController();
    $controller->complete();
    break;

case '/appointments/cancel':
    require_once "../app/controllers/AppointmentController.php";
    $controller = new AppointmentController();
    $controller->cancel();
    break;
case '/appointments/updateStatus':
    require_once "../app/controllers/AppointmentController.php";
    $controller = new AppointmentController();
    $controller->updateStatus();
    break;
case '/medical_report/edit':
    require_once "../app/controllers/MedicalReportController.php";
    $controller = new MedicalReportController();
    $controller->edit();
    break;

case '/medical_report/update':
    require_once "../app/controllers/MedicalReportController.php";
    $controller = new MedicalReportController();
    $controller->update();
    break;
case '/medicines_export/create':
    require_once "../app/controllers/MedicinesExportController.php";
    $controller = new MedicinesExportController();
    $controller->create();
    break;

case '/medical_report/detail':
    require_once "../app/controllers/MedicalReportController.php";
    $controller = new MedicalReportController();
    $controller->detail();
    break;
case '/medicines_export/store':
    require_once "../app/controllers/MedicinesExportController.php";
    $controller = new MedicinesExportController();
    $controller->store();
    break;
case '/medicines_export/getLots':
case '/medicines_export/getlots': // dự phòng trường hợp viết thường
    require_once "../app/controllers/MedicinesExportController.php";
    $controller = new MedicinesExportController();
    $controller->getLots();
    break; 
    
case '/admin/medicine':
    require_once "../app/controllers/MedicineImportController.php";
    $controller = new MedicineImportController();
    $controller->index();
    break;

    case '/medicine/import-form':
    require_once "../app/controllers/MedicineImportController.php";
    $controller = new MedicineImportController();
    $controller->importForm();
    break;

case '/medicine/import':
    require_once "../app/controllers/MedicineImportController.php";
    $controller = new MedicineImportController();
    $controller->import();
    break;

case '/medicine/import-history':
    require_once "../app/controllers/MedicineImportController.php";
    $controller = new MedicineImportController();
    $controller->history();
    break;

case '/medicine/import-detail':
    require_once "../app/controllers/MedicineImportController.php";
    $controller = new MedicineImportController();
    $controller->detail();
    break;
    
case '/staff/patientAjax':
    require "../app/controllers/StaffController.php";
    $controller = new StaffController();
    $controller->patientAjax();
    break;

    case '/home':
    case '/home.php':
        require_once "../app/views/staff/home.php";
    break;


     case '/medicine/lot-detail':
    require_once "../app/controllers/MedicineImportController.php";
    $controller = new MedicineImportController();
    $controller->lotDetail($_GET['code']);
    break;

    case '/admin/patients':
    require_once "../app/controllers/PatientController.php";
    $controller = new PatientController();
    $controller->index();
    break;

case '/admin/patients/dashboard':
    require_once "../app/controllers/PatientController.php";
    $controller = new PatientController();
    $controller->dashboard();
    break;

case '/patients/create':
    require_once "../app/controllers/PatientController.php";
    $controller = new PatientController();
    $controller->create();
    break;

case '/patients/store':
    require_once "../app/controllers/PatientController.php";
    $controller = new PatientController();
    $controller->store();
    break;

case '/admin/patients/detail':
    require_once "../app/controllers/PatientController.php";
    $controller = new PatientController();
    $controller->detail($_GET['id']);
    break;

case '/reports':
    require "../app/controllers/ReportController.php";
    $controller = new ReportController();
    $controller->index();
    break;

case '/reports/preview_cost':
    require_once "../app/controllers/ReportController.php";
    (new ReportController())->previewCost();
    break;
case '/reports/medical-record-report':
    require_once "../app/controllers/ReportController.php";
    (new ReportController())->previewMedicalRecord();
    break;
case '/reports/preview-medicine':
    require "../app/controllers/ReportController.php";
    $controller = new ReportController();
    $controller->previewMedicine();
    break;
case '/reports/preview-budget':
    require "../app/controllers/ReportController.php";
    $controller = new ReportController();
    $controller->previewBudget();
    break;

case '/admin/medical_records':
    require_once "../app/controllers/AdminMedicalRecordController.php";
    $controller =new AdminMedicalRecordController();
    $controller->index();
    break;

case '/admin/medical_records/history':
    require_once "../app/controllers/AdminMedicalRecordController.php";
    $controller =new AdminMedicalRecordController();
    $controller->history();
    break;
case '/admin/medical_records/filter':
    require_once "../app/controllers/AdminMedicalRecordController.php";
    $controller = new AdminMedicalRecordController();
    $controller->filter();
    break;
case '/admin/medical_records/chart':
    require_once "../app/controllers/AdminMedicalRecordController.php";
    $controller = new AdminMedicalRecordController();
    $controller->chart();
    break;
case '/admin/patients/import-history':
    require_once "../app/controllers/PatientController.php";
    $controller = new PatientController();
    $controller->importHistory();
    break;

case '/admin/staff':
    require_once "../app/controllers/AdminStaffController.php";
    $controller = new AdminStaffController();
    $controller->index();
    break;

case '/admin/staff/create':
    require_once "../app/controllers/AdminStaffController.php";
    $controller = new AdminStaffController();
    $controller->create();
    break;

case '/admin/staff/store':
    require_once "../app/controllers/AdminStaffController.php";
    $controller = new AdminStaffController();
    $controller->store();
    break;

case '/admin/staff/edit':
    require_once "../app/controllers/AdminStaffController.php";
    $controller = new AdminStaffController();
    $controller->edit();
    break;

case '/admin/staff/update':
    require_once "../app/controllers/AdminStaffController.php";
    $controller = new AdminStaffController();
    $controller->update();
    break;

case '/admin/staff/delete':
    require_once "../app/controllers/AdminStaffController.php";
    $controller = new AdminStaffController();
    $controller->delete();
    break;

case '/admin/staff/change-password':
    require_once "../app/controllers/AdminStaffController.php";
    $controller = new AdminStaffController();
    $controller->changePassword();
    break;

case '/admin/staff/impersonate':
    require_once "../app/controllers/AdminStaffController.php";
    $controller = new AdminStaffController();
    $controller->impersonate();
    break;

case '/admin/staff/stop-impersonate':
    require_once "../app/controllers/AdminStaffController.php";
    $controller = new AdminStaffController();
    $controller->stopImpersonate();
    break;

default:
    echo "404 - Không tìm thấy trang";
    break;

}