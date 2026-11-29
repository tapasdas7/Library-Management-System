<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/classes/Announcement.php";

$announcementObj = new Announcement();
$announcements = $announcementObj->getAnnouncements();

include_once __DIR__ . "/includes/header.php";

if (isset($_SESSION['login_error'])) { ?>
    <div class="toast-container position-fixed bottom-0 end-0 p-3 mt-5">
        <div id="loginToast" class="toast align-items-center text-bg-danger border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <?php echo $_SESSION['login_error']; ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let toast = new bootstrap.Toast(document.getElementById("loginToast"), {
                delay: 3000
            });
            toast.show();
        });
    </script>
    <?php
    unset($_SESSION['login_error']);
}
?>

<div class="hero d-flex align-items-center">
    <div class="container">

        <!-- CONDITIONALLY SHOW THIS ALERT -->
        <?php if (isset($_GET['login_required'])) { ?>
            <div class="alert alert-warning alert-dismissible fade show mt-4 w-50" role="alert">
                <strong>Login Required!</strong> Please log in to explore the library books.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php } ?>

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
                <!-- EXPLORE BUTTON -->
                <?php if (!isset($_SESSION['user_id'])) { ?>
                    <a href="index.php?login_required=1" class="btn btn-primary rounded-pill px-4 py-3">
                        Explore Books
                    </a>
                <?php } elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'student') { ?>
                    <a href="student/browse-books.php" class="btn btn-primary rounded-pill px-4 py-3">
                        Explore Books
                    </a>
                <?php } elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') { ?>
                    <a href="admin/manage-books.php" class="btn btn-primary rounded-pill px-4 py-3">
                        Explore Books
                    </a>
                <?php } ?>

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
        <?php if (count($announcements) > 0) { ?>
            <?php foreach ($announcements as $announcement) { ?>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-2">
                            <?php echo $announcement['title']; ?>
                        </h5>
                        <p class="card-text text-secondary">
                            <?php echo nl2br($announcement['message']); ?>
                        </p>
                        <small class="text-muted">
                            <i class="bi bi-calendar3 me-1"></i>
                            <?php echo date("F d, Y", strtotime($announcement['created_at'])); ?>
                        </small>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="alert alert-info">
                No announcements available at the moment.
            </div>
        <?php } ?>
    </div>
</section>

<?php
include_once __DIR__ . "/includes/footer.php";
?>