<?php
// index.php - Main entry point
require_once __DIR__ . '/config/auth.php';

if (is_logged_in()) {
    $user = current_user();
    if ($user['role'] === 'admin') {
        header("Location: admin/dashboard.php");
        exit();
    } else {
        header("Location: student/dashboard.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
