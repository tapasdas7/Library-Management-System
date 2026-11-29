<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin();

require_once __DIR__ . "/../classes/Book.php";

$bookObj = new Book();

if (!isset($_GET['id'])) {
    die("Invalid book ID.");
}

$id = (int)$_GET['id'];

if ($id <= 0 || (string)$id !== $_GET['id']) {
    die("Invalid book ID.");
}

$book = $bookObj->getBookById($id);

if (!$book) {
    die("Book not found.");
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $isbn = $_POST['isbn'];
    $title = $_POST['title'];
    $quantity = $_POST['quantity'];
    $edition = $_POST['edition'];
    $publisher = $_POST['publisher'];
    $publicationYear = $_POST['publication_year'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $coverImg = $_POST['cover_img'];

    try {
        $bookObj->updateBook($id, $isbn, $title, $quantity, $edition, $publisher, $publicationYear, $author, $category, $description, $coverImg);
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

include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Edit Book</h2>
        <a href="manage-books.php" class="btn btn-outline-secondary">Back to Books</a>
    </div>
    <?php if ($error != "") { ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">ISBN *</label>
                        <input type="text" name="isbn" class="form-control" value="<?php echo $book['isbn']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Book Title *</label>
                        <input type="text" name="title" class="form-control" value="<?php echo $book['title']; ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Category *</label>
                        <input type="text" name="category" class="form-control" value="<?php echo $book['category']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Author *</label>
                        <input type="text" name="author" class="form-control" value="<?php echo $book['author']; ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Publisher *</label>
                        <input type="text" name="publisher" class="form-control" value="<?php echo $book['publisher']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Publication Year *</label>
                        <input type="number" name="publication_year" class="form-control" value="<?php echo $book['publication_year']; ?>" min="0" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Edition *</label>
                        <input type="text" name="edition" class="form-control" value="<?php echo $book['edition']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Quantity *</label>
                        <input type="number" name="quantity" class="form-control" value="<?php echo $book['quantity']; ?>" min="0" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Cover Image Path</label>
                    <input type="text" name="cover_img" class="form-control" value="<?php echo $book['cover_img']; ?>">
                </div>
                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?php echo $book['description']; ?></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Update Book</button>
                    <a href="manage-books.php" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php
include_once __DIR__ . "/../includes/footer.php";
?>