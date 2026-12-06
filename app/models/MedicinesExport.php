<?php
require_once "../config/database.php";

class MedicinesExport {

    // tạo phiếu xuất
    public function createExport($record_id) {
        global $conn;

        $stmt = $conn->prepare("
            INSERT INTO medicine_exports (record_id, export_date)
            VALUES (?, NOW())
        ");
        $stmt->bind_param("i", $record_id);
        $stmt->execute();

        return $conn->insert_id;
    }

    // lấy lô thuốc theo FEFO (hạn gần nhất xuất trước)
    public function getLots($medicine_id) {
        global $conn;

        $stmt = $conn->prepare("
            SELECT *
            FROM medicine_lots
            WHERE medicine_id = ?
              AND quantity > 0
            ORDER BY expiry_date ASC
        ");
        $stmt->bind_param("i", $medicine_id);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // trừ kho theo lô
    public function updateLotStock($lot_id, $qty) {
        global $conn;

        $stmt = $conn->prepare("
            UPDATE medicine_lots
            SET quantity = quantity - ?
            WHERE lot_id = ?
        ");
        $stmt->bind_param("ii", $qty, $lot_id);
        return $stmt->execute();
    }

    // lưu chi tiết xuất (CÓ LOT_ID)
    public function insertDetailWithLot($export_id, $medicine_id, $lot_id, $qty, $dosage, $unit) {
        global $conn;

        $stmt = $conn->prepare("
            INSERT INTO export_details
            (export_id, medicine_id, lot_id, quantity, dosage, unit)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("iiiiss", $export_id, $medicine_id, $lot_id, $qty, $dosage, $unit);

        return $stmt->execute();
    }
}
?>