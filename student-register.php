<?php
require_once __DIR__ . '/classes/Student.php';

$error = '';
$success = '';

$formData = [
    'name' => '',
    'email' => '',
    'mobile' => '',
    'roll_number' => '',
    'department' => '',
    'semester' => '',
    'address' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formData as $field => $value) {
        $formData[$field] = trim($_POST[$field] ?? '');
    }

    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $semester = filter_var($formData['semester'], FILTER_VALIDATE_INT);

    // Normalize a phone number by removing spaces and hyphens.
    $mobile = preg_replace('/[\s-]/', '', $formData['mobile']);

    if (
        $formData['name'] === '' ||
        $formData['email'] === '' ||
        $mobile === '' ||
        $formData['roll_number'] === '' ||
        $formData['department'] === '' ||
        $formData['semester'] === '' ||
        $formData['address'] === '' ||
        $password === '' ||
        $confirmPassword === ''
    ) {
        $error = 'Please fill in all the fields.';
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!preg_match('/^\+?[0-9]{10,15}$/', $mobile)) {
        $error = 'Please enter a valid mobile number (10 to 15 digits).';
    } elseif ($semester === false || $semester < 1 || $semester > 8) {
        $error = 'Please select a valid semester.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must contain at least 8 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Password and confirm password do not match.';
    } else {
        try {
            $student = new Student();

            $registered = $student->register(
                $formData['name'],
                $formData['email'],
                $mobile,
                $password,
                $formData['roll_number'],
                $formData['department'],
                $semester,
                $formData['address']
            );

            if ($registered) {
                $success = 'Registration successful. You can now log in.';
                $formData = array_fill_keys(array_keys($formData), '');
            } else {
                $error = 'This email address or roll number is already registered.';
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $error = 'Registration could not be completed. Please try again.';
        }
    }
}

include_once __DIR__ . '/includes/header.php';
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h2 class="fw-bold text-center mb-2">Student Registration</h2>
                    <p class="text-secondary text-center mb-4">
                        Create your ABC Library student account.
                    </p>

                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($success !== ''): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
                            <a href="index.php" class="alert-link">Go to login</a>
                        </div>
                    <?php endif; ?>

                    <form action="student-register.php" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name"
                                       value="<?php echo htmlspecialchars($formData['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                       maxlength="100" required>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email"
                                       value="<?php echo htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8'); ?>"
                                       maxlength="100" required>
                            </div>

                            <div class="col-md-6">
                                <label for="mobile" class="form-label">Mobile Number</label>
                                <input type="tel" class="form-control" id="mobile" name="mobile"
                                       value="<?php echo htmlspecialchars($formData['mobile'], ENT_QUOTES, 'UTF-8'); ?>"
                                       maxlength="15" required>
                            </div>

                            <div class="col-md-6">
                                <label for="roll_number" class="form-label">Roll Number</label>
                                <input type="text" class="form-control" id="roll_number" name="roll_number"
                                       value="<?php echo htmlspecialchars($formData['roll_number'], ENT_QUOTES, 'UTF-8'); ?>"
                                       maxlength="30" required>
                            </div>

                            <div class="col-md-6">
                                <label for="department" class="form-label">Department</label>
                                <input type="text" class="form-control" id="department" name="department"
                                       value="<?php echo htmlspecialchars($formData['department'], ENT_QUOTES, 'UTF-8'); ?>"
                                       maxlength="100" placeholder="e.g. MCA" required>
                            </div>

                            <div class="col-md-6">
                                <label for="semester" class="form-label">Semester</label>
                                <select class="form-select" id="semester" name="semester" required>
                                    <option value="">Select semester</option>
                                    <?php for ($i = 1; $i <= 8; $i++): ?>
                                        <option value="<?php echo $i; ?>"
                                            <?php echo ((string) $formData['semester'] === (string) $i) ? 'selected' : ''; ?>>
                                            Semester <?php echo $i; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control" id="address" name="address" rows="3"
                                          required><?php echo htmlspecialchars($formData['address'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password"
                                       minlength="8" autocomplete="new-password" required>
                            </div>

                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="confirm_password"
                                       name="confirm_password" minlength="8"
                                       autocomplete="new-password" required>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100 mt-2">
                                    Register
                                </button>
                            </div>
                        </div>
                    </form>

                    <p class="text-center text-secondary mt-4 mb-0">
                        Already registered? <a href="index.php">Go to login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include_once __DIR__ . '/includes/footer.php'; ?>
