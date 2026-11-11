
<?php
require_once "../includes/auth.php";
requireAdminLogin();

require_once "../config/db.php";

$database = new Database();
$conn = $database->getConnection();

// Total number of books
$result = $conn->query("SELECT COUNT(*) AS total FROM book");
$totalBooks = $result->fetch_assoc()['total'];

// Total number of students
$result = $conn->query("SELECT COUNT(*) AS total FROM student");
$totalStudents = $result->fetch_assoc()['total'];

// Currently issued books
$result = $conn->query(
    "SELECT COUNT(*) AS total FROM issue WHERE return_date IS NULL"
);
$issuedBooks = $result->fetch_assoc()['total'];

// Overdue books
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM issue
     WHERE return_date IS NULL AND due_date < CURDATE()"
);
$overdueBooks = $result->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ABC Library</title>
    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
    <p>Admin Dashboard - ABC Library</p>

    <div class="row mt-4">

        <div class="col-md-3 mb-3">
            <div class="card text-center p-3">
                <h5>Total Books</h5>
                <h2><?php echo $totalBooks; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-center p-3">
                <h5>Total Students</h5>
                <h2><?php echo $totalStudents; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-center p-3">
                <h5>Issued Books</h5>
                <h2><?php echo $issuedBooks; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-center p-3">
                <h5>Overdue Books</h5>
                <h2><?php echo $overdueBooks; ?></h2>
            </div>
        </div>

    </div>

    <hr>

    <h4 class="mt-4">Manage Library</h4>

    <div class="list-group mt-3">
        <a href="manage-books.php" class="list-group-item list-group-item-action">
            Manage Books
        </a>
        <a href="manage-students.php" class="list-group-item list-group-item-action">
            Manage Students
        </a>

        <a href="add-book.php" class="list-group-item list-group-item-action">
            Add New Book
        </a>
        <a href="issue-book.php" class="list-group-item list-group-item-action">
            Issue Books
        </a>
        <a href="return-book.php" class="list-group-item list-group-item-action">
            Return Books
        </a>
        <a href="announcements.php" class="list-group-item list-group-item-action">
            Manage Announcements
        </a>
    </div>

    <a href="../logout.php" class="btn btn-danger mt-4">Logout</a>
</div>

</body>
</html>
