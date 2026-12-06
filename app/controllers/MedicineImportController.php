<?php

class MedicineImportController
{
    private $conn;

    public function __construct()
    {
        if (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) {
            $this->conn = $GLOBALS['conn'];
        } else {
            require_once __DIR__ . '/../../config/database.php';
            $this->conn = $GLOBALS['conn'];
        }

        mysqli_set_charset($this->conn, "utf8mb4");
    }

    // =========================================
    // DANH SÁCH + STATS
    // =========================================
    public function index()
    {
        $keyword = $_GET['keyword'] ?? '';
        $keyword = mysqli_real_escape_string($this->conn, $keyword);

        $sql = "
            SELECT
                l.lot_code,
                m.medicine_name,
                m.unit,
                l.manufacture_date,
                l.expiry_date,
                l.quantity AS total_quantity,
                l.unit_price,
                (l.quantity * l.unit_price) AS total_money
            FROM medicine_lots l
            JOIN medicines m ON m.medicine_id = l.medicine_id
        ";

        if (!empty($keyword)) {
            $sql .= " WHERE m.medicine_name LIKE '%$keyword%' ";
        }

        $sql .= " ORDER BY m.medicine_name ASC, l.expiry_date ASC";

        $result = mysqli_query($this->conn, $sql);

        if (!$result) {
            die(mysqli_error($this->conn));
        }

        $medicines = mysqli_fetch_all($result, MYSQLI_ASSOC);

        // ================= STATS =================
        $today = strtotime(date("Y-m-d"));

        $stats = [
            "total_lots" => 0,
            "total_stock" => 0,
            "expired" => 0,
            "warning" => 0,
            "total_medicines" => []
        ];

        foreach ($medicines as $k => $m) {

            $stats["total_lots"]++;
            $stats["total_stock"] += (int)$m["total_quantity"];
            $stats["total_medicines"][$m["medicine_name"]] = true;

            $medicines[$k]["status"] = "ok";

            if (!empty($m["expiry_date"])) {
                $exp = strtotime($m["expiry_date"]);

                if ($exp < $today) {
                    $medicines[$k]["status"] = "expired";
                    $stats["expired"]++;
                } elseif ($exp < strtotime("+30 days")) {
                    $medicines[$k]["status"] = "warning";
                    $stats["warning"]++;
                }
            }
        }

        $stats["total_medicines"] = count($stats["total_medicines"]);

        require __DIR__ . "/../views/admin/medicine.php";
    }

    // =========================================
    // IMPORT CSV (CÓ CỘNG DỒN)
    // =========================================
    public function import()
    {
        if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
            die("Không có file upload");
        }

        $file = $_FILES['file']['tmp_name'];
        $handle = fopen($file, "r");

        if (!$handle) {
            die("Không đọc được file");
        }

        // Kích hoạt ném Exception khi câu truy vấn SQL lỗi để try-catch hoạt động chuẩn
        $old_report_mode = mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        mysqli_begin_transaction($this->conn);

        try {

            // CHECK FILE TRÙNG
            $file_hash = md5_file($file);

            $checkHash = mysqli_query($this->conn, "
                SELECT import_id
                FROM medicine_imports
                WHERE file_hash = '$file_hash'
                LIMIT 1
            ");

            if (mysqli_num_rows($checkHash) > 0) {
                throw new Exception("File này đã được import trước đó!");
            }

            // CREATE IMPORT
            mysqli_query($this->conn, "
                INSERT INTO medicine_imports(import_date, file_hash)
                VALUES (NOW(), '$file_hash')
            ");

            $import_id = mysqli_insert_id($this->conn);

            // READ FILE
            while (($row = fgetcsv($handle, 1000, ",")) !== false) {

                if (!isset($row[0]) || strtolower(trim($row[0])) == 'medicine_name') {
                    continue;
                }

                $medicine_name = trim($row[0] ?? '');
                $unit = trim($row[1] ?? '');
                $quantity = (int)($row[2] ?? 0);
                $mfg_raw = trim($row[3] ?? '');
                $exp_raw = trim($row[4] ?? '');
                $unit_price = (float)($row[5] ?? 0);

                if ($medicine_name == '' || $unit == '' || $quantity <= 0) {
                    continue;
                }

                $mfg = !empty($mfg_raw) ? date('Y-m-d', strtotime($mfg_raw)) : null;
                $exp = !empty($exp_raw) ? date('Y-m-d', strtotime($exp_raw)) : null;

                $medicine_name_safe = mysqli_real_escape_string($this->conn, $medicine_name);
                $unit_safe = mysqli_real_escape_string($this->conn, $unit);

                // FIND MEDICINE
                $checkMed = mysqli_query($this->conn, "
                    SELECT medicine_id
                    FROM medicines
                    WHERE medicine_name = '$medicine_name_safe'
                    AND unit = '$unit_safe'
                    LIMIT 1
                ");

                if (mysqli_num_rows($checkMed) > 0) {
                    $medicine_id = mysqli_fetch_assoc($checkMed)['medicine_id'];
                } else {
                    mysqli_query($this->conn, "
                        INSERT INTO medicines (medicine_name, unit, conversion_factor)
                        VALUES ('$medicine_name_safe', '$unit_safe', 1)
                    ");
                    $medicine_id = mysqli_insert_id($this->conn);
                }

                // =========================================
                // 🔥 CỘNG DỒN LÔ (QUAN TRỌNG NHẤT)
                // =========================================
                $checkLot = mysqli_query($this->conn, "
                    SELECT lot_id, quantity
                    FROM medicine_lots
                    WHERE medicine_id = $medicine_id
                    AND unit_price = $unit_price
                    AND manufacture_date " . ($mfg ? "= '$mfg'" : "IS NULL") . "
                    AND expiry_date " . ($exp ? "= '$exp'" : "IS NULL") . "
                    LIMIT 1
                ");

                if (mysqli_num_rows($checkLot) > 0) {

                    $lot = mysqli_fetch_assoc($checkLot);
                    $newQty = $lot['quantity'] + $quantity;

                    mysqli_query($this->conn, "
                        UPDATE medicine_lots
                        SET quantity = $newQty
                        WHERE lot_id = {$lot['lot_id']}
                    ");

                    $lot_id = $lot['lot_id'];

                } else {

                    $lot_code = 'LOT-' . time() . rand(100,999);

                    mysqli_query($this->conn, "
                        INSERT INTO medicine_lots
                        (lot_code, medicine_id, manufacture_date, expiry_date, unit_price, quantity)
                        VALUES
                        (
                            '$lot_code',
                            $medicine_id,
                            " . ($mfg ? "'$mfg'" : "NULL") . ",
                            " . ($exp ? "'$exp'" : "NULL") . ",
                            $unit_price,
                            $quantity
                        )
                    ");

                    $lot_id = mysqli_insert_id($this->conn);
                }

                // IMPORT DETAIL
                mysqli_query($this->conn, "
                    INSERT INTO medicine_import_detail
                    (
                        import_id,
                        medicine_id,
                        lot_id,
                        medicine_name,
                        unit,
                        quantity,
                        unit_price,
                        manufacture_date,
                        expiry_date
                    )
                    VALUES
                    (
                        $import_id,
                        $medicine_id,
                        $lot_id,
                        '$medicine_name_safe',
                        '$unit_safe',
                        $quantity,
                        $unit_price,
                        " . ($mfg ? "'$mfg'" : "NULL") . ",
                        " . ($exp ? "'$exp'" : "NULL") . "
                    )
                ");
            }

            fclose($handle);
            mysqli_commit($this->conn);
            mysqli_report($old_report_mode);

            session_start();
            $_SESSION['flash_success'] = "Import thành công!";
            header("Location: /quanlyphongyte/public/admin/medicine");
            exit;

        } catch (Exception $e) {

            mysqli_rollback($this->conn);
            mysqli_report($old_report_mode);

            session_start();
            $_SESSION['flash_error'] = $e->getMessage();
            header("Location: /quanlyphongyte/public/admin/medicine");
            exit;
        }
    }

    // =========================================
    // LOT DETAIL
    // =========================================
    public function lotDetail()
    {
        $lot_code = $_GET['code'] ?? '';
        $lot_code = mysqli_real_escape_string($this->conn, $lot_code);

        $sql = "
            SELECT l.*, m.medicine_name, m.unit
            FROM medicine_lots l
            JOIN medicines m ON m.medicine_id = l.medicine_id
            WHERE l.lot_code = '$lot_code'
            LIMIT 1
        ";

        $res = mysqli_query($this->conn, $sql);

        if (!$res) {
            die(mysqli_error($this->conn));
        }

        $lot = mysqli_fetch_assoc($res);

        if (!$lot) {
            die("Không tìm thấy lô");
        }

        $historyRes = mysqli_query($this->conn, "
            SELECT i.import_date, d.quantity, d.unit_price
            FROM medicine_import_detail d
            JOIN medicine_imports i ON i.import_id = d.import_id
            WHERE d.lot_id = {$lot['lot_id']}
            ORDER BY i.import_date DESC
        ");

        $history = mysqli_fetch_all($historyRes, MYSQLI_ASSOC) ?? [];

        require __DIR__ . "/../views/admin/lot_detail.php";
    }
}