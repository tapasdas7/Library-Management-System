<?php
require_once __DIR__ . "/../includes/auth.php";
requireAdminLogin();

require_once __DIR__ . "/../classes/Student.php";

$studentObj = new Student();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid student ID.");
}

$student = $studentObj->getProfile($id);

if (!$student) {
    die("Student not found.");
}

function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Include the dynamic header
include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Student Details</h2>
            <p class="text-secondary mb-0">Registered information for this student.</p>
        </div>
        <a href="manage-students.php" class="btn btn-outline-secondary">
            Back to Students
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light">
            <h5 class="mb-0">Student Information</h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="text-secondary small">Full Name</div>
                    <div class="fw-semibold"><?= e($student['name']) ?></div>
                </div>
                <div class="col-md-6">
                    <div class="text-secondary small">Roll Number</div>
                    <div class="fw-semibold"><?= e($student['roll_number']) ?></div>
                </div>
                <div class="col-md-6">
                    <div class="text-secondary small">Email Address</div>
                    <div class="fw-semibold"><?= e($student['email']) ?></div>
                </div>
                <div class="col-md-6">
                    <div class="text-secondary small">Mobile Number</div>
                    <div class="fw-semibold"><?= e($student['mobile']) ?></div>
                </div>
                <div class="col-md-6">
                    <div class="text-secondary small">Department</div>
                    <div class="fw-semibold"><?= e($student['department']) ?></div>
                </div>
                <div class="col-md-6">
                    <div class="text-secondary small">Semester</div>
                    <div class="fw-semibold"><?= e($student['semester']) ?></div>
                </div>
                <div class="col-12">
                    <div class="text-secondary small">Address</div>
                    <div class="fw-semibold"><?= nl2br(e($student['address'])) ?></div>
                </div>
            </div>
        </div>
    </div>

</main>

<?php
// Include the dynamic footer
include_once __DIR__ . "/../includes/footer.php";
?>