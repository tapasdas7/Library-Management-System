<?php
require_once "../includes/auth.php";
requireAdminLogin();

require_once "../classes/Book.php";

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("Location: manage-books.php");
    exit;
}

if (!isset($_POST['id'])) {
    header("Location: manage-books.php");
    exit;
}

$id = (int)$_POST['id'];
if ($id <= 0 || (string)$id !== $_POST['id']) {
    header("Location: manage-books.php");
    exit;
}

$bookObj = new Book();

// Delete book and redirect with status message
if ($bookObj->deleteBook($id)) {
    header("Location: manage-books.php?message=deleted");
} else {
    header("Location: manage-books.php?message=not_deleted");
}
exit;
?>