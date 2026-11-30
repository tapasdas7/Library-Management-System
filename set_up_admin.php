<?php
require_once __DIR__ . "/classes/Admin.php";

$success = "";
$error = "";

// Handle admin registration
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $ownerCode = $_POST['code'];

    if ($ownerCode !== "4833") {
        $error = "Invalid secret code.";
    } else if (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";
    } else {
        $admin = new Admin();

        try {
            if ($admin->createAdmin($name, $mobile, $email, $password)) {
                $success = "Admin account created successfully.";
            } else {
                $error = "Unable to create admin account.";
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $error = "Email or mobile number already exists.";
            } else {
                $error = "Could not create admin account.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Admin</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width: 500px;">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="mb-4">Create Admin Account</h3>

                <!-- Alert Messages -->
                <?php if ($success != "") { ?>
                    <div class="alert alert-success">
                        <?php echo $success; ?>
                    </div>
                <?php } ?>
                <?php if ($error != "") { ?>
                    <div class="alert alert-danger">
                        <?php echo $error; ?>
                    </div>
                <?php } ?>

                <!-- Admin Registration Form -->
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mobile</label>
                        <input type="text" name="mobile" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ownership Code</label>
                        <input type="password" name="code" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        Create Admin
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>