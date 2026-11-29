<?php
require_once __DIR__ . "/classes/Student.php";

$error = "";
$success = "";
$name = "";
$email = "";
$mobile = "";
$roll_number = "";
$department = "";
$semester = "";
$address = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $roll_number = $_POST['roll_number'];
    $department = $_POST['department'];
    $semester = $_POST['semester'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    try {
        $student = new Student();
        $registered = $student->register($name, $email, $mobile, $password, $roll_number, $department, $semester, $address);

        if ($registered) {
            $success = "Registration successful. You can now log in.";
            $name = "";
            $email = "";
            $mobile = "";
            $roll_number = "";
            $department = "";
            $semester = "";
            $address = "";
        } else {
            $error = "This email address or roll number is already registered.";
        }
    } catch (Exception $e) {
        $error = "Registration could not be completed. Please try again.";
    }
}

include_once __DIR__ . "/includes/header.php";
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h2 class="fw-bold text-center mb-2">Student Registration</h2>
                    <p class="text-secondary text-center mb-4">
                        Create your ABC Library student account.
                    </p>
                    <?php if ($error != "") { ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error; ?>
                        </div>
                    <?php } ?>
                    <?php if ($success != "") { ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $success; ?>
                            <a href="index.php" class="alert-link">Go to login</a>
                        </div>
                    <?php } ?>
                    <form action="student-register.php" method="POST" onsubmit="validate(event)">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo $name; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo $email; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="mobile" class="form-label">Mobile Number</label>
                                <input type="tel" class="form-control" id="mobile" name="mobile" value="<?php echo $mobile; ?>" required>
                                <label id="mobileError" class="text-danger"></label>
                            </div>
                            <div class="col-md-6">
                                <label for="roll_number" class="form-label">Roll Number</label>
                                <input type="text" class="form-control" id="roll_number" name="roll_number" value="<?php echo $roll_number; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="department" class="form-label">Department</label>
                                <input type="text" class="form-control" id="department" name="department" value="<?php echo $department; ?>" placeholder="e.g. MCA" required>
                            </div>
                            <div class="col-md-6">
                                <label for="semester" class="form-label">Semester</label>
                                <select class="form-select" id="semester" name="semester" required>
                                    <option value="">Select semester</option>
                                    <?php for ($i = 1; $i <= 8; $i++) { ?>
                                        <option value="<?php echo $i; ?>" <?php if ($semester == $i) { echo "selected"; } ?>>
                                            Semester <?php echo $i; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control" id="address" name="address" rows="3" required><?php echo $address; ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <label id="passwordError" class="text-danger"></label>
                            </div>
                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                <label id="confirmPasswordError" class="text-danger"></label>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100 mt-2">
                                    Register
                                </button>
                            </div>
                        </div>
                    </form>
                    <p class="text-center text-secondary mt-4 mb-0">
                        Already registered? <a href="index.php">Go to login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    function validate(e) {
        let mobile = document.getElementById("mobile").value;
        let password = document.getElementById("password").value;
        let confirmPassword = document.getElementById("confirm_password").value;

        let mobileError = document.getElementById("mobileError");
        let passwordError = document.getElementById("passwordError");
        let confirmPasswordError = document.getElementById("confirmPasswordError");

        let mobilePat = /^\+?[0-9]{10,15}$/;

        mobileError.innerHTML = "";
        passwordError.innerHTML = "";
        confirmPasswordError.innerHTML = "";

        if (!mobilePat.test(mobile)) {
            mobileError.innerHTML = "Enter a valid mobile number";
            e.preventDefault();
        }
        if (password.length < 8) {
            passwordError.innerHTML = "Password must contain at least 8 characters";
            e.preventDefault();
        }
        if (password !== confirmPassword) {
            confirmPasswordError.innerHTML = "Passwords do not match";
            e.preventDefault();
        }
    }
</script>

<?php include_once __DIR__ . "/includes/footer.php"; ?>