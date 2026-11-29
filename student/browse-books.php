<?php
require_once __DIR__ . "/../includes/auth.php";
requireStudentLogin();

require_once __DIR__ . "/../classes/Book.php";

$bookObj = new Book();
$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$books = $bookObj->displayBooks($search);

include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Browse Books</h2>
            <p class="text-secondary mb-0">Explore the books available in the library.</p>
        </div>
    </div>
    <form method="GET" class="mb-4">
        <div class="input-group">
            <input type="search" name="search" class="form-control" placeholder="Search by title, author, ISBN or category" value="<?php echo $search; ?>">
            <button class="btn btn-primary" type="submit">Search</button>
            <?php if ($search != "") { ?>
                <a href="browse-books.php" class="btn btn-outline-secondary">Clear</a>
            <?php } ?>
        </div>
    </form>
    <div class="row g-4">
        <?php if (count($books) > 0) { ?>
            <?php foreach ($books as $book) {
                $available = $book['available_quantity'];
                $coverPath = $book['cover_img'];
            ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="card h-100 shadow-sm">
                        <?php if ($coverPath != "") { ?>
                            <img src="<?php echo $base_url . ltrim($coverPath, '/'); ?>" class="card-img-top" alt="<?php echo $book['title']; ?> cover" style="height: 230px; object-fit: contain; padding: 12px;">
                        <?php } else { ?>
                            <div class="bg-light d-flex justify-content-center align-items-center text-secondary" style="height: 230px;">
                                No cover available
                            </div>
                        <?php } ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo $book['title']; ?></h5>
                            <p class="text-secondary mb-1">
                                Author:
                                <?php if ($book['author'] != "") {
                                    echo $book['author'];
                                } else {
                                    echo "N/A";
                                } ?>
                            </p>
                            <p class="text-secondary mb-2">
                                Category:
                                <?php if ($book['category'] != "") {
                                    echo $book['category'];
                                } else {
                                    echo "N/A";
                                } ?>
                            </p>
                            <p class="mb-2">Available copies: <strong><?php echo $available; ?></strong></p>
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

<?php
include_once __DIR__ . "/../includes/footer.php";
?>