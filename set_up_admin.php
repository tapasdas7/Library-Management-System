
<?php

require_once __DIR__ . "/config/db.php";
require_once __DIR__ . "/classes/Admin.php";

$database = new Database();
$conn = $database->getConnection();

$result = $conn->query("SELECT COUNT(*) AS total FROM admin");
$row = $result->fetch_assoc();

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($row['total'] > 0) {

        $message = "Admin account already exists.";

    } else {

        $name = trim($_POST['name']);
        $mobile = trim($_POST['mobile']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        if (
            $name === '' ||
            $mobile === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($password) < 8
        ) {

            $message = "Please enter valid details. Password must be at least 8 characters.";

        } else {

            $admin = new Admin();

            try {

                if ($admin->createAdmin($name, $mobile, $email, $password)) {
                    $message = "Admin account created successfully. Delete setup-admin.php now.";
                }

            } catch (mysqli_sql_exception $e) {

                $message = "Could not create admin. Check duplicate email or mobile.";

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

            <?php if ($message !== ''): ?>
                <div class="alert alert-info">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <?php if ((int)$row['total'] === 0): ?>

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
                        <input type="password" name="password" class="form-control" minlength="8" required>
                    </div>

                    <button class="btn btn-primary w-100">
                        Create Admin
                    </button>

                </form>

            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>
