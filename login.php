<?php

session_start();

require_once __DIR__ . "/classes/Student.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$role = $_POST['role'] ?? '';

if ($role !== 'student') {
    header("Location: index.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['login_error'] = "Please enter email and password.";
    header("Location: index.php");
    exit;
}

$studentObj = new Student();

$student = $studentObj->authenticate($email, $password);

if ($student) {

    session_regenerate_id(true);

    $_SESSION['user_id'] = $student['id'];
    $_SESSION['user_name'] = $student['name'];
    $_SESSION['role'] = 'student';
    $_SESSION['roll_number'] = $student['roll_number'];

    header("Location: student/dashboard.php");
    exit;

} else {

    $_SESSION['login_error'] = "Invalid email or password.";

    header("Location: index.php");
    exit;

}

?>