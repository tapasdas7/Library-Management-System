<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin();

require_once __DIR__ . "/../classes/Student.php";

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

include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Edit Student</h2>
        <a href="manage-students.php" class="btn btn-outline-secondary">Back to Students</a>
    </div>

    <?php if (isset($_GET['message']) && $_GET['message'] === 'updated'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            Student details updated successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST">

                <h5 class="fw-bold mb-3">Student Information</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Full Name *</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="<?= htmlspecialchars($student['name']) ?>"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Roll Number *</label>
                        <input
                            type="text"
                            name="roll_number"
                            class="form-control"
                            value="<?= htmlspecialchars($student['roll_number']) ?>"
                            required
                        >
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Email Address *</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?= htmlspecialchars($student['email']) ?>"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Mobile Number *</label>
                        <input
                            type="text"
                            name="mobile"
                            class="form-control"
                            value="<?= htmlspecialchars($student['mobile']) ?>"
                            required
                        >
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Department *</label>
                        <input
                            type="text"
                            name="department"
                            class="form-control"
                            value="<?= htmlspecialchars($student['department']) ?>"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Semester *</label>
                        <input
                            type="number"
                            name="semester"
                            class="form-control"
                            value="<?= htmlspecialchars($student['semester']) ?>"
                            min="1"
                            required
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold">Address *</label>
                    <textarea
                        name="address"
                        class="form-control"
                        rows="3"
                        required
                    ><?= htmlspecialchars($student['address']) ?></textarea>
                </div>

                <hr class="my-4">

                <h5 class="fw-bold mb-3">Change Password</h5>

                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold">New Password</label>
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

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        Update Student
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