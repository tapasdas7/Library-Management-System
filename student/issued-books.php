<?php

require_once __DIR__ . "/../includes/auth.php";
requireStudentLogin();

require_once __DIR__ . "/../classes/Issue.php";

$issueObj = new Issue();
$issuedBooks = $issueObj->getIssuedBooks((int)$_SESSION['user_id']);

function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$today = (new DateTimeImmutable('today', new DateTimeZone('Asia/Kolkata')))->format('Y-m-d');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Issued Books - ABC Library</title>
    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg px-3" style="background-color: #1e293b;" data-bs-theme="dark">
    <a href="dashboard.php" class="navbar-brand">ABC Library</a>
    <div class="ms-auto d-flex align-items-center gap-3">
        <a href="dashboard.php" class="text-white text-decoration-none">Dashboard</a>
        <a href="../logout.php" class="btn btn-light">Logout</a>
    </div>
</nav>

<main class="container py-5">
    <h2 class="fw-bold mb-1">My Issued Books</h2>
    <p class="text-secondary mb-4">Books currently issued to your account.</p>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Book</th>
                            <th>Author</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($issuedBooks)) { ?>
                            <?php foreach ($issuedBooks as $book) { ?>
                                <?php $isOverdue = $book['due_date'] < $today; ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php if (!empty($book['cover_img'])) { ?>
                                                <img
                                                    src="../<?= e(ltrim($book['cover_img'], '/')) ?>"
                                                    alt=""
                                                    style="width: 42px; height: 56px; object-fit: contain;"
                                                >
                                            <?php } ?>
                                            <div>
                                                <div class="fw-semibold"><?= e($book['title']) ?></div>
                                                <small class="text-secondary"><?= e($book['isbn']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= e($book['author'] ?: 'N/A') ?></td>
                                    <td><?= e($book['issue_date']) ?></td>
                                    <td><?= e($book['due_date']) ?></td>
                                    <td>
                                        <?php if ($isOverdue) { ?>
                                            <span class="badge bg-danger">Overdue</span>
                                        <?php } else { ?>
                                            <span class="badge bg-success">Issued</span>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <h6 class="mb-1">No currently issued books</h6>
                                    <p class="text-secondary mb-0">You do not have any active book issues.</p>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script src="../bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>
