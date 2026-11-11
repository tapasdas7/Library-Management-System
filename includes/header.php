<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABC Library</title>
    <link rel="stylesheet" href="./bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg shadow-sm" style="background-color: #1e293b;" data-bs-theme="dark">
        <div class="container-fluid">

            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <img src="./assets/logo.jpeg" alt="Logo" width="50" height="40">
                ABC Library
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Manage student</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Manage Book</a>
                    </li>
                </ul>
                <!-- <select name="loguser" id="">
                    <option value="">Log in</option>
                    <option value="admin" >admin login</option>
                    <option value="student">student login</option>
                </select> -->


                <!-- <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                        Log in
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <button class="dropdown-item" data-bs-toggle="modal"
                                data-bs-target="#loginModal" data-role="student">
                                Student Login
                            </button>
                        </li>

                        <li>
                            <button class="dropdown-item" data-bs-toggle="modal"
                                data-bs-target="#loginModal" data-role="admin">
                                Admin Login
                            </button>
                        </li>
                    </ul>
                </div> -->

        <div class="dropdown">
            <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                Log in
            </button>

            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <button class="dropdown-item" data-bs-toggle="modal"
                        data-bs-target="#studentModal">
                        Student Login
                    </button>
                </li>

                <li>
                    <button class="dropdown-item" data-bs-toggle="modal"
                        data-bs-target="#adminModal">
                        Admin Login
                    </button>
                </li>
            </ul>
        </div>


                <!-- <button class="btn btn-light">Log in</button> -->
            </div>

        </div>
    </nav>



<!-- studnet modal -->



    <div class="modal fade" id="studentModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content login-modal">

            <button type="button" class="btn-close login-close"
                data-bs-dismiss="modal"></button>

            <div class="row g-0">

                <div class="col-md-6 login-section">

                    <h2 class="fw-bold mb-5">Student Login</h2>

                    <form action="login.php" method="POST">

                        <input type="hidden" name="role" value="student">

                        <div class="mb-4">
                            <label class="form-label fs-5">Email Address</label>
                            <input type="email" name="email"
                                class="form-control form-control-lg"
                                placeholder="Enter your email" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fs-5">Password</label>
                            <input type="password" name="password"
                                class="form-control form-control-lg"
                                placeholder="Enter your password" required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            Sign In
                        </button>

                    </form>
                </div>

                <div class="col-md-6 register-section">
                    <div class="text-center w-100">
                        <h2 class="fw-bold mb-4">Don't Have an Account?</h2>

                        <a href="student-register.php" class="btn btn-primary btn-lg w-100">
                            Register Here
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


<!-- admin modal -->



<div class="modal fade" id="adminModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content login-modal">

            <button type="button" class="btn-close login-close"
                data-bs-dismiss="modal"></button>

            <div class="row g-0">

                <div class="col-md-6 login-section">

                    <h2 class="fw-bold mb-5">Admin Login</h2>

                    <form action="login.php" method="POST">

                        <input type="hidden" name="role" value="admin">

                        <div class="mb-4">
                            <label class="form-label fs-5">Email Address</label>
                            <input type="email" name="email"
                                class="form-control form-control-lg"
                                placeholder="Enter your email" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fs-5">Password</label>
                            <input type="password" name="password"
                                class="form-control form-control-lg"
                                placeholder="Enter your password" required>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            Sign In
                        </button>

                    </form>
                </div>

                <div class="col-md-6 register-section">
                    <div class="text-center w-100">
                        <h2 class="fw-bold mb-4">Administrator Access</h2>

                        <p class="text-secondary">
                            Login to manage books, students and library activities.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>



    <script>

    </script>




