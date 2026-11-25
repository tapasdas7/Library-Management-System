<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin();

require_once __DIR__ . "/../classes/Book.php";
$bookObj = new Book();
$books = $bookObj->displayBooks();

// Helper function to keep the HTML clean
function e($value){
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">

    <!-- Header Section with Add Button -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h2 class="fw-bold mb-0">Manage Books</h2>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($_GET['message']) && $_GET['message'] === 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            Book deleted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif (isset($_GET['message']) && $_GET['message'] === 'not_deleted'): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            This book cannot be deleted because it has issue history.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Data Table inside a Card -->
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
                        <?php if (!empty($books)): ?>
                            <?php foreach ($books as $book): ?>
                                <tr>
                                    <td><?= e($book['id']) ?></td>
                                    <td><?= e($book['isbn']) ?></td>
                                    <td class="fw-semibold"><?= e($book['title']) ?></td>
                                    <td><?= e($book['author']) ?></td>
                                    <td><?= e($book['category']) ?></td>
                                    <td><?= e($book['quantity']) ?></td>
                                    <td>
                                        <?php if ((int)$book['available_quantity'] > 0): ?>
                                            <span class="badge bg-success"><?= e($book['available_quantity']) ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">0</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="edit-book.php?id=<?= e($book['id']) ?>" class="btn btn-warning btn-sm me-1">
                                            Edit
                                        </a>
                                        <form action="delete-book.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this book?');" class="d-inline">
                                            <input type="hidden" name="id" value="<?= e($book['id']) ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <!-- Note: Updated colspan to 8 to match the number of headers -->
                                <td colspan="8" class="text-center py-4 text-muted">
                                    No books found in the library.
                                </td>
                            </tr>
                        <?php endif; ?>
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
// Include the dynamic footer
include_once __DIR__ . "/../includes/footer.php";
?>