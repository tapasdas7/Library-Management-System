<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireStudentLogin() {

    if (
        !isset($_SESSION['user_id']) ||
        !isset($_SESSION['role']) ||
        $_SESSION['role'] !== 'student'
    ) {

        header("Location: ../index.php");
        exit;

    }

}

?>