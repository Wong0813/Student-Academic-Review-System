<?php
// logout.php - Member 1: User Logout
require_once __DIR__ . '/config/auth.php';

// Unset all session variables
$_SESSION = [];

// Destroy the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Start fresh session to store flash message
session_start();
set_flash('info', 'You have been successfully logged out.');
header("Location: login.php");
exit();
