
<?php
require_once "../includes/auth.php";
requireAdminLogin();

require_once "../classes/Book.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manage-books.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: manage-books.php");
    exit;
}

$bookObj = new Book();

if ($bookObj->deleteBook($id)) {
    header("Location: manage-books.php?message=deleted");
} else {
    header("Location: manage-books.php?message=not_deleted");
}

exit;
?>
