<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin();

require_once __DIR__ . "/../classes/Book.php";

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

include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Add New Book</h2>
        <a href="manage-books.php" class="btn btn-outline-secondary">Back to Books</a>
    </div>

    <!-- Alert Messages (htmlspecialchars removed for admin context) -->
    <?php if ($success !== ""): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <?= $success ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">ISBN *</label>
                        <input type="text" name="isbn" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Book Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Category *</label>
                        <input type="text" name="category" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Author *</label>
                        <input type="text" name="author" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Publisher *</label>
                        <input type="text" name="publisher" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Publication Year *</label>
                        <input type="number" name="publication_year" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Edition *</label>
                        <input type="text" name="edition" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Quantity *</label>
                        <input type="number" name="quantity" class="form-control" min="0" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Cover Image Path</label>
                    <input type="text" name="cover_img" class="form-control">
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Add Book</button>
                    <a href="dashboard.php" class="btn btn-light">Cancel</a>
                </div>

            </form>
        </div>
    </div>

</main>

<?php
include_once __DIR__ . "/../includes/footer.php";
?>