<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin();

require_once __DIR__ . "/../classes/Book.php";

$bookObj = new Book();
$books = $bookObj->displayBooks();

include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h2 class="fw-bold mb-0">Manage Books</h2>
    </div>
    <?php if (isset($_GET['message']) && $_GET['message'] == "deleted") { ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            Book deleted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } else if (isset($_GET['message']) && $_GET['message'] == "not_deleted") { ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            This book cannot be deleted because it has issue history.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>ISBN</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Available</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($books) > 0) { ?>
                            <?php foreach ($books as $book) { ?>
                                <tr>
                                    <td><?php echo $book['id']; ?></td>
                                    <td><?php echo $book['isbn']; ?></td>
                                    <td class="fw-semibold"><?php echo $book['title']; ?></td>
                                    <td><?php echo $book['author']; ?></td>
                                    <td><?php echo $book['category']; ?></td>
                                    <td><?php echo $book['quantity']; ?></td>
                                    <td>
                                        <?php if ($book['available_quantity'] > 0) { ?>
                                            <span class="badge bg-success"><?php echo $book['available_quantity']; ?></span>
                                        <?php } else { ?>
                                            <span class="badge bg-danger">0</span>
                                        <?php } ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center justify-content-center">
                                            <a href="edit-book.php?id=<?php echo $book['id']; ?>" class="btn btn-warning btn-sm me-1">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="delete-book.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this book?');" class="d-inline">
                                                <input type="hidden" name="id" value="<?php echo $book['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    No books found in the library.
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="mt-4">
        <a href="add-book.php" class="btn btn-primary">
            Add New Book
        </a>
        <a href="dashboard.php" class="btn btn-outline-secondary">
            Back to Dashboard
        </a>
    </div>
</main>

<?php
include_once __DIR__ . "/../includes/footer.php";
?>