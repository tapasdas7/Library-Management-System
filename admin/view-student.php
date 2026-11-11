
<?php
require_once "../includes/auth.php";
requireAdminLogin();

require_once "../classes/Student.php";

$studentObj = new Student();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid student ID.");
}

$student = $studentObj->getProfile($id);

if (!$student) {
    die("Student not found.");
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details - ABC Library</title>
    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <h2>Student Details</h2>

    <div class="card mt-3">
        <div class="card-body">

            <p><strong>Name:</strong>
                <?php echo htmlspecialchars($student['name']); ?>
            </p>

            <p><strong>Email:</strong>
                <?php echo htmlspecialchars($student['email']); ?>
            </p>

            <p><strong>Mobile:</strong>
                <?php echo htmlspecialchars($student['mobile']); ?>
            </p>

            <p><strong>Roll Number:</strong>
                <?php echo htmlspecialchars($student['roll_number']); ?>
            </p>

            <p><strong>Department:</strong>
                <?php echo htmlspecialchars($student['department']); ?>
            </p>

            <p><strong>Semester:</strong>
                <?php echo htmlspecialchars($student['semester']); ?>
            </p>

            <p><strong>Address:</strong>
                <?php echo htmlspecialchars($student['address']); ?>
            </p>

            <a href="manage-students.php" class="btn btn-secondary">
                Back to Students
            </a>

        </div>
    </div>

</div>

</body>
</html>
