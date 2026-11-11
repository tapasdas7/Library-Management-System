
<?php
require_once "../includes/auth.php";
requireAdminLogin();

require_once "../classes/Student.php";

$studentObj = new Student();

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $password = $_POST['password'] ?? '';
    $rollNumber = trim($_POST['roll_number'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $semester = $_POST['semester'] ?? '';
    $address = trim($_POST['address'] ?? '');

    if (
        $name === '' || $email === '' || $mobile === '' ||
        $password === '' || $rollNumber === '' ||
        $department === '' || $semester === '' || $address === ''
    ) {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!filter_var($semester, FILTER_VALIDATE_INT) || (int)$semester < 1) {
        $error = "Please enter a valid semester.";
    } else {
        try {
            $result = $studentObj->register(
                $name,
                $email,
                $mobile,
                $password,
                $rollNumber,
                $department,
                (int)$semester,
                $address
            );

            if ($result) {
                $success = "Student registered successfully!";
            } else {
                $error = "Email or roll number already exists.";
            }

        } catch (mysqli_sql_exception $e) {
            $error = "Unable to register student. Please check the entered details.";
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - ABC Library</title>
    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <h2>Add New Student</h2>

    <?php if ($success !== ""): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mobile</label>
            <input type="text" name="mobile" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Roll Number</label>
            <input type="text" name="roll_number" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Department</label>
            <input type="text" name="department" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Semester</label>
            <input type="number" name="semester" class="form-control" min="1" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Register Student
        </button>

        <a href="manage-students.php" class="btn btn-secondary">
            Back
        </a>

    </form>

</div>

</body>
</html>
