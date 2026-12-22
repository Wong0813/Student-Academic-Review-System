<?php
/**
 * Application Entry Point
 */

define('APP_RUNNING', true);

require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect_to_dashboard();
}

redirect('login.php');
