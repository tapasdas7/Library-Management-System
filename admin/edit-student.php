<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin();

require_once __DIR__ . "/../classes/Student.php";

$studentObj = new Student();

if (!isset($_GET['id'])) {
    die("Invalid student ID.");
}

$id = (int)$_GET['id'];

if ($id <= 0 || (string)$id !== $_GET['id']) {
    die("Invalid student ID.");
}

$student = $studentObj->getProfile($id);

if (!$student) {
    die("Student not found.");
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $rollNumber = $_POST['roll_number'];
    $department = $_POST['department'];
    $semester = $_POST['semester'];
    $address = $_POST['address'];
    $newPassword = $_POST['new_password'];

    if ($newPassword != "" && strlen($newPassword) < 8) {
        $error = "Password must contain at least 8 characters.";
    } else {
        try {
            $result = $studentObj->updateStudent($id, $name, $email, $mobile, $rollNumber, $department, $semester, $address);

            if ($result && $newPassword != "") {
                $result = $studentObj->updatePassword($id, $newPassword);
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
    <?php if (isset($_GET['message']) && $_GET['message'] == "updated") { ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            Student details updated successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>
    <?php if ($error != "") { ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST" onsubmit="validate(event)">
                <h5 class="fw-bold mb-3">Student Information</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Full Name *</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $student['name']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Roll Number *</label>
                        <input type="text" name="roll_number" class="form-control" value="<?php echo $student['roll_number']; ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Email Address *</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $student['email']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Mobile Number *</label>
                        <input type="text" id="mobile" name="mobile" class="form-control" value="<?php echo $student['mobile']; ?>" required>
                        <label id="mobileError" class="text-danger"></label>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Department *</label>
                        <input type="text" name="department" class="form-control" value="<?php echo $student['department']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Semester *</label>
                        <select name="semester" class="form-select" required>
                            <option value="">Select semester</option>
                            <?php for ($i = 1; $i <= 8; $i++) { ?>
                                <option value="<?php echo $i; ?>" <?php if ($student['semester'] == $i) { echo "selected"; } ?>>
                                    Semester <?php echo $i; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold">Address *</label>
                    <textarea name="address" class="form-control" rows="3" required><?php echo $student['address']; ?></textarea>
                </div>
                <hr class="my-4">
                <h5 class="fw-bold mb-3">Change Password</h5>
                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Enter new password">
                    <label id="passwordError" class="text-danger"></label>
                    <small class="text-muted d-block">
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

<script>
    function validate(e) {
        let mobile = document.getElementById("mobile").value;
        let password = document.getElementById("new_password").value;
        let mobileError = document.getElementById("mobileError");
        let passwordError = document.getElementById("passwordError");
        let mobilePat = /^\+?[0-9]{10,15}$/;

        mobileError.innerHTML = "";
        passwordError.innerHTML = "";

        if (!mobilePat.test(mobile)) {
            mobileError.innerHTML = "Enter a valid mobile number";
            e.preventDefault();
        }
        if (password != "" && password.length < 8) {
            passwordError.innerHTML = "Password must contain at least 8 characters";
            e.preventDefault();
        }
    }
</script>

<?php
include_once __DIR__ . "/../includes/footer.php";
?>