<?php
/**
 * User Login Page (Students & Faculty Administrators)
 */

define('APP_RUNNING', true);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';

if (is_logged_in()) {
    redirect_to_dashboard();
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid security token. Please refresh the page and try again.';
    } else {
        $email = clean_input($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if ($password === '') {
            $errors[] = 'Please enter your password.';
        }

        if (empty($errors)) {
            try {
                $pdo = getPDO();
                $stmt = $pdo->prepare(
                    'SELECT user_id, full_name, email, password, role, account_status FROM users WHERE email = ? LIMIT 1'
                );
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    if ($user['role'] === 'student' && $user['account_status'] === 'Pending') {
                        $errors[] = 'Your student account is pending administrator approval. Please wait until an administrator approves your registration.';
                    } elseif ($user['role'] === 'student' && $user['account_status'] === 'Rejected') {
                        $errors[] = 'Your student registration was rejected by an administrator. Please contact the faculty office for assistance.';
                    } else {
                        login_user($user);
                        set_flash('success', 'Welcome back, ' . $user['full_name'] . '!');
                        redirect_to_dashboard();
                    }
                } else {
                    $errors[] = 'Invalid email address or password.';
                }
            } catch (PDOException $e) {
                error_log('Login failed: ' . $e->getMessage());
                $errors[] = 'A database error occurred while logging in. Please try again.';
            }
        }
    }
}

$pageTitle = 'Log In';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card auth-card shadow-sm">
    <div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="stat-icon bg-university text-warning mx-auto mb-3">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h1 class="h4 fw-bold mb-1">Portal Log In</h1>
            <p class="text-muted small mb-0">Sign in as a Student or Faculty Administrator</p>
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

        <form action="<?= e(base_url('login.php')) ?>" method="POST" class="needs-validation" novalidate>
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="email" class="form-label fw-medium">University Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="<?= e($email) ?>"
                        placeholder="name@university.edu"
                        required
                        autofocus
                    >
                    <div class="invalid-feedback">Please enter a valid email address.</div>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-medium">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-key"></i></span>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >
                    <div class="invalid-feedback">Please enter your password.</div>
                </div>
            </div>

            <button type="submit" class="btn btn-university w-100 py-2 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-1"></i>Log In
            </button>
        </form>

        <hr class="my-4">

        <p class="text-center small text-muted mb-3">
            New student?
            <a href="<?= e(base_url('register.php')) ?>" class="fw-semibold text-decoration-none">Create a student account</a>
        </p>

        <div class="bg-light border rounded p-3 small text-muted">
            <div class="fw-semibold text-dark mb-1"><i class="bi bi-info-circle me-1"></i>Seeded Test Accounts</div>
            <div><strong>Student:</strong> <code>student@university.edu</code> / <code>Student@123</code></div>
            <div><strong>Admin:</strong> <code>admin@university.edu</code> / <code>Admin@123</code></div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
