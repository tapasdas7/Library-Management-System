
<?php

require_once "../includes/auth.php";
requireAdminLogin();

require_once "../classes/Student.php";
require_once "../classes/Book.php";
require_once "../classes/Issue.php";

$studentObj = new Student();
$bookObj = new Book();
$issueObj = new Issue();

// Get all students and books
$students = $studentObj->displayStudents();
$books = $bookObj->displayBooks();

$message = "";
$error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $studentId = $_POST["student_id"] ?? "";
    $bookId = $_POST["book_id"] ?? "";
    $issueDate = $_POST["issue_date"] ?? "";
    $dueDate = $_POST["due_date"] ?? "";

    if (
        !is_numeric($studentId) ||
        !is_numeric($bookId) ||
        empty($issueDate) ||
        empty($dueDate)
    ) {
        $error = "Please fill in all fields.";
    } elseif ($dueDate < $issueDate) {
        $error = "Due date cannot be before the issue date.";
    } else {

        $success = $issueObj->issueBook(
            $bookId,
            $studentId,
            $issueDate,
            $dueDate
        );

        if ($success) {
            $message = "Book issued successfully!";
            $students = $studentObj->displayStudents();
            $books = $bookObj->displayBooks();
        } else {
            $error = "Book is not available or issue could not be completed.";
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Book - ABC Library</title>

    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">

    <h2 class="mb-4">Issue Book</h2>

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

    <form method="POST" action="">

        <div class="mb-3">
            <label class="form-label">Select Student</label>

            <select name="student_id" class="form-select" required>
                <option value="">Choose Student</option>

                <?php foreach ($students as $student) { ?>
                    <option value="<?php echo $student['id']; ?>">
                        <?php echo htmlspecialchars(
                            $student['name'] . " (" . $student['roll_number'] . ")"
                        ); ?>
                    </option>
                <?php } ?>

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Select Book</label>

            <select name="book_id" class="form-select" required>
                <option value="">Choose Book</option>

                <?php foreach ($books as $book) { ?>

                    <?php if ($book['available_quantity'] > 0) { ?>

                        <option value="<?php echo $book['id']; ?>">
                            <?php echo htmlspecialchars(
                                $book['title'] . " - Available: " . $book['available_quantity']
                            ); ?>
                        </option>

                    <?php } ?>

                <?php } ?>

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Issue Date</label>
            <input type="date" name="issue_date"
                   class="form-control"
                   value="<?php echo date('Y-m-d'); ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Due Date</label>
            <input type="date" name="due_date"
                   class="form-control"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">
            Issue Book
        </button>

        <a href="dashboard.php" class="btn btn-secondary">
            Back to Dashboard
        </a>

    </form>

</div>

<script src="../bootstrap/bootstrap.bundle.min.js"></script>

</body>
</html>
