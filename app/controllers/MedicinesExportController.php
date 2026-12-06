<?php
require_once "../config/database.php";
require_once "../app/models/MedicinesExport.php";

class MedicinesExportController {

    public function create() {
        $record_id = $_GET['record_id'] ?? null;
        if (!$record_id) die("Thiếu record_id");

        global $conn;

        $stmt = $conn->prepare("
            SELECT * 
            FROM medicine_exports 
            WHERE record_id = ?
            LIMIT 1
        ");
        $stmt->bind_param("i", $record_id);
        $stmt->execute();
        $export = $stmt->get_result()->fetch_assoc();

        $mode = $export ? "view" : "edit";
        $details = [];

        if ($export) {
            $export_id = $export['export_id'];

            $res = $conn->query("
                SELECT d.*, m.medicine_name
                FROM export_details d
                JOIN medicines m ON m.medicine_id = d.medicine_id
                WHERE export_id = $export_id
            ");

            while ($row = $res->fetch_assoc()) {
                $details[] = $row;
            }
        }

        require "../app/views/medicines_export/create.php";
    }

    // API lấy lô thuốc
    public function getLots() {
    global $conn;

    // Tắt hiển thị lỗi để tránh làm bẩn chuỗi JSON trả về
    error_reporting(0);
    ini_set('display_errors', 0);

    header('Content-Type: application/json; charset=utf-8');
    
    // Xóa sạch mọi ký tự lạ hoặc khoảng trắng vô tình sinh ra trước đó
    if (ob_get_length()) ob_clean(); 

    $medicine_id = $_GET['medicine_id'] ?? 0;

    $stmt = $conn->prepare("
        SELECT lot_id, expiry_date, quantity
        FROM medicine_lots
        WHERE medicine_id = ?
        AND quantity > 0
        AND (expiry_date IS NULL OR expiry_date >= CURDATE())
        ORDER BY expiry_date ASC
    ");

    $stmt->bind_param("i", $medicine_id);
    $stmt->execute();

    $res = $stmt->get_result();

    $data = [];
    while ($row = $res->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

    public function store() {
        global $conn;

        session_start();

        $record_id = $_POST['record_id'] ?? null;
        if (!$record_id) die("Thiếu record_id");

        $model = new MedicinesExport();

        try {
            $conn->begin_transaction();

            // check tồn tại đơn
            $stmt = $conn->prepare("
                SELECT export_id 
                FROM medicine_exports 
                WHERE record_id = ?
                LIMIT 1
            ");
            $stmt->bind_param("i", $record_id);
            $stmt->execute();
            $exists = $stmt->get_result()->fetch_assoc();

            if ($exists) {
                throw new Exception("Bệnh án đã có đơn thuốc");
            }

            if (empty($_POST['medicine_id'])) {
                throw new Exception("Đơn thuốc phải có ít nhất một loại thuốc!");
            }

            // Kiểm tra tính hợp lệ của tất cả các dòng trước khi bắt đầu lưu
            $has_valid_item = false;
            foreach ($_POST['medicine_id'] as $i => $medicine_id) {
                $qty = $_POST['quantity'][$i] ?? 0;
                $dosage = trim($_POST['dosage'][$i] ?? '');
                $lot_id = $_POST['lot_id'][$i] ?? null;
                $med_name = $_POST['medicine_name'][$i] ?? '';

                if (!empty($med_name) || !empty($medicine_id) || $qty > 0 || !empty($lot_id) || !empty($dosage)) {
                    if (empty($medicine_id)) {
                        throw new Exception("Thuốc \"" . htmlspecialchars($med_name) . "\" không hợp lệ hoặc không có trong danh mục.");
                    }
                    if ($qty <= 0) {
                        throw new Exception("Số lượng của thuốc \"" . htmlspecialchars($med_name) . "\" phải lớn hơn 0.");
                    }
                    if (empty($lot_id)) {
                        throw new Exception("Vui lòng chọn lô thuốc còn hạn cho \"" . htmlspecialchars($med_name) . "\".");
                    }
                    if (empty($dosage)) {
                        throw new Exception("Vui lòng nhập liều dùng cho thuốc \"" . htmlspecialchars($med_name) . "\".");
                    }
                    $has_valid_item = true;
                }
            }

            if (!$has_valid_item) {
                throw new Exception("Đơn thuốc phải có ít nhất một loại thuốc hợp lệ!");
            }

            $export_id = $model->createExport($record_id);

            foreach ($_POST['medicine_id'] as $i => $medicine_id) {
                $qty = $_POST['quantity'][$i] ?? 0;
                $unit = $_POST['unit_type'][$i] ?? 'vien';
                $dosage = trim($_POST['dosage'][$i] ?? '');
                $lot_id = $_POST['lot_id'][$i] ?? null;
                $med_name = $_POST['medicine_name'][$i] ?? '';

                if (empty($med_name) && empty($medicine_id) && $qty <= 0 && empty($lot_id) && empty($dosage)) {
                    continue;
                }

                // nếu user chọn lô → dùng lô đó
                if ($lot_id) {
                    $stmt = $conn->prepare("
                        SELECT quantity FROM medicine_lots WHERE lot_id = ?
                    ");
                    $stmt->bind_param("i", $lot_id);
                    $stmt->execute();
                    $lot = $stmt->get_result()->fetch_assoc();

                    if (!$lot || $lot['quantity'] < $qty) {
                        throw new Exception("Thuốc \"" . htmlspecialchars($med_name) . "\" có số lượng yêu cầu là " . $qty . " nhưng Lô " . $lot_id . " chỉ còn tồn kho " . ($lot['quantity'] ?? 0) . ".");
                    }

                    $model->updateLotStock($lot_id, $qty);

                    $model->insertDetailWithLot(
                        $export_id,
                        $medicine_id,
                        $lot_id,
                        $qty,
                        $dosage,
                        $unit
                    );
                } else {
                    // fallback FEFO
                    $lots = $model->getLots($medicine_id);

                    $remaining = $qty;

                    foreach ($lots as $l) {
                        if ($remaining <= 0) break;

                        $take = min($l['quantity'], $remaining);

                        $model->updateLotStock($l['lot_id'], $take);

                        $model->insertDetailWithLot(
                            $export_id,
                            $medicine_id,
                            $l['lot_id'],
                            $take,
                            $dosage,
                            $unit
                        );

                        $remaining -= $take;
                    }

                    if ($remaining > 0) {
                        throw new Exception("Thuốc \"" . htmlspecialchars($med_name) . "\" không đủ tồn kho trong các lô hợp lệ (thiếu " . $remaining . ").");
                    }
                }
            }

            $conn->commit();

            $_SESSION['success'] = "Kê đơn thuốc thành công!";
            header("Location: /quanlyphongyte/public/medical_report/list?record_id=$record_id");
            exit;

        } catch (Exception $e) {
            $conn->rollback();
            $_SESSION['error'] = $e->getMessage();
            header("Location: /quanlyphongyte/public/medicines_export/create?record_id=" . $record_id);
            exit;
        }
    }
}