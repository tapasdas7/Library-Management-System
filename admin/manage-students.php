<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin();

require_once __DIR__ . "/../classes/Student.php";

$studentObj = new Student();
$keyword = "";

if (isset($_GET['keyword'])) {
    $keyword = $_GET['keyword'];
}

$students = $studentObj->displayStudents($keyword);

include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <h2 class="fw-bold mb-0">Manage Students</h2>
    </div>
    <?php if (isset($_GET['message']) && $_GET['message'] == "deleted") { ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            Student deleted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } else if (isset($_GET['message']) && $_GET['message'] == "not_deleted") { ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            This student cannot be deleted because issue records exist.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>
    <form method="GET" class="mb-4">
        <div class="input-group shadow-sm">
            <input type="search" name="keyword" class="form-control" placeholder="Search by name, email or roll number..." value="<?php echo $keyword; ?>">
            <button type="submit" class="btn btn-primary">
                Search
            </button>
            <?php if ($keyword != "") { ?>
                <a href="manage-students.php" class="btn btn-outline-secondary">Clear</a>
            <?php } ?>
        </div>
    </form>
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
                        <?php if (count($students) > 0) { ?>
                            <?php foreach ($students as $student) { ?>
                                <tr>
                                    <td><?php echo $student['id']; ?></td>
                                    <td class="fw-semibold"><?php echo $student['name']; ?></td>
                                    <td><?php echo $student['email']; ?></td>
                                    <td><?php echo $student['mobile']; ?></td>
                                    <td><?php echo $student['roll_number']; ?></td>
                                    <td><?php echo $student['department']; ?></td>
                                    <td><?php echo $student['semester']; ?></td>
                                    <td class="text-center text-nowrap">
                                        <a href="view-student.php?id=<?php echo $student['id']; ?>" class="btn btn-info btn-sm me-1 text-white">
                                            View
                                        </a>
                                        <a href="edit-student.php?id=<?php echo $student['id']; ?>" class="btn btn-warning btn-sm me-1">
                                            Edit
                                        </a>
                                        <form action="delete-student.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this student?');" class="d-inline">
                                            <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    No students found.
                                </td>
                            </tr>
                        <?php } ?>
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