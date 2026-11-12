
<?php

require_once "../includes/auth.php";
requireAdminLogin();

require_once "../classes/Issue.php";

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
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Books - ABC Library</title>

    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">

    <h2 class="mb-4">Return Books</h2>

    <?php if (!empty($message)) { ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <?php if (!empty($error)) { ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <?php if (count($issuedBooks) > 0) { ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>ISBN</th>
                        <th>Student Name</th>
                        <th>Roll Number</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($issuedBooks as $book) { ?>

                        <tr>
                            <td>
                                <?php echo htmlspecialchars($book['book_title']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($book['isbn'] ?? ''); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($book['student_name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($book['roll_number']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($book['issue_date']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($book['due_date']); ?>
                            </td>

                            <td>
                                <form method="POST" action="">
                                    <input type="hidden" name="issue_id"
                                           value="<?php echo $book['issue_id']; ?>">

                                    <button type="submit"
                                            class="btn btn-success btn-sm"
                                            onclick="return confirm('Are you sure you want to return this book?');">
                                        Return Book
                                    </button>
                                </form>
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>
        </div>

    <?php } else { ?>

        <div class="alert alert-info">
            No books are currently issued.
        </div>

    <?php } ?>

    <a href="dashboard.php" class="btn btn-secondary">
        Back to Dashboard
    </a>

</div>

<script src="../bootstrap/bootstrap.bundle.min.js"></script>

</body>
</html>

