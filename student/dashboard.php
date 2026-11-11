<?php

require_once __DIR__ . "/../includes/auth.php";

requireStudentLogin();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard - ABC Library</title>

    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="../style.css">

</head>

<body>

    <nav class="navbar navbar-expand-lg px-3"
         style="background-color: #1e293b;">

        <a class="navbar-brand text-white" href="dashboard.php">
            ABC Library
        </a>

        <div class="ms-auto d-flex align-items-center gap-3">

            <span class="text-white">
                Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </span>

            <a href="../logout.php" class="btn btn-light">
                Logout
            </a>

        </div>

    </nav>

    <div class="container py-5">

        <h2 class="fw-bold">
            Student Dashboard
        </h2>

        <p class="text-secondary">
            Welcome to your library dashboard.
        </p>

        <div class="row g-4 mt-3">

            <div class="col-md-4">
                <div class="card shadow-sm p-3">
                    <h5>Browse Books</h5>
                    <p>Explore the library collection.</p>
                    <a href="browse-books.php" class="btn btn-primary">
                        View Books
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm p-3">
                    <h5>Issued Books</h5>
                    <p>Check your currently issued books.</p>
                    <a href="issued-books.php" class="btn btn-primary">
                        View Issued Books
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm p-3">
                    <h5>My Profile</h5>
                    <p>View your student information.</p>
                    <a href="profile.php" class="btn btn-primary">
                        View Profile
                    </a>
                </div>
            </div>

        </div>

    </div>

    <script src="../bootstrap/bootstrap.bundle.min.js"></script>

</body>
</html>