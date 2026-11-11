
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireStudentLogin() {

    if (
        !isset($_SESSION['user_id']) ||
        $_SESSION['role'] !== 'student'
    ) {

        header("Location: ../index.php");
        exit;

    }

}

function requireAdminLogin() {

    if (
        !isset($_SESSION['user_id']) ||
        $_SESSION['role'] !== 'admin'
    ) {

        header("Location: ../index.php");
        exit;

    }

}
