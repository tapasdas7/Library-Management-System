<?php
require_once "../includes/auth.php";
requireAdminLogin();

require_once "../classes/Student.php";

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("Location: manage-students.php");
    exit;
}

if (!isset($_POST['id'])) {
    header("Location: manage-students.php");
    exit;
}

$id = (int)$_POST['id'];
if ($id <= 0 || (string)$id !== $_POST['id']) {
    header("Location: manage-students.php");
    exit;
}

$studentObj = new Student();

// Delete student and redirect with status message
if ($studentObj->deleteStudent($id)) {
    header("Location: manage-students.php?message=deleted");
} else {
    header("Location: manage-students.php?message=not_deleted");
}
exit;
?>