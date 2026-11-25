<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin();

require_once __DIR__ . "/../classes/Student.php";

$studentObj = new Student();
$keyword = trim($_GET['keyword'] ?? '');
$students = $studentObj->displayStudents($keyword);

// Helper function to keep the HTML clean
function e($value){
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h2 class="fw-bold mb-0">Manage Students</h2>
    </div>

    <!--Student Delete Alert Messages -->
    <?php if (isset($_GET['message']) && $_GET['message'] === 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            Student deleted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif (isset($_GET['message']) && $_GET['message'] === 'not_deleted'): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            This student cannot be deleted because issue records exist.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Search Form -->
    <form method="GET" class="mb-4">
        <div class="input-group shadow-sm">
            <input
                type="search"
                name="keyword"
                class="form-control"
                placeholder="Search by name, email or roll number..."
                value="<?= e($keyword) ?>"
            >
            <button type="submit" class="btn btn-primary">
                Search
            </button>
            <?php if ($keyword !== ''): ?>
                <a href="manage-students.php" class="btn btn-outline-secondary">Clear</a>
            <?php endif; ?>
        </div>
    </form>

    <!-- Data Table inside a Card -->
    <div class="shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Roll Number</th>
                            <th>Department</th>
                            <th>Semester</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($students)): ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?= e($student['id']) ?></td>
                                    <td class="fw-semibold"><?= e($student['name']) ?></td>
                                    <td><?= e($student['email']) ?></td>
                                    <td><?= e($student['mobile']) ?></td>
                                    <td><?= e($student['roll_number']) ?></td>
                                    <td><?= e($student['department']) ?></td>
                                    <td><?= e($student['semester']) ?></td>
                                    <td class="text-center text-nowrap">
                                        <a href="view-student.php?id=<?= e($student['id']) ?>" class="btn btn-info btn-sm me-1 text-white">
                                            View
                                        </a>
                                        <a href="edit-student.php?id=<?= e($student['id']) ?>" class="btn btn-warning btn-sm me-1">
                                            Edit
                                        </a>
                                        <form action="delete-student.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this student?');" class="d-inline">
                                            <input type="hidden" name="id" value="<?= e($student['id']) ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <!-- Updated colspan to 8 to match the headers -->
                                <td colspan="8" class="text-center py-4 text-muted">
                                    No students found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="add-student.php" class="btn btn-primary">
            Add New Student
        </a>
        <a href="dashboard.php" class="btn btn-outline-secondary">
            Back to Dashboard
        </a>
    </div>

</main>

<?php
include_once __DIR__ . "/../includes/footer.php";
?>