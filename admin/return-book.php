<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin();

require_once __DIR__ . "/../classes/Issue.php";

$issueObj = new Issue();

// Get all currently issued books
$issuedBooks = $issueObj->getAllIssuedBooks();

$message = "";
$error = "";

// Handle return button click
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $issueId = $_POST["issue_id"] ?? "";

    if (!is_numeric($issueId)) {
        $error = "Invalid issue record.";
    } else {

        if ($issueObj->returnBook($issueId)) {
            $message = "Book returned successfully!";
        } else {
            $error = "Book could not be returned. It may already be returned.";
        }
    }

    // Refresh the issued books list
    $issuedBooks = $issueObj->getAllIssuedBooks();
}

// Include the dynamic header
include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Return Books</h2>
        <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (count($issuedBooks) > 0): ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">

                        <thead class="table-dark">
                            <tr>
                                <th>Book Title</th>
                                <th>ISBN</th>
                                <th>Student Name</th>
                                <th>Roll Number</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($issuedBooks as $book): ?>

                                <tr>
                                    <td class="fw-semibold">
                                        <?php echo $book['book_title']; ?>
                                    </td>

                                    <td>
                                        <?php echo $book['isbn'] ?? ''; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($book['student_name']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($book['roll_number']); ?>
                                    </td>

                                    <td>
                                        <?php echo $book['issue_date']; ?>
                                    </td>

                                    <td>
                                        <?php echo $book['due_date']; ?>
                                    </td>

                                    <td class="text-center">
                                        <form method="POST" action="" class="d-inline">
                                            <input type="hidden" name="issue_id"
                                                   value="<?php echo $book['issue_id']; ?>">

                                            <button type="submit"
                                                    class="btn btn-success btn-sm"
                                                    onclick="return confirm('Are you sure you want to mark this book as returned?');">
                                                Mark as Returned
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    <?php else: ?>

        <div class="alert alert-info shadow-sm">
            No books are currently issued.
        </div>

    <?php endif; ?>

    <div class="mt-4">
        <a href="dashboard.php" class="btn btn-outline-secondary">
            Back to Dashboard
        </a>
    </div>

</main>

<?php
include_once __DIR__ . "/../includes/footer.php";
?>