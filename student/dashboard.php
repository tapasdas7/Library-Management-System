<?php
require_once __DIR__ . "/../includes/auth.php";
requireStudentLogin();

include_once __DIR__ . "/../includes/header.php";
?>

<div class="container py-5">
    
    <h2>Student Dashboard</h2>
    <p class="text-secondary">Welcome to your library dashboard.</p>

    <div class="row mt-4">
        
        <!-- Browse Books Card -->
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h1><i class="bi bi-book-half"></i></h1>
                    <h5 class="card-title">Browse Books</h5>
                    <p class="card-text">Explore the library collection.</p>
                    <a href="browse-books.php" class="btn btn-primary w-100">
                        View Books
                    </a>
                </div>
            </div>
        </div>

        <!-- Issued Books Card -->
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h1><i class="bi bi-bag-check"></i></h1>
                    <h5 class="card-title">Issued Books</h5>
                    <p class="card-text">Check your currently issued books.</p>
                    <a href="issued-books.php" class="btn btn-primary w-100">
                        View Issued Books
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<?php
include_once __DIR__ . "/../includes/footer.php";
?>