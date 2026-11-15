<?php
require_once __DIR__ . "/../includes/auth.php";
requireStudentLogin();

require_once __DIR__ . "/../classes/Student.php";

$studentObj = new Student();
$student = $studentObj->getProfile((int)$_SESSION['user_id']);

if (!$student) {
    http_response_code(404);
    exit("Student record not found.");
}

function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

include_once __DIR__ . "/../includes/header.php";
?>

<main class="container py-5">
    <h2 class="fw-bold mb-1">My Profile</h2>
    <p class="text-secondary mb-4">View your registered information.</p>

    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h5 class="mb-0">Student Information</h5>
        </div>
        <div class="card-body">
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
include_once __DIR__ . "/../includes/footer.php";
?>