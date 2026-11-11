
<?php

session_start();

require_once __DIR__ . "/classes/Student.php";
require_once __DIR__ . "/classes/Admin.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$role = $_POST['role'] ?? '';
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    $_SESSION['login_error'] = "Enter email and password.";
    header("Location: index.php");
    exit;
}

if ($role === 'student') {

    $userObject = new Student();

} elseif ($role === 'admin') {

    $userObject = new Admin();

} else {

    header("Location: index.php");
    exit;

}

$user = $userObject->authenticate($email, $password);

if ($user) {

    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['role'] = $role;

    if ($role === 'student') {

        $_SESSION['roll_number'] = $user['roll_number'];

        header("Location: student/dashboard.php");

    } else {

        header("Location: admin/dashboard.php");

    }

    exit;

} else {

    $_SESSION['login_error'] = "Invalid email or password.";

    header("Location: index.php");
    exit;

}
