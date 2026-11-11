
<?php
require_once "../includes/auth.php";
requireAdminLogin();

require_once "../classes/Book.php";

$bookObj = new Book();

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $isbn = trim($_POST['isbn'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $quantity = $_POST['quantity'] ?? '';
    $edition = trim($_POST['edition'] ?? '');
    $publisher = trim($_POST['publisher'] ?? '');
    $publicationYear = $_POST['publication_year'] ?? '';
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $coverImg = trim($_POST['cover_img'] ?? '');

    if (
        $isbn === '' || $title === '' || $quantity === '' ||
        $edition === '' || $publisher === '' ||
        $publicationYear === '' || $author === '' ||
        $category === ''
    ) {
        $error = "Please fill in all required fields.";
    } elseif (
        !filter_var($quantity, FILTER_VALIDATE_INT) ||
        (int)$quantity < 0
    ) {
        $error = "Quantity must be a valid non-negative integer.";
    } elseif (
        !filter_var($publicationYear, FILTER_VALIDATE_INT)
    ) {
        $error = "Please enter a valid publication year.";
    } else {
        try {
            $result = $bookObj->addBook(
                $isbn,
                $title,
                (int)$quantity,
                $edition,
                $publisher,
                (int)$publicationYear,
                $author,
                $category,
                $description,
                $coverImg
            );

            if ($result) {
                $success = "Book added successfully!";
            } else {
                $error = "Unable to add book.";
            }

        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $error = "A book with this ISBN already exists.";
            } else {
                $error = "Something went wrong while adding the book.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book - ABC Library</title>
    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <h2>Add New Book</h2>

    <?php if ($success !== ""): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">ISBN *</label>
            <input type="text" name="isbn" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Book Title *</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Quantity *</label>
            <input type="number" name="quantity" class="form-control" min="0" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Edition *</label>
            <input type="text" name="edition" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Publisher *</label>
            <input type="text" name="publisher" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Publication Year *</label>
            <input type="number" name="publication_year" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Author *</label>
            <input type="text" name="author" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category *</label>
            <input type="text" name="category" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Cover Image Path</label>
            <input type="text" name="cover_img" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Add Book</button>

        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>

    </form>

</div>

</body>
</html>
