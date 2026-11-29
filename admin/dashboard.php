<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin(); 

// Include the dynamic header
include_once __DIR__ . "/../includes/header.php";
?>

<div class="container py-5">
    <h2 class="fw-bold">Admin Dashboard</h2>
    <p class="text-secondary">Welcome to the library management control panel.</p>

    <div class="row mt-4">
        
        <!-- Manage Books Card -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm dashboard-card">
                <div class="card-body text-center">
                    <h1><i class="bi bi-book-half"></i></h1>
                    <h5 class="card-title">Manage Books</h5>
                    <p class="card-text">Add, edit, or remove books from the library.</p>
                    <div class="card-actions">
                        <a href="manage-books.php" class="btn btn-primary w-100">
                            View Books
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Issue Book Card -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm dashboard-card">
                <div class="card-body text-center">
                    <h1><i class="bi bi-bookmark-plus"></i></h1>
                    <h5 class="card-title">Issue Book</h5>
                    <p class="card-text">Assign available library books to registered students.</p>
                    <div class="card-actions">
                        <a href="issue-book.php" class="btn btn-primary w-100">
                            Issue Book
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Return Book Card -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm dashboard-card">
                <div class="card-body text-center">
                    <h1><i class="bi bi-reply-all"></i></h1>
                    <h5 class="card-title">Return Book</h5>
                    <p class="card-text">Process returned books and update library inventory.</p>
                    <div class="card-actions">
                        <a href="return-book.php" class="btn btn-primary w-100">
                            Return Book
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Issue History Card -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm dashboard-card">
                <div class="card-body text-center">
                    <h1><i class="bi bi-clock-history"></i></h1>
                    <h5 class="card-title">Issue History</h5>
                    <p class="card-text">View logs of all previously returned books.</p>
                    <div class="card-actions">
                        <a href="issue-history.php" class="btn btn-primary w-100">
                            View History
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Manage Students Card -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm dashboard-card">
                <div class="card-body text-center">
                    <h1><i class="bi bi-person-lines-fill"></i></h1>
                    <h5 class="card-title">Manage Students</h5>
                    <p class="card-text">View, edit, or remove registered student accounts.</p>
                    <div class="card-actions">
                        <a href="manage-students.php" class="btn btn-primary w-100">
                            View Students
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Student Card -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm dashboard-card">
                <div class="card-body text-center">
                    <h1><i class="bi bi-person-add"></i></h1>
                    <h5 class="card-title">Add Student</h5>
                    <p class="card-text">Register a new student account into the library system.</p>
                    <div class="card-actions">
                        <a href="add-student.php" class="btn btn-primary w-100">
                            Add Student
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Announcements Card -->
        <div class="mb-4">
            <div class="card shadow-sm dashboard-card">
                <div class="card-body text-center">
                    <h1><i class="bi bi-broadcast-pin"></i></h1>
                    <h5 class="card-title">Announcements</h5>
                    <p class="card-text">Post and manage library announcements.</p>
                    <div class="card-actions">
                        <a href="announcements.php" class="btn btn-primary w-100">
                            Manage Announcements
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php
// Include the dynamic footer
include_once __DIR__ . "/../includes/footer.php";
?>