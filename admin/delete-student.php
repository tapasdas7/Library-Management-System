
<?php
require_once "../includes/auth.php";
requireAdminLogin();

require_once "../classes/Student.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manage-students.php");
    exit;
}

$id = $_POST['id'] ?? '';

if (!is_numeric($id) || $id <= 0) {
    header("Location: manage-students.php");
    exit;
}

$id = (int)$id;

$studentObj = new Student();

if ($studentObj->deleteStudent($id)) {
    header("Location: manage-students.php?message=deleted");
} else {
    header("Location: manage-students.php?message=not_deleted");
}

exit;
?>
