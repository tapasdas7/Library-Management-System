<?php
require_once __DIR__ . "/../includes/auth.php";
requireStudentLogin();

require_once __DIR__ . "/../classes/Issue.php";

$issueObj = new Issue();
$issuedBooks = $issueObj->getIssuedBooks($_SESSION['user_id']);

date_default_timezone_set("Asia/Kolkata");
$today = date("Y-m-d");

include_once __DIR__ . "/../includes/header.php";
?>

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
                        <?php if (count($issuedBooks) > 0) { ?>
                            <?php foreach ($issuedBooks as $book) { ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php if ($book['cover_img'] != "") { ?>
                                                <img src="<?php echo $base_url . ltrim($book['cover_img'], '/'); ?>" alt="" style="width: 42px; height: 56px; object-fit: contain;">
                                            <?php } ?>
                                            <div>
                                                <div class="fw-semibold"><?php echo $book['title']; ?></div>
                                                <small class="text-secondary"><?php echo $book['isbn']; ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($book['author'] != "") {
                                            echo $book['author'];
                                        } else {
                                            echo "N/A";
                                        } ?>
                                    </td>
                                    <td><?php echo $book['issue_date']; ?></td>
                                    <td><?php echo $book['due_date']; ?></td>
                                    <td>
                                        <?php if ($book['due_date'] < $today) { ?>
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

<?php
include_once __DIR__ . "/../includes/footer.php";
?>