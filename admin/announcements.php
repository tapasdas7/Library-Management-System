
<?php

require_once "../includes/auth.php";
requireAdminLogin();

require_once "../classes/Announcement.php";

$announcementObj = new Announcement();

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"] ?? "");
    $announcementMessage = trim($_POST["message"] ?? "");

    $adminId = $_SESSION["user_id"] ?? "";

    if (empty($title) || empty($announcementMessage)) {
        $error = "Please fill in all fields.";
    } elseif (!is_numeric($adminId)) {
        $error = "Admin session is invalid. Please log in again.";
    } else {

        if ($announcementObj->addAnnouncement(
            $title,
            $announcementMessage,
            $adminId
        )) {
            $message = "Announcement published successfully!";
        } else {
            $error = "Unable to publish announcement.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements - ABC Library</title>

    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">

    <h2 class="mb-4">Publish Announcement</h2>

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

    <div class="card p-4">

        <form method="POST" action="">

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
                          rows="5"
                          placeholder="Write your announcement here"
                          required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Publish Announcement
            </button>

            <a href="dashboard.php" class="btn btn-secondary">
                Back to Dashboard
            </a>

        </form>

    </div>

</div>

<script src="../bootstrap/bootstrap.bundle.min.js"></script>

</body>
</html>
