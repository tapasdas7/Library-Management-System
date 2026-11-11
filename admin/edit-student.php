
<?php
require_once "../includes/auth.php";
requireAdminLogin();

require_once "../classes/Student.php";

$studentObj = new Student();

// Get student ID from URL
$id = $_GET['id'] ?? '';

if (!is_numeric($id) || $id <= 0) {
    die("Invalid student ID.");
}

$id = (int)$id;

// Fetch student details
$student = $studentObj->getProfile($id);

if (!$student) {
    die("Student not found.");
}

$error = "";

// Check form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $rollNumber = trim($_POST['roll_number'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $semester = $_POST['semester'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';

    // Validate required fields
    if (
        $name === '' || $email === '' || $mobile === '' ||
        $rollNumber === '' || $department === '' ||
        $semester === '' || $address === ''
    ) {
        $error = "Please fill in all student details.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } elseif (
        !is_numeric($semester) ||
        (int)$semester < 1
    ) {
        $error = "Please enter a valid semester.";

    } elseif (
        $newPassword !== '' && strlen($newPassword) < 8
    ) {
        $error = "Password must contain at least 8 characters.";

    } else {

        try {

            // Update student information
            $result = $studentObj->updateStudent(
                $id,
                $name,
                $email,
                $mobile,
                $rollNumber,
                $department,
                (int)$semester,
                $address
            );

            // Update password only if a new password is entered
            if ($result && $newPassword !== '') {
                $result = $studentObj->updatePassword(
                    $id,
                    $newPassword
                );
            }

            if ($result) {
                header("Location: edit-student.php?id=" . $id . "&message=updated");
                exit;
            } else {
                $error = "Unable to update student details.";
            }

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() == 1062) {
                $error = "Email or roll number already exists.";
            } else {
                $error = "Something went wrong while updating.";
            }
        }
    }

    // Keep entered values in the form
    $student['name'] = $name;
    $student['email'] = $email;
    $student['mobile'] = $mobile;
    $student['roll_number'] = $rollNumber;
    $student['department'] = $department;
    $student['semester'] = $semester;
    $student['address'] = $address;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Student - ABC Library</title>

    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">

    <h2>Edit Student</h2>

    <?php if (isset($_GET['message']) && $_GET['message'] === 'updated'): ?>

        <div class="alert alert-success">
            Student details updated successfully!
        </div>

    <?php endif; ?>

    <?php if ($error !== ''): ?>

        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <h5 class="mb-3">Student Information</h5>

        <div class="mb-3">
            <label class="form-label">Name</label>

            <input
                type="text"
                name="name"
                class="form-control"
                value="<?php echo htmlspecialchars($student['name']); ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>

            <input
                type="email"
                name="email"
                class="form-control"
                value="<?php echo htmlspecialchars($student['email']); ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Mobile</label>

            <input
                type="text"
                name="mobile"
                class="form-control"
                value="<?php echo htmlspecialchars($student['mobile']); ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Roll Number</label>

            <input
                type="text"
                name="roll_number"
                class="form-control"
                value="<?php echo htmlspecialchars($student['roll_number']); ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Department</label>

            <input
                type="text"
                name="department"
                class="form-control"
                value="<?php echo htmlspecialchars($student['department']); ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Semester</label>

            <input
                type="number"
                name="semester"
                class="form-control"
                value="<?php echo htmlspecialchars($student['semester']); ?>"
                min="1"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Address</label>

            <textarea
                name="address"
                class="form-control"
                required
            ><?php echo htmlspecialchars($student['address']); ?></textarea>
        </div>

        <hr>

        <h5 class="mb-3">Change Password</h5>

        <div class="mb-3">
            <label class="form-label">New Password</label>

            <input
                type="password"
                name="new_password"
                class="form-control"
                placeholder="Enter new password"
            >

            <small class="text-muted">
                Leave blank if you don't want to change the password.
            </small>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Student
        </button>

        <a href="manage-students.php" class="btn btn-secondary">
            Back
        </a>

    </form>

</div>

</body>
</html>
