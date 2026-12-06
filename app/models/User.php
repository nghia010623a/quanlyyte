<?php
class User
{
    private mysqli $conn;

    public function __construct(?mysqli $conn = null)
    {
        if ($conn instanceof mysqli) {
            $this->conn = $conn;
        } elseif (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) {
            $this->conn = $GLOBALS['conn'];
        } else {
            require_once __DIR__ . '/../../config/database.php';
            /** @var mysqli $conn */
            $this->conn = $conn;
        }
    }

    public function checkLogin(string $username, string $password): mysqli_result|bool
    {
        $sql = "
            SELECT 
                u.user_id,
                u.username,
                u.role,
                u.staff_id,
                s.staff_name,
                s.position
            FROM users u
            LEFT JOIN staff s 
                ON u.staff_id = s.staff_id
            WHERE u.username = ?
              AND u.password = ?
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();

        return $stmt->get_result();
    }
}