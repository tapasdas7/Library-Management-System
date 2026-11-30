<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Base URL to prevent path issues
$base_url = "/25mmce62/library-management-portal/";
$homeLink = $base_url . "index.php";
$profileLink = $base_url . "admin/dashboard.php";

// Set links according to the user role
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == "student") {
        $homeLink = $base_url . "student/dashboard.php";
        $profileLink = $base_url . "student/profile.php";
    } else if ($_SESSION['role'] == "admin") {
        $homeLink = $base_url . "admin/dashboard.php";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Central Library</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>style.css">
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg shadow-sm" style="background-color: #1e293b;" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo $base_url; ?>index.php">
                <img src="<?php echo $base_url; ?>assets/logo.jpeg" alt="Logo" width="50" height="40" class="rounded">
                Central Library
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbar">
                <ul class="navbar-nav ms-auto align-items-center">
                    <!-- Home Link -->
                    <li class="nav-item">
                        <a class="nav-link active" href="<?php echo $homeLink; ?>">Home</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])) { ?>
                        <!-- Profile Dropdown for Logged-in Users -->
                        <li class="nav-item dropdown ms-2">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 text-white" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle fs-4"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                <li>
                                    <a class="dropdown-item fw-bold py-2" href="<?php echo $profileLink; ?>">
                                        <i class="bi bi-person-badge me-2 text-primary"></i>
                                        <?php echo $_SESSION['user_name']; ?>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger py-2" href="<?php echo $base_url; ?>logout.php">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </a>
                                </li>
                            </ul>
                        </li>
                    <?php } else { ?>


            <!-- Login Dropdown for Visitors -->
                        <li class="nav-item dropdown ms-2">
                            <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                                Log in
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#studentModal">
                                        Student Login
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#adminModal">
                                        Admin Login
                                    </button>
                                </li>
                            </ul>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Student Login Modal -->
    <div class="modal fade" id="studentModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content login-modal">
                <button type="button" class="btn-close login-close" data-bs-dismiss="modal"></button>
                <div class="row g-0">
                    <div class="col-md-6 login-section">
                        <h2 class="fw-bold mb-5">Student Login</h2>
                        <form action="<?php echo $base_url; ?>login.php" method="POST">
                            <input type="hidden" name="role" value="student">
                            <div class="mb-4">
                                <label class="form-label fs-5">Email Address</label>
                                <input type="email" name="email" class="form-control form-control-lg" placeholder="Enter your email" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fs-5">Password</label>
                                <input type="password" name="password" class="form-control form-control-lg" placeholder="Enter your password" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">Sign In</button>
                        </form>
                    </div>
                    <div class="col-md-6 register-section">
                        <div class="text-center w-100">
                            <h2 class="fw-bold mb-4">Don't Have an Account?</h2>
                            <p class="text-secondary">
                                Please contact the library administrator to create your student account.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Login Modal -->
    <div class="modal fade" id="adminModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content login-modal">
                <button type="button" class="btn-close login-close" data-bs-dismiss="modal"></button>
                <div class="row g-0">
                    <div class="col-md-6 login-section">
                        <h2 class="fw-bold mb-5">Admin Login</h2>
                        <form action="<?php echo $base_url; ?>login.php" method="POST">
                            <input type="hidden" name="role" value="admin">
                            <div class="mb-4">
                                <label class="form-label fs-5">Email Address</label>
                                <input type="email" name="email" class="form-control form-control-lg" placeholder="Enter your email" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fs-5">Password</label>
                                <input type="password" name="password" class="form-control form-control-lg" placeholder="Enter your password" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">Sign In</button>
                        </form>
                    </div>
                    <div class="col-md-6 register-section">
                        <div class="text-center w-100">
                            <h2 class="fw-bold mb-4">Administrator Access</h2>
                            <p class="text-secondary">Login to manage books, students and library activities.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>