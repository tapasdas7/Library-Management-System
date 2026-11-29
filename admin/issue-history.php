<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin();

require_once __DIR__ . "/../classes/Issue.php";

$issueObj = new Issue();
$historyList = $issueObj->getIssueHistory();

include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Issue History</h2>
        <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>
    <?php if (count($historyList) > 0) { ?>
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Book Title</th>
                                <th>Student Name</th>
                                <th>Roll Number</th>
                                <th>Issue Date</th>
                                <th>Return Date</th>
                                <th>Received By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($historyList as $row) { ?>
                                <tr>
                                    <td><?php echo $row['history_id']; ?></td>
                                    <td class="fw-semibold"><?php echo $row['book_title']; ?></td>
                                    <td><?php echo $row['student_name']; ?></td>
                                    <td><?php echo $row['roll_number']; ?></td>
                                    <td><?php echo $row['issue_date']; ?></td>
                                    <td><?php echo $row['return_date']; ?></td>
                                    <td><?php echo $row['received_by']; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="alert alert-info shadow-sm">
            No book return history found yet.
        </div>
    <?php } ?>
</main>

<?php
include_once __DIR__ . "/../includes/footer.php";
?>