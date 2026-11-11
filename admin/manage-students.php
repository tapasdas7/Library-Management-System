
<?php
require_once "../includes/auth.php";
requireAdminLogin();

require_once "../classes/Student.php";

$studentObj = new Student();

$keyword = trim($_GET['keyword'] ?? '');

$students = $studentObj->displayStudents($keyword);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - ABC Library</title>
    <link rel="stylesheet" href="../bootstrap/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <h2>Manage Students</h2>

    <a href="add-student.php" class="btn btn-primary mb-3">
        Add New Student
    </a>

    <?php if (isset($_GET['message']) && $_GET['message'] === 'deleted'): ?>

        <div class="alert alert-success">
            Student deleted successfully!
        </div>

    <?php elseif (isset($_GET['message']) && $_GET['message'] === 'not_deleted'): ?>

        <div class="alert alert-danger">
            This student cannot be deleted because issue records exist.
        </div>

    <?php endif; ?>

    <form method="GET" class="mb-3">
        <div class="input-group">

            <input
                type="text"
                name="keyword"
                class="form-control"
                placeholder="Search by name, email or roll number..."
                value="<?php echo htmlspecialchars($keyword); ?>"
            >

            <button type="submit" class="btn btn-primary">
                Search
            </button>

            <!-- <a href="manage-students.php" class="btn btn-secondary">
                Reset
            </a> -->

        </div>
    </form>


    <table class="table table-bordered table-striped mt-3">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Roll Number</th>
                <th>Department</th>
                <th>Semester</th>
                <th>Action</th>

            </tr>
        </thead>

        <tbody>

            <?php if (!empty($students)): ?>

                <?php foreach ($students as $student): ?>

                    <tr>
                        <td><?php echo htmlspecialchars($student['id']); ?></td>
                        <td><?php echo htmlspecialchars($student['name']); ?></td>
                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                        <td><?php echo htmlspecialchars($student['mobile']); ?></td>
                        <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                        <td><?php echo htmlspecialchars($student['department']); ?></td>
                        <td><?php echo htmlspecialchars($student['semester']); ?></td>
                        <td>
                            <a href="view-student.php?id=<?php echo $student['id']; ?>"
                            class="btn btn-info btn-sm">
                                View
                            </a>
                            <a href="edit-student.php?id=<?php echo $student['id']; ?>"
                                    class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="delete-student.php" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this student?');"
                                class="d-inline">

                                <input type="hidden" name="id"
                                    value="<?php echo $student['id']; ?>">

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Delete
                                </button>

                            </form>
                        </td>


                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7" class="text-center">
                        No students found.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

    <a href="dashboard.php" class="btn btn-secondary">
        Back to Dashboard
    </a>

</div>

</body>
</html>
