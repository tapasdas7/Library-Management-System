<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin();

require_once __DIR__ . "/../classes/Student.php";

$studentObj = new Student();
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];
    $rollNumber = $_POST['roll_number'];
    $department = $_POST['department'];
    $semester = $_POST['semester'];
    $address = $_POST['address'];

    try {
        $result = $studentObj->register($name, $email, $mobile, $password, $rollNumber, $department, $semester, $address);

        if ($result) {
            $success = "Student registered successfully!";
        } else {
            $error = "Email or roll number already exists.";
        }
    } catch (mysqli_sql_exception $e) {
        $error = "Unable to register student. Please check the entered details.";
    }
}

include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Add New Student</h2>
        <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>
    <?php if ($success != "") { ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <?php echo $success; ?>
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
                        <input type="text" id="mobile" name="mobile" class="form-control" required>
                        <label id="mobileError" class="text-danger"></label>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Department *</label>
                        <input type="text" name="department" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary small fw-bold">Semester *</label>
                        <select name="semester" class="form-select" required>
                            <option value="">Select semester</option>
                            <?php for ($i = 1; $i <= 8; $i++) { ?>
                                <option value="<?php echo $i; ?>">Semester <?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Password *</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                    <label id="passwordError" class="text-danger"></label>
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

<script>
    function validate(e) {
        let mobile = document.getElementById("mobile").value;
        let password = document.getElementById("password").value;
        let mobileError = document.getElementById("mobileError");
        let passwordError = document.getElementById("passwordError");
        let mobilePat = /^\+?[0-9]{10,15}$/;

        mobileError.innerHTML = "";
        passwordError.innerHTML = "";

        if (!mobilePat.test(mobile)) {
            mobileError.innerHTML = "Enter a valid mobile number";
            e.preventDefault();
        }
        if (password.length < 8) {
            passwordError.innerHTML = "Password must contain at least 8 characters";
            e.preventDefault();
        }
    }
</script>

<?php
include_once __DIR__ . "/../includes/footer.php";
?>