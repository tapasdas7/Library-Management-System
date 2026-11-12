
<?php

require_once "../includes/auth.php";
requireAdminLogin();

require_once "../classes/Announcement.php";

$announcementObj = new Announcement();

$message = "";
$error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $action = $_POST["action"] ?? "";

    // Add announcement
    if ($action == "add") {

        $title = trim($_POST["title"] ?? "");
        $announcementMessage = trim($_POST["message"] ?? "");
        $adminId = $_SESSION["user_id"] ?? "";

        if (empty($title) || empty($announcementMessage)) {
            $error = "Please fill in all fields.";
        } elseif (!is_numeric($adminId)) {
            $error = "Invalid admin session.";
        } else {

            if ($announcementObj->addAnnouncement(
                $title,
                $announcementMessage,
                $adminId
            )) {
                $message = "Announcement added successfully!";
            } else {
                $error = "Unable to add announcement.";
            }
        }
    }

    // Delete announcement
    elseif ($action == "delete") {

        $announcementId = $_POST["announcement_id"] ?? "";

        if (is_numeric($announcementId) && $announcementId > 0) {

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

// Retrieve all announcements
$announcements = $announcementObj->getAnnouncements();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Announcements - ABC Library</title>

    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">

    <h2 class="mb-4">Manage Announcements</h2>

    <?php if (!empty($message)) { ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <?php if (!empty($error)) { ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>


    <!-- Add Announcement Form -->

    <div class="card shadow-sm mb-5">

        <div class="card-header">
            <h5 class="mb-0">Add New Announcement</h5>
        </div>

        <div class="card-body">

            <form method="POST" action="">

                <input type="hidden" name="action" value="add">

                <div class="mb-3">
                    <label class="form-label">Announcement Title</label>

                    <input type="text"
                           name="title"
                           class="form-control"
                           placeholder="Enter announcement title"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Announcement Message</label>

                    <textarea name="message"
                              class="form-control"
                              rows="4"
                              placeholder="Write announcement message"
                              required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Publish Announcement
                </button>

            </form>

        </div>
    </div>


    <!-- Previously Published Announcements -->

    <h4 class="mb-3">Previously Published Announcements</h4>

    <?php if (count($announcements) > 0) { ?>

        <?php foreach ($announcements as $announcement) { ?>

            <div class="card shadow-sm mb-3">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start">

                        <div>

                            <h5 class="card-title">
                                <?php echo htmlspecialchars($announcement['title']); ?>
                            </h5>

                            <p class="card-text">
                                <?php echo nl2br(htmlspecialchars($announcement['message'])); ?>
                            </p>

                            <small class="text-muted">
                                Published by:
                                <?php echo htmlspecialchars($announcement['admin_name']); ?>
                                <br>

                                Date:
                                <?php echo date(
                                    "F d, Y",
                                    strtotime($announcement['created_at'])
                                ); ?>
                            </small>

                        </div>

                        <form method="POST" action=""
                              onsubmit="return confirm('Are you sure you want to delete this announcement?');">

                            <input type="hidden" name="action" value="delete">

                            <input type="hidden"
                                   name="announcement_id"
                                   value="<?php echo $announcement['id']; ?>">

                            <button type="submit"
                                    class="btn btn-danger btn-sm">
                                Delete
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="alert alert-info">
            No announcements published yet.
        </div>

    <?php } ?>


    <a href="dashboard.php" class="btn btn-secondary mt-3">
        Back to Dashboard
    </a>

</div>

<script src="../bootstrap/bootstrap.bundle.min.js"></script>

</body>
</html>
