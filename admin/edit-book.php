
<?php
require_once "../includes/auth.php";
requireAdminLogin();

require_once "../classes/Book.php";

$bookObj = new Book();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid book ID.");
}

// Fetch existing book details
$book = $bookObj->getBookById($id);

if (!$book) {
    die("Book not found.");
}

$error = "";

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
        (int)$quantity < 0 ||
        !filter_var($publicationYear, FILTER_VALIDATE_INT)
    ) {
        $error = "Please enter valid quantity and publication year.";
    } else {
        try {
            $bookObj->updateBook(
                $id,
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

            header("Location: manage-books.php");
            exit;

        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $error = "This ISBN already exists.";
            } else {
                $error = "Unable to update book.";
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
    <title>Edit Book - ABC Library</title>
    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <h2>Edit Book</h2>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">ISBN</label>
            <input type="text" name="isbn" class="form-control"
                value="<?php echo htmlspecialchars($book['isbn']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control"
                value="<?php echo htmlspecialchars($book['title']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control"
                value="<?php echo htmlspecialchars($book['quantity']); ?>" min="0" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Edition</label>
            <input type="text" name="edition" class="form-control"
                value="<?php echo htmlspecialchars($book['edition']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Publisher</label>
            <input type="text" name="publisher" class="form-control"
                value="<?php echo htmlspecialchars($book['publisher']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Publication Year</label>
            <input type="number" name="publication_year" class="form-control"
                value="<?php echo htmlspecialchars($book['publication_year']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Author</label>
            <input type="text" name="author" class="form-control"
                value="<?php echo htmlspecialchars($book['author']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <input type="text" name="category" class="form-control"
                value="<?php echo htmlspecialchars($book['category']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"><?php echo htmlspecialchars($book['description'] ?? ''); ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Cover Image Path</label>
            <input type="text" name="cover_img" class="form-control"
                value="<?php echo htmlspecialchars($book['cover_img'] ?? ''); ?>">
        </div>

        <button type="submit" class="btn btn-primary">Update Book</button>

        <a href="manage-books.php" class="btn btn-secondary">Cancel</a>

    </form>

</div>

</body>
</html>
