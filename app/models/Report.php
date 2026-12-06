<?php

class Report
{
    private $conn;

    public function __construct()
    {
        require "../config/database.php";
        $this->conn = $conn;
    }

    // ===== THUỐC HẾT HẠN =====
    public function getExpiredMedicines()
    {
        $sql = "
            SELECT m.medicine_name, ml.lot_code, ml.expiry_date, ml.quantity
            FROM medicine_lots ml
            JOIN medicines m ON ml.medicine_id = m.medicine_id
            WHERE ml.expiry_date < CURDATE()
        ";
        return $this->conn->query($sql);
    }

    // ===== THUỐC SẮP HẾT HẠN =====
    public function getExpiringMedicines()
    {
        $sql = "
            SELECT m.medicine_name, ml.lot_code, ml.expiry_date, ml.quantity
            FROM medicine_lots ml
            JOIN medicines m ON ml.medicine_id = m.medicine_id
            WHERE ml.expiry_date BETWEEN CURDATE()
            AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
        ";
        return $this->conn->query($sql);
    }

    // ===== TỒN KHO THẤP =====
    public function getLowStockMedicines()
    {
        $sql = "
            SELECT m.medicine_name, SUM(ml.quantity) AS total_quantity
            FROM medicines m
            JOIN medicine_lots ml ON m.medicine_id = ml.medicine_id
            GROUP BY m.medicine_id
            HAVING total_quantity < 50
        ";
        return $this->conn->query($sql);
    }
   public function getTopUsedMedicines()
{
    $sql = "
        SELECT 
            m.medicine_name,
            SUM(ed.quantity) AS used_quantity
        FROM export_details ed
        JOIN medicines m ON m.medicine_id = ed.medicine_id
        JOIN medicine_exports e ON e.export_id = ed.export_id
        WHERE e.export_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        GROUP BY m.medicine_id, m.medicine_name
        ORDER BY used_quantity DESC
        LIMIT 10
    ";

    return $this->conn->query($sql);
}

    // ===== LẤY DANH SÁCH NGÂN SÁCH =====
   public function getReorderMedicineList()
{
    $sql = "
        SELECT 
            m.medicine_id,
            m.medicine_name,
            m.unit,
            m.min_quantity,

            -- tồn hợp lệ
            COALESCE(SUM(
                CASE 
                    WHEN ml.expiry_date >= CURDATE() 
                    THEN ml.quantity 
                    ELSE 0 
                END
            ),0) AS valid_stock,

            -- tồn hết hạn
            COALESCE(SUM(
                CASE 
                    WHEN ml.expiry_date < CURDATE() 
                    THEN ml.quantity 
                    ELSE 0 
                END
            ),0) AS expired_stock,

            -- số lượng thiếu
            GREATEST(
                m.min_quantity - COALESCE(SUM(
                    CASE 
                        WHEN ml.expiry_date >= CURDATE() 
                        THEN ml.quantity 
                        ELSE 0 
                    END
                ),0),
                0
            ) AS shortage,

            -- NHẬP = THIẾU * 1.2 (làm tròn lên)
            CEIL(
                GREATEST(
                    m.min_quantity - COALESCE(SUM(
                        CASE 
                            WHEN ml.expiry_date >= CURDATE() 
                            THEN ml.quantity 
                            ELSE 0 
                        END
                    ),0),
                    0
                ) * 1.2
            ) AS need_quantity,

            -- giá trung bình
            COALESCE(ROUND(AVG(ml.unit_price),2),0) AS avg_price,

            -- thành tiền
            CEIL(
                GREATEST(
                    m.min_quantity - COALESCE(SUM(
                        CASE 
                            WHEN ml.expiry_date >= CURDATE() 
                            THEN ml.quantity 
                            ELSE 0 
                        END
                    ),0),
                    0
                ) * 1.2
            ) * COALESCE(ROUND(AVG(ml.unit_price),2),0) AS total_cost

        FROM medicines m
        LEFT JOIN medicine_lots ml 
            ON m.medicine_id = ml.medicine_id

        GROUP BY m.medicine_id, m.medicine_name, m.unit, m.min_quantity

        HAVING valid_stock < m.min_quantity
    ";

    return $this->conn->query($sql);
}
}