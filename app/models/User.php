<?php
require_once "../config/database.php";

class User {

    private $conn;

    public function __construct() {
        $this->conn = mysqli_connect("localhost","root","","qlphongyte");
        mysqli_set_charset($this->conn, "utf8mb4");
    }

    public function checkLogin($username, $password) {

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
        WHERE u.username = '$username'
        AND u.password = '$password'
        LIMIT 1
    ";

    return mysqli_query($this->conn, $sql);
}
}
?>