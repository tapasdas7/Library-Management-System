<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
class Database {
    private $conn;

    function __construct() {
        $host = "localhost";
        $user = "root";
        $password = "";
        $database = "library";
        $port = 3306;

        $this->conn = new mysqli($host,$user,$password,$database,$port);
    }

    function getConnection() {
        return $this->conn;
    }
}
?>