<?php
// login.php - Member 1: User Login
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

if (is_logged_in()) {
    $user = current_user();
    if ($user['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: student/dashboard.php");
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Please enter both Username/Matric No and Password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && verify_user_password($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['matric_no'] = $user['matric_no'];
            $_SESSION['email'] = $user['email'];

            set_flash('success', 'Welcome back, ' . $user['full_name'] . '!');

            if ($user['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: student/dashboard.php");
            }
            exit();
        } else {
            $error = 'Invalid Username or Password. Please try again.';
        }
    }
}

$pageTitle = 'User Login';
require_once __DIR__ . '/includes/header.php';
?>

<div style="max-width: 480px; margin: 2.5rem auto;">
    <div class="card" style="box-shadow: var(--shadow-lg);">
        <div style="text-align: center; margin-bottom: 1.5rem;">
            <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">🎓</div>
            <h2 style="color: var(--primary); font-size: 1.5rem; margin-bottom: 0.25rem;">Student Academic Review</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Sign in to manage and review academic requests</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" style="margin-bottom: 1.25rem;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label class="form-label" for="username">Username or Matric Number</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="e.g. D20231106337 or admin" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.75rem; font-size: 1rem; margin-top: 0.5rem;">
                Sign In
            </button>
        </form>

        <div style="margin-top: 1.75rem; padding-top: 1.25rem; border-top: 1px dashed var(--border);">
            <p style="font-size: 0.82rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem; text-transform: uppercase;">
                ⚡ Quick Demo Accounts (Click to Fill):
            </p>
            <div style="display: flex; flex-direction: column; gap: 0.4rem;">
                <button type="button" class="btn btn-secondary btn-sm" style="text-align: left; justify-content: space-between;" onclick="quickFill('D20231106337', 'password123')">
                    <span><strong>Student:</strong> Wong Chun Liang (D20231106337)</span>
                    <span class="badge badge-role">Student</span>
                </button>
                <button type="button" class="btn btn-secondary btn-sm" style="text-align: left; justify-content: space-between;" onclick="quickFill('admin', 'admin123')">
                    <span><strong>Administrator:</strong> Review Board Admin</span>
                    <span class="badge badge-role" style="background:#fef3c7; color:#92400e;">Admin</span>
                </button>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
