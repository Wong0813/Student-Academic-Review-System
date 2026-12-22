<?php
/**
 * Student Registration Page
 */

define('APP_RUNNING', true);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';

if (is_logged_in()) {
    redirect_to_dashboard();
}

$errors = [];
$fullName = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid security token. Please refresh the page and try again.';
    } else {
        $fullName        = clean_input($_POST['full_name'] ?? '');
        $email           = clean_input($_POST['email'] ?? '');
        $password        = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($fullName === '' || mb_strlen($fullName) < 2 || mb_strlen($fullName) > 100) {
            $errors[] = 'Full name must be between 2 and 100 characters.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }
        if ($password !== $confirmPassword) {
            $errors[] = 'Passwords do not match.';
        }

        if (empty($errors)) {
            try {
                $pdo = getPDO();

                $checkStmt = $pdo->prepare('SELECT user_id FROM users WHERE email = ? LIMIT 1');
                $checkStmt->execute([$email]);

                if ($checkStmt->fetch()) {
                    $errors[] = 'An account with this email address already exists.';
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $insertStmt = $pdo->prepare(
                        'INSERT INTO users (full_name, email, password, role, account_status) VALUES (?, ?, ?, ?, ?)'
                    );
                    $insertStmt->execute([$fullName, $email, $hashedPassword, 'student', 'Pending']);

                    set_flash('info', 'Registration submitted! Your student account is pending administrator approval before you can log in.');
                    redirect('login.php');
                }
            } catch (PDOException $e) {
                error_log('Registration failed: ' . $e->getMessage());
                $errors[] = 'A database error occurred during registration. Please try again.';
            }
        }
    }
}

$pageTitle = 'Student Registration';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card auth-card shadow-sm">
    <div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="stat-icon bg-university text-warning mx-auto mb-3">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <h1 class="h4 fw-bold mb-1">Student Registration</h1>
            <p class="text-muted small mb-0">Create an account to submit academic review requests</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0 ps-3">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= e(base_url('register.php')) ?>" method="POST" class="needs-validation" novalidate>
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="full_name" class="form-label fw-medium">Full Name</label>
                <input
                    type="text"
                    class="form-control"
                    id="full_name"
                    name="full_name"
                    value="<?= e($fullName) ?>"
                    placeholder="e.g. Jordan Lee"
                    minlength="2"
                    maxlength="100"
                    required
                    autofocus
                >
                <div class="invalid-feedback">Please enter your full name (at least 2 characters).</div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-medium">University Email</label>
                <input
                    type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    value="<?= e($email) ?>"
                    placeholder="name@university.edu"
                    maxlength="150"
                    required
                >
                <div class="invalid-feedback">Please enter a valid email address.</div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-medium">Password</label>
                <input
                    type="password"
                    class="form-control"
                    id="password"
                    name="password"
                    placeholder="At least 8 characters"
                    minlength="8"
                    required
                >
                <div class="invalid-feedback">Password must be at least 8 characters long.</div>
            </div>

            <div class="mb-4">
                <label for="confirm_password" class="form-label fw-medium">Confirm Password</label>
                <input
                    type="password"
                    class="form-control"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Re-enter your password"
                    minlength="8"
                    required
                >
                <div class="invalid-feedback">Please confirm your password.</div>
            </div>

            <button type="submit" class="btn btn-university w-100 py-2 fw-semibold">
                <i class="bi bi-check-circle me-1"></i>Register Account
            </button>
        </form>

        <hr class="my-4">

        <p class="text-center small text-muted mb-0">
            Already have an account?
            <a href="<?= e(base_url('login.php')) ?>" class="fw-semibold text-decoration-none">Log in here</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
