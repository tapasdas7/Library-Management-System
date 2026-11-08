<?php

session_start();

include_once __DIR__ . "/includes/header.php";

if (isset($_SESSION['login_error'])) {

    echo '<div class="container mt-3">
            <div class="alert alert-danger">' .
            htmlspecialchars($_SESSION['login_error']) .
         '</div>
          </div>';

    unset($_SESSION['login_error']);
}

?>

<?php
include_once __DIR__ ."/includes/header.php";
?>

<div class="hero d-flex align-items-center">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 col-md-7 text-white">

                <h1 class="fw-bold lh-sm mb-4">
                    Discover Knowledge<br>
                    Unlock <span class="text-warning">Possibilities.</span>
                </h1>

                <p class="fs-5 mb-4">
                    Explore a world of books, ideas and knowledge.
                    Your next great read is just a click away.
                </p>

                <a href="#" class="btn btn-primary rounded-pill px-4 py-3">
                    Explore Books
                </a>

            </div>
        </div>
    </div>
</div>


<section class="container py-5">

    <h3 class="fw-bold mb-4">
        <i class="bi bi-megaphone-fill text-primary me-2"></i>
        Announcements
    </h3>

    <div class="d-grid gap-3">

        <!-- Announcement 1 -->
        <div class="card shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="card-title mb-0">New Books Added</h5>
                    <span class="badge bg-success">New</span>
                </div>

                <p class="card-text text-secondary">
                    Explore our newly added collection of books.
                    Visit the library to check them out.
                </p>

                <small class="text-muted">
                    <i class="bi bi-calendar3 me-1"></i>
                    November 08, 2026
                </small>
            </div>
        </div>

        <!-- Announcement 2 -->
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="card-title mb-0">Book Return Reminder</h5>
                    <span class="badge bg-warning text-dark">Important</span>
                </div>

                <p class="card-text text-secondary">
                    Students are requested to return overdue books
                    as soon as possible.
                </p>

                <small class="text-muted">
                    <i class="bi bi-calendar3 me-1"></i>
                    November 07, 2026
                </small>
            </div>
        </div>
    </div>

</section>
<?php
include_once __DIR__ ."/includes/footer.php";
?>