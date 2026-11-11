
<?php

require_once __DIR__ . "/../config/db.php";

class Admin {

    private $conn;
    private $database;

    function __construct() {

        $this->database = new Database();
        $this->conn = $this->database->getConnection();

    }

    function authenticate($email, $password) {

        $sql = "SELECT id, name, email, password
                FROM admin
                WHERE email = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        $stmt->close();

        if ($admin && password_verify($password, $admin['password'])) {

            unset($admin['password']);

            return $admin;

        }

        return false;
    }

    function createAdmin($name, $mobile, $email, $password) {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO admin (name, mobile, email, password)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssss",
            $name,
            $mobile,
            $email,
            $hashedPassword
        );

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

}
