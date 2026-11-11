<?php

require_once __DIR__ . "/../includes/auth.php";
requireStudentLogin();

require_once __DIR__ . "/../classes/Book.php";

$bookObj = new Book();
$search = trim($_GET['search'] ?? '');
$books = $bookObj->displayBooks($search);

function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Books - ABC Library</title>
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
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Browse Books</h2>
            <p class="text-secondary mb-0">Explore the books available in the library.</p>
        </div>
    </div>

    <form method="GET" action="" class="mb-4">
        <div class="input-group">
            <input
                type="search"
                name="search"
                class="form-control"
                placeholder="Search by title, author, ISBN or category"
                value="<?= e($search) ?>"
            >
            <button class="btn btn-primary" type="submit">Search</button>
            <?php if ($search !== '') { ?>
                <a href="browse-books.php" class="btn btn-outline-secondary">Clear</a>
            <?php } ?>
        </div>
    </form>

    <div class="row g-4">
        <?php if (!empty($books)) { ?>
            <?php foreach ($books as $book) { ?>
                <?php
                    $available = (int)$book['available_quantity'];
                    $coverPath = trim((string)($book['cover_img'] ?? ''));
                ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="card h-100 shadow-sm">
                        <?php if ($coverPath !== '') { ?>
                            <img
                                src="../<?= e(ltrim($coverPath, '/')) ?>"
                                class="card-img-top"
                                alt="<?= e($book['title']) ?> cover"
                                style="height: 230px; object-fit: contain; padding: 12px;"
                            >
                        <?php } else { ?>
                            <div class="bg-light d-flex justify-content-center align-items-center text-secondary"
                                 style="height: 230px;">
                                No cover available
                            </div>
                        <?php } ?>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= e($book['title']) ?></h5>
                            <p class="text-secondary mb-1">Author: <?= e($book['author'] ?: 'N/A') ?></p>
                            <p class="text-secondary mb-2">Category: <?= e($book['category'] ?: 'N/A') ?></p>
                            <p class="mb-2">Available copies: <strong><?= $available ?></strong></p>
                            <div class="mt-auto">
                                <?php if ($available > 0) { ?>
                                    <span class="badge bg-success">Available</span>
                                <?php } else { ?>
                                    <span class="badge bg-danger">Currently unavailable</span>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="col-12">
                <div class="alert alert-light border text-center mb-0">
                    No books found. Try another search term.
                </div>
            </div>
        <?php } ?>
    </div>
</main>

<script src="../bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>
