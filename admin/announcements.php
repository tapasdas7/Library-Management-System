<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin();

require_once __DIR__ . "/../classes/Announcement.php";

$announcementObj = new Announcement();
$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST["action"];

    if ($action == "add") {
        $title = $_POST["title"];
        $announcementMessage = $_POST["message"];
        $adminId = $_SESSION["user_id"];

        if ($announcementObj->addAnnouncement($title, $announcementMessage, $adminId)) {
            $message = "Announcement added successfully!";
        } else {
            $error = "Unable to add announcement.";
        }
    } else if ($action == "delete") {
        $announcementId = $_POST["announcement_id"];

        if ($announcementId > 0) {
            if ($announcementObj->deleteAnnouncement($announcementId)) {
                $message = "Announcement deleted successfully!";
            } else {
                $error = "Unable to delete announcement.";
            }
        } else {
            $error = "Invalid announcement ID.";
        }
    }
}

$announcements = $announcementObj->getAnnouncements();

include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">
    <h2 class="fw-bold mb-4">Manage Announcements</h2>
    <?php if ($message != "") { ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>
    <?php if ($error != "") { ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>
    <div class="card shadow-sm mb-5 border-0">
        <div class="card-header bg-light">
            <h5 class="mb-0">Add New Announcement</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <input type="hidden" name="action" value="add">
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Announcement Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter announcement title" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Announcement Message</label>
                    <textarea name="message" class="form-control" rows="4" placeholder="Write announcement message" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    Publish Announcement
                </button>
            </form>
        </div>
    </div>
    <h4 class="fw-bold mb-3">Previously Published Announcements</h4>
    <?php if (count($announcements) > 0) { ?>
        <div class="d-grid gap-3">
            <?php foreach ($announcements as $announcement) { ?>
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <h5 class="card-title fw-bold mb-2">
                                    <?php echo $announcement['title']; ?>
                                </h5>
                                <p class="card-text text-secondary mb-3">
                                    <?php echo nl2br($announcement['message']); ?>
                                </p>
                                <small class="text-muted">
                                    Published by:
                                    <span class="fw-semibold"><?php echo $announcement['admin_name']; ?></span>
                                    <br>
                                    Date: <?php echo date("F d, Y", strtotime($announcement['created_at'])); ?>
                                </small>
                            </div>
                            <form method="POST" action="" onsubmit="return confirm('Are you sure you want to delete this announcement?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="announcement_id" value="<?php echo $announcement['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="alert alert-info shadow-sm">
            No announcements published yet.
        </div>
    <?php } ?>
    <div class="mt-4">
        <a href="dashboard.php" class="btn btn-outline-secondary">
            Back to Dashboard
        </a>
    </div>
</main>

<?php
include_once __DIR__ . "/../includes/footer.php";
?>