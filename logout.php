<?php
/**
 * Logout Handler (POST + CSRF protected)
 */

define('APP_RUNNING', true);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('warning', 'Invalid logout request.');
    redirect('index.php');
}

logout_user();
start_secure_session();
set_flash('info', 'You have been logged out securely.');
redirect('login.php');
