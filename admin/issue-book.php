<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin();

require_once __DIR__ . "/../classes/Student.php";
require_once __DIR__ . "/../classes/Book.php";
require_once __DIR__ . "/../classes/Issue.php";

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
        empty($issueDate)
    ) {
        $error = "Please fill in all required fields.";
    } else {
        // If due date is left blank, set it to 100 days from the issue date
        if (empty($dueDate)) {
            $dueDate = date('Y-m-d', strtotime($issueDate . ' +100 days'));
        }

        if ($dueDate < $issueDate) {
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
}

include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Issue Book</h2>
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

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST" action="">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Select Student *</label>
                        <select name="student_id" class="form-select" required>
                            <option value="">Choose Student</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?php echo $student['id']; ?>">
                                    <?php echo htmlspecialchars($student['name'] . " (" . $student['roll_number'] . ")"); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Select Book *</label>
                        <select name="book_id" class="form-select" required>
                            <option value="">Choose Book</option>
                            <?php foreach ($books as $book): ?>
                                <?php if ($book['available_quantity'] > 0): ?>
                                    <option value="<?php echo $book['id']; ?>">
                                        <?php echo $book['title'] . " - Available: " . $book['available_quantity']; ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label text-secondary small fw-bold">Issue Date *</label>
                        <input type="date" name="issue_date"
                               class="form-control"
                               value="<?php echo date('Y-m-d'); ?>"
                               required>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label text-secondary small fw-bold">Due Date (Optional - Defaults to +100 days)</label>
                        <input type="date" name="due_date"
                               class="form-control"
                               value="<?php echo date('Y-m-d', strtotime('+100 days')); ?>">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        Issue Book
                    </button>
                    <a href="dashboard.php" class="btn btn-light">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>

</main>

<?php
include_once __DIR__ . "/../includes/footer.php";
?>