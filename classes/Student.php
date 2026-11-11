<?php

require_once __DIR__ . "/../config/db.php";

class Student
{
    private $conn;
    private $database;

    function __construct()
    {
        $this->database = new Database();
        $this->conn = $this->database->getConnection();
    }

    function authenticate($email, $password)
    {
        $sql = "SELECT id, name, email, password, roll_number
                FROM student
                WHERE email = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $student = $result->fetch_assoc();
        $stmt->close();

        if ($student && password_verify($password, $student['password'])) {
            unset($student['password']);
            return $student;
        }

        return false;
    }

    function register($name, $email, $mobile, $password,
                      $roll_number, $department, $semester, $address)
    {
        // Prevent duplicate email addresses or roll numbers.
        $sql = "SELECT id FROM student
                WHERE email = ? OR roll_number = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $email, $roll_number);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $stmt->close();
            return false;
        }

        $stmt->close();

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO student
                    (name, email, mobile, password, roll_number,
                     department, semester, address)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssssis",
            $name,
            $email,
            $mobile,
            $hashedPassword,
            $roll_number,
            $department,
            $semester,
            $address
        );

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    // Return the profile of one student. The caller supplies the ID from the session.
    function getProfile($studentId)
    {
        $sql = "SELECT id, name, email, mobile, roll_number,
                       department, semester, address
                FROM student
                WHERE id = ?
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $studentId);
        $stmt->execute();

        $result = $stmt->get_result();
        $student = $result->fetch_assoc();
        $stmt->close();

        return $student;
    }


function displayStudents($keyword = "")
{
    $sql = "SELECT id, name, email, mobile, roll_number,
                   department, semester
            FROM student
            WHERE name LIKE ?
               OR email LIKE ?
               OR roll_number LIKE ?
            ORDER BY id DESC";

    $search = "%" . $keyword . "%";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("sss", $search, $search, $search);

    $stmt->execute();

    $result = $stmt->get_result();

    $students = [];

    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    $stmt->close();

    return $students;
}


function updateStudent($id, $name, $email, $mobile,
                       $rollNumber, $department, $semester, $address)
{
    $sql = "UPDATE student
            SET name = ?, email = ?, mobile = ?,
                roll_number = ?, department = ?,
                semester = ?, address = ?
            WHERE id = ?";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param(
        "sssssisi",
        $name,
        $email,
        $mobile,
        $rollNumber,
        $department,
        $semester,
        $address,
        $id
    );

    $success = $stmt->execute();
    $stmt->close();

    return $success;
}

function updatePassword($id, $password)
{
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "UPDATE student SET password = ? WHERE id = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("si", $hashedPassword, $id);

    $success = $stmt->execute();
    $stmt->close();

    return $success;
}

function deleteStudent($id)
{
    // Check whether the student has issue records
    $sql = "SELECT COUNT(*) AS total
            FROM issue
            WHERE student_id = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $stmt->close();

    // Prevent deletion if issue history exists
    if ($row['total'] > 0) {
        return false;
    }

    // Delete student
    $sql = "DELETE FROM student WHERE id = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}




}
