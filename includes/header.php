<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Access denied.');
}

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/csrf.php';

$pageTitle = $pageTitle ?? 'Student Academic Review System';
$user = current_user();
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | University Academic Review</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(base_url('assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-university shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="<?= e(base_url('index.php')) ?>">
            <i class="bi bi-mortarboard-fill text-warning"></i>
            <span>Student Academic Review System</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <?php if ($user): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= e(nav_active($user['role'] === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php')) ?>" href="<?= e(base_url($user['role'] === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php')) ?>">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <?php if ($user['role'] === 'student'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= e(nav_active('student/submit_request.php')) ?>" href="<?= e(base_url('student/submit_request.php')) ?>">
                                <i class="bi bi-plus-circle me-1"></i>Submit Request
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= e(nav_active('student/my_requests.php')) ?>" href="<?= e(base_url('student/my_requests.php')) ?>">
                                <i class="bi bi-list-ul me-1"></i>My Requests
                            </a>
                        </li>
                    <?php elseif ($user['role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= e(nav_active('admin/manage_requests.php')) ?>" href="<?= e(base_url('admin/manage_requests.php')) ?>">
                                <i class="bi bi-clipboard-check me-1"></i>Manage Requests
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= e(nav_active('admin/manage_students.php')) ?>" href="<?= e(base_url('admin/manage_students.php')) ?>">
                                <i class="bi bi-people me-1"></i>Student Accounts
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="badge <?= $user['role'] === 'admin' ? 'bg-warning text-dark' : 'bg-info text-dark' ?> text-uppercase">
                                <?= e($user['role']) ?>
                            </span>
                            <span><?= e($user['full_name']) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li>
                                <span class="dropdown-item-text small text-muted">
                                    <?= e($user['email']) ?>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="<?= e(base_url('logout.php')) ?>" method="POST" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Log Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= e(base_url('login.php')) ?>">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Log In
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-warning btn-sm fw-semibold px-3 ms-lg-2" href="<?= e(base_url('register.php')) ?>">
                            <i class="bi bi-person-plus me-1"></i>Student Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1 py-4">
    <div class="container">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show shadow-sm" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
