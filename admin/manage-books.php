
<?php
require_once "../includes/auth.php";
requireAdminLogin();

require_once "../classes/Book.php";

$bookObj = new Book();

$books = $bookObj->displayBooks();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Books - ABC Library</title>
    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <h2>Manage Books</h2>
    <?php if (isset($_GET['message']) && $_GET['message'] === 'deleted'): ?>

        <div class="alert alert-success">
            Book deleted successfully!
        </div>

    <?php elseif (isset($_GET['message']) && $_GET['message'] === 'not_deleted'): ?>

        <div class="alert alert-danger">
            This book cannot be deleted because it has issue history.
        </div>

    <?php endif; ?>

    <a href="add-book.php" class="btn btn-primary mb-3">
        Add New Book
    </a>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>ISBN</th>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Available</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($books)): ?>

                <?php foreach ($books as $book): ?>

                    <tr>
                        <td><?php echo htmlspecialchars($book['id']); ?></td>
                        <td><?php echo htmlspecialchars($book['isbn']); ?></td>
                        <td><?php echo htmlspecialchars($book['title']); ?></td>
                        <td><?php echo htmlspecialchars($book['author']); ?></td>
                        <td><?php echo htmlspecialchars($book['category']); ?></td>
                        <td><?php echo htmlspecialchars($book['quantity']); ?></td>
                        <td><?php echo htmlspecialchars($book['available_quantity']); ?></td>
                        <td>
                            <a href="edit-book.php?id=<?php echo $book['id']; ?>"
                            class="btn btn-warning btn-sm">
                                Edit
                            </a>
                            <form action="delete-book.php" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this book?');"
                                class="d-inline">

                                <input type="hidden" name="id"
                                    value="<?php echo $book['id']; ?>">

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Delete
                                </button>

                            </form>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7" class="text-center">
                        No books found.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

    <a href="dashboard.php" class="btn btn-secondary">
        Back to Dashboard
    </a>

</div>

</body>
</html>
