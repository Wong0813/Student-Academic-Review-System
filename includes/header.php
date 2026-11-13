<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/auth.php';

$user = current_user();

// Determine base URL relative path
$isSubDir = (basename(dirname($_SERVER['SCRIPT_FILENAME'])) === 'student' || basename(dirname($_SERVER['SCRIPT_FILENAME'])) === 'admin');
$baseUrl = $isSubDir ? '../' : './';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : ''; ?>Student Academic Review System (SARS)</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="nav-container">
            <a href="<?php echo $baseUrl; ?>index.php" class="nav-brand">
                <span>🎓</span>
                <span>Student Academic Review System</span>
            </a>
            
            <nav>
                <ul class="nav-links">
                    <?php if ($user): ?>
                        <?php if ($user['role'] === 'student'): ?>
                            <li><a href="<?php echo $baseUrl; ?>student/dashboard.php" class="nav-link">Dashboard</a></li>
                            <li><a href="<?php echo $baseUrl; ?>student/submit_request.php" class="nav-link">Submit Request</a></li>
                            <li><a href="<?php echo $baseUrl; ?>student/view_requests.php" class="nav-link">My Requests</a></li>
                        <?php elseif ($user['role'] === 'admin'): ?>
                            <li><a href="<?php echo $baseUrl; ?>admin/dashboard.php" class="nav-link">Admin Dashboard</a></li>
                            <li><a href="<?php echo $baseUrl; ?>admin/review_requests.php" class="nav-link">Review & Decisions</a></li>
                        <?php endif; ?>
                        
                        <li>
                            <span class="user-badge">
                                <strong><?php echo htmlspecialchars($user['full_name']); ?></strong> 
                                (<?php echo ucfirst(htmlspecialchars($user['role'])); ?>)
                            </span>
                        </li>
                        <li><a href="<?php echo $baseUrl; ?>logout.php" class="btn btn-secondary btn-sm" style="color: #fff; background: rgba(255,255,255,0.25);">Logout</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo $baseUrl; ?>login.php" class="nav-link">Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <?php
        $flash = get_flash();
        if ($flash):
        ?>
            <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?>">
                <span><?php echo htmlspecialchars($flash['message']); ?></span>
            </div>
        <?php endif; ?>
