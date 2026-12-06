<?php

class ReportModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // ================= IMPORT =================
    public function getTotalImport($from, $to)
    {
        $sql = "
            SELECT COALESCE(SUM(d.quantity * d.unit_price),0) AS total
            FROM medicine_import_detail d
            JOIN medicine_imports i ON i.import_id = d.import_id
            WHERE i.import_date BETWEEN '$from' AND '$to'
        ";
        return $this->fetchOne($sql)['total'] ?? 0;
    }

    public function getImportList($from, $to)
    {
        $sql = "
            SELECT 
                d.medicine_name,
                d.quantity,
                d.unit_price,
                l.lot_code,
                (d.quantity * d.unit_price) AS total_price
            FROM medicine_import_detail d
            JOIN medicine_imports i ON i.import_id = d.import_id
            LEFT JOIN medicine_lots l ON l.lot_id = d.lot_id
            WHERE i.import_date BETWEEN '$from' AND '$to'
        ";
        return $this->fetchAll($sql);
    }

    // ================= EXPORT =================
    public function getTotalExport($from, $to)
    {
        $sql = "
            SELECT COALESCE(SUM(e.quantity * l.unit_price),0) AS total
            FROM export_details e
            JOIN medicine_exports ex ON ex.export_id = e.export_id
            JOIN medicine_lots l ON l.lot_id = e.lot_id
            WHERE ex.export_date BETWEEN '$from' AND '$to'
        ";
        return $this->fetchOne($sql)['total'] ?? 0;
    }

    public function getExportList($from, $to)
    {
        $sql = "
            SELECT 
                m.medicine_name,
                l.lot_code,
                e.quantity,
                l.unit_price,
                (e.quantity * l.unit_price) AS total_price
            FROM export_details e
            JOIN medicine_exports ex ON ex.export_id = e.export_id
            JOIN medicine_lots l ON l.lot_id = e.lot_id
            JOIN medicines m ON m.medicine_id = l.medicine_id
            WHERE ex.export_date BETWEEN '$from' AND '$to'
        ";
        return $this->fetchAll($sql);
    }

    // ================= EXPIRED (FIXED) =================
    public function getTotalExpired($from, $to)
    {
        $sql = "
            SELECT COALESCE(SUM(quantity * unit_price),0) AS total
            FROM medicine_lots
            WHERE expiry_date < '$to'
        ";
        return $this->fetchOne($sql)['total'] ?? 0;
    }

    public function getExpiredList($from, $to)
{
    $sql = "
        SELECT 
            m.medicine_name,
            l.lot_code,
            l.quantity,
            l.unit_price,
            (l.quantity * l.unit_price) AS total_price
        FROM medicine_lots l
        JOIN medicines m ON m.medicine_id = l.medicine_id
        JOIN medicine_import_detail d ON d.lot_id = l.lot_id
        JOIN medicine_imports i ON i.import_id = d.import_id
        WHERE l.expiry_date < '$to'
        AND i.import_date BETWEEN '$from' AND '$to'
    ";

    return $this->fetchAll($sql);
}
    // ================= STOCK (FIXED LOGIC) =================
    public function getTotalStock($from, $to)
    {
        $sql = "
            SELECT COALESCE(SUM(quantity * unit_price),0) AS total
            FROM medicine_lots
        ";
        return $this->fetchOne($sql)['total'] ?? 0;
    }

public function getStockList($from, $to)
{
    $sql = "
        SELECT 
            m.medicine_name,
            l.lot_code,

            COALESCE(i.total_import,0) 
            - COALESCE(e.total_export,0) 
            AS quantity,

            l.unit_price,

            (COALESCE(i.total_import,0) 
            - COALESCE(e.total_export,0)) * l.unit_price AS total_price

        FROM medicine_lots l
        JOIN medicines m ON m.medicine_id = l.medicine_id

        LEFT JOIN (
            SELECT d.lot_id, SUM(d.quantity) AS total_import
            FROM medicine_import_detail d
            JOIN medicine_imports i ON i.import_id = d.import_id
            WHERE i.import_date BETWEEN '$from' AND '$to'
            GROUP BY d.lot_id
        ) i ON i.lot_id = l.lot_id

        LEFT JOIN (
            SELECT e.lot_id, SUM(e.quantity) AS total_export
            FROM export_details e
            JOIN medicine_exports ex ON ex.export_id = e.export_id
            WHERE ex.export_date BETWEEN '$from' AND '$to'
            GROUP BY e.lot_id
        ) e ON e.lot_id = l.lot_id

        HAVING quantity > 0
    ";

    return $this->fetchAll($sql);
}
 // ================= HELPERS =================
    private function fetchOne($sql)
    {
        $res = mysqli_query($this->conn, $sql);
        if (!$res) die(mysqli_error($this->conn));
        return mysqli_fetch_assoc($res) ?: [];
    }

    private function fetchAll($sql)
    {
        $res = mysqli_query($this->conn, $sql);
        if (!$res) die(mysqli_error($this->conn));
        return mysqli_fetch_all($res, MYSQLI_ASSOC);
    }

 public function getMedicalRecordList($from, $to)
{
    $sql = "
        SELECT
            r.record_id,
            r.diagnosis,
            r.symptoms,
            r.examination_date,

            p.identifier,
            p.patient_name,
            p.patient_type,
            p.faculty

        FROM medical_records r

        INNER JOIN patients p
            ON p.patient_id = r.patient_id

        WHERE r.examination_date
            BETWEEN '$from' AND '$to'

        ORDER BY r.examination_date DESC
    ";

    return $this->fetchAll($sql);
}

public function getMedicalRecordByType($from, $to)
{
    $sql = "
        SELECT
            p.patient_type,
            COUNT(*) AS total
        FROM medical_records r
        JOIN patients p
            ON p.patient_id = r.patient_id
        WHERE r.examination_date
            BETWEEN '$from' AND '$to'
        GROUP BY p.patient_type
        ORDER BY total DESC
    ";

    return $this->fetchAll($sql);
}

public function getMedicalRecordByFaculty($from, $to)
{
    $sql = "
        SELECT
            p.faculty,
            COUNT(*) AS total
        FROM medical_records r
        JOIN patients p
            ON p.patient_id = r.patient_id
        WHERE r.examination_date
            BETWEEN '$from' AND '$to'
        GROUP BY p.faculty
        ORDER BY total DESC
    ";

    return $this->fetchAll($sql);
}
public function getTopDiseases($from, $to)
{
    $sql = "
        SELECT
            diagnosis,
            COUNT(*) AS total
        FROM medical_records
        WHERE examination_date
            BETWEEN '$from' AND '$to'
        GROUP BY diagnosis
        ORDER BY total DESC
        LIMIT 10
    ";

    return $this->fetchAll($sql);
}
}