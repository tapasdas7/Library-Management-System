<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin();

require_once __DIR__ . "/../classes/Student.php";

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
    } elseif (!is_numeric($semester) || (int)$semester < 1) {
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

include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Add New Student</h2>
        <a href="manage-students.php" class="btn btn-outline-secondary">Back to Students</a>
    </div>

    <?php if ($success !== ""): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Full Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Roll Number *</label>
                        <input type="text" name="roll_number" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Email Address *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Mobile Number *</label>
                        <input type="text" name="mobile" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Department *</label>
                        <input type="text" name="department" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Semester *</label>
                        <input type="number" name="semester" class="form-control" min="1" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Password *</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold">Address *</label>
                    <textarea name="address" class="form-control" rows="3" required></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        Register Student
                    </button>
                    <a href="manage-students.php" class="btn btn-light">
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