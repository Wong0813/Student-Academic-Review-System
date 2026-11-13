<?php
// ========================================================
// Student Academic Review System (SARS)
// Member 1: User Authentication & Access Control
// ========================================================

if (php_sapi_name() !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if a user is currently logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current logged in user array
 */
function current_user() {
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'full_name' => $_SESSION['full_name'],
        'role' => $_SESSION['role'],
        'matric_no' => $_SESSION['matric_no'] ?? '',
        'email' => $_SESSION['email'] ?? ''
    ];
}

/**
 * Require user to be logged in, otherwise redirect to login page
 */
function require_login($redirectUrl = '../login.php') {
    if (!is_logged_in()) {
        set_flash('danger', 'Please log in to access this page.');
        header("Location: $redirectUrl");
        exit();
    }
}

/**
 * Require specific role (e.g. 'student' or 'admin')
 */
function require_role($requiredRole, $redirectUrl = '../login.php') {
    require_login($redirectUrl);
    if ($_SESSION['role'] !== $requiredRole) {
        set_flash('danger', 'Unauthorized access! You do not have permission to view this page.');
        if ($_SESSION['role'] === 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../student/dashboard.php");
        }
        exit();
    }
}

/**
 * Set flash message to display on next request
 */
function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type, // 'success', 'danger', 'warning', 'info'
        'message' => $message
    ];
}

/**
 * Retrieve and clear flash message
 */
function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Verify user password (supports bcrypt hash and plaintext fallback)
 */
function verify_user_password($inputPassword, $storedPassword) {
    if (password_verify($inputPassword, $storedPassword)) {
        return true;
    }
    // Fallback for simple testing
    return ($inputPassword === $storedPassword);
}
