
<?php

require_once "../config/database.php";

class AdminMedicalRecord
{
    private $conn;

    public function __construct()
    {
        global $conn;
        $this->conn = $conn;
    }

    /* ==========================
       THỐNG KÊ TỔNG QUAN
    ========================== */

    public function getTotalRecords()
    {
        $sql = "SELECT COUNT(*) total FROM medical_records";

        return $this->conn
            ->query($sql)
            ->fetch_assoc()['total'];
    }

    public function getYearRecords()
    {
        $sql = "
        SELECT COUNT(*) total
        FROM medical_records
        WHERE YEAR(examination_date)=YEAR(CURDATE())
        ";

        return $this->conn
            ->query($sql)
            ->fetch_assoc()['total'];
    }

    public function getMonthRecords()
    {
        $sql = "
        SELECT COUNT(*) total
        FROM medical_records
        WHERE YEAR(examination_date)=YEAR(CURDATE())
        AND MONTH(examination_date)=MONTH(CURDATE())
        ";

        return $this->conn
            ->query($sql)
            ->fetch_assoc()['total'];
    }

    public function getTodayRecords()
    {
        $sql = "
        SELECT COUNT(*) total
        FROM medical_records
        WHERE examination_date = CURDATE()
        ";

        return $this->conn
            ->query($sql)
            ->fetch_assoc()['total'];
    }

    /* ==========================
       THỐNG KÊ SINH VIÊN / GV / CB
    ========================== */

    public function getPatientTypeStats()
    {
        $sql = "
        SELECT
            p.patient_type,
            COUNT(*) total
        FROM medical_records mr
        JOIN patients p
            ON mr.patient_id = p.patient_id
        GROUP BY p.patient_type
        ";

        return $this->conn->query($sql);
    }

    /* ==========================
       TOP BỆNH THƯỜNG GẶP
    ========================== */

    public function getTopDiseases()
    {
        $sql = "
        SELECT
            diagnosis,
            COUNT(*) total
        FROM medical_records
        WHERE diagnosis IS NOT NULL
        AND diagnosis <> ''
        GROUP BY diagnosis
        ORDER BY total DESC
        LIMIT 5
        ";

        return $this->conn->query($sql);
    }

    /* ==========================
       BIỂU ĐỒ
    ========================== */

    public function getChartData($mode='month',$year=null)
{
    if(!$year){
        $year=(int)($year ?: date('Y'));
    }

    switch($mode){

        case 'month':

            $sql="SELECT MONTH(examination_date) month_num,COUNT(*) total
                  FROM medical_records
                  WHERE YEAR(examination_date)=$year
                  GROUP BY MONTH(examination_date)";

            $result=$this->conn->query($sql);

            $data=[];

            while($row=$result->fetch_assoc()){
                $data[$row['month_num']]=$row['total'];
            }

            $labels=[];
            $values=[];

            for($i=1;$i<=12;$i++){
                $labels[]='T'.$i;
                $values[]=$data[$i]??0;
            }

            return[
                'labels'=>$labels,
                'values'=>$values
            ];

        case 'week':

            $sql="SELECT WEEK(examination_date,1) week_num,COUNT(*) total
                  FROM medical_records
                  WHERE YEAR(examination_date)=$year
                  GROUP BY WEEK(examination_date,1)
                  ORDER BY WEEK(examination_date,1)";

            $result=$this->conn->query($sql);

            $labels=[];
            $values=[];

            while($row=$result->fetch_assoc()){
                $labels[]='Tuần '.$row['week_num'];
                $values[]=$row['total'];
            }

            return[
                'labels'=>$labels,
                'values'=>$values
            ];

        case 'day':

            $sql="SELECT DATE(examination_date) record_date,COUNT(*) total
                  FROM medical_records
                  WHERE YEAR(examination_date)=$year
                  GROUP BY DATE(examination_date)
                  ORDER BY DATE(examination_date)";

            $result=$this->conn->query($sql);

            $labels=[];
            $values=[];

            while($row=$result->fetch_assoc()){
                $labels[]=$row['record_date'];
                $values[]=$row['total'];
            }

            return[
                'labels'=>$labels,
                'values'=>$values
            ];
    }

    return[
        'labels'=>[],
        'values'=>[]
    ];
}
    /* ==========================
       DANH SÁCH BỆNH ÁN
    ========================== */

    public function getRecords(
        $from = '',
        $to = '',
        $patientType = '',
        $edited = ''
    ) {

        $sql = "
        SELECT

            mr.record_id,
            mr.patient_id,
            mr.diagnosis,
            mr.symptoms,
            mr.examination_date,

            p.patient_name,
            p.patient_type,

            COUNT(log.log_id) edit_count

        FROM medical_records mr

        JOIN patients p
            ON mr.patient_id = p.patient_id

        LEFT JOIN medical_record_logs log
            ON mr.record_id = log.record_id

        WHERE 1=1
        ";

        if (!empty($from)) {
            $sql .= " AND mr.examination_date >= '$from' ";
        }

        if (!empty($to)) {
            $sql .= " AND mr.examination_date <= '$to' ";
        }

        if (!empty($patientType)) {
            $sql .= " AND p.patient_type = '$patientType' ";
        }

        $sql .= "
        GROUP BY mr.record_id
        ";

        if ($edited === "1") {
            $sql .= "
            HAVING edit_count > 0
            ";
        }

        if ($edited === "0") {
            $sql .= "
            HAVING edit_count = 0
            ";
        }

        $sql .= "
        ORDER BY mr.record_id DESC
        ";

        return $this->conn->query($sql);
    }

    /* ==========================
       CHI TIẾT LỊCH SỬ CHỈNH SỬA
    ========================== */

    public function getHistory($recordId)
    {
        $recordId = (int)$recordId;

        $sql = "
        SELECT

            log.*,

            s.staff_name

        FROM medical_record_logs log

        LEFT JOIN staff s
            ON log.updated_by = s.staff_id

        WHERE log.record_id = $recordId

        ORDER BY log.updated_at DESC
        ";

        return $this->conn->query($sql);
    }

    /* ==========================
       THÔNG TIN BỆNH ÁN
    ========================== */

    public function getRecordInfo($recordId)
    {
        $recordId = (int)$recordId;

        $sql = "
        SELECT

            mr.*,

            p.patient_name,
            p.patient_type

        FROM medical_records mr

        JOIN patients p
            ON mr.patient_id = p.patient_id

        WHERE mr.record_id = $recordId
        ";

        return $this->conn
            ->query($sql)
            ->fetch_assoc();
    }
}

