<?php
/**
 * Authentication & Role-Based Access Control (RBAC)
 */

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Access denied.');
}

require_once __DIR__ . '/functions.php';

/**
 * Checks whether an IPv4 address matches an IPv4 CIDR block.
 */
function ipv4_in_cidr(string $ip, string $cidr): bool
{
    if (!str_contains($cidr, '/')) {
        return $ip === $cidr;
    }

    [$subnet, $prefix] = explode('/', $cidr, 2);
    $prefixInt = filter_var($prefix, FILTER_VALIDATE_INT);
    if ($prefixInt === false || $prefixInt < 0 || $prefixInt > 32) {
        return false;
    }

    $ipLong = ip2long($ip);
    $subLong = ip2long($subnet);
    if ($ipLong === false || $subLong === false) {
        return false;
    }

    $mask = $prefixInt === 0 ? 0 : (~0 << (32 - $prefixInt));
    return ($ipLong & $mask) === ($subLong & $mask);
}

/**
 * Returns true only if REMOTE_ADDR matches a configured TRUSTED_PROXIES entry.
 */
function is_trusted_proxy(string $remoteAddr): bool
{
    $configured = trim((string) env_value('TRUSTED_PROXIES', ''));
    if ($configured === '' || $remoteAddr === '') {
        return false;
    }

    foreach (explode(',', $configured) as $entry) {
        $entry = trim($entry);
        if ($entry === '') {
            continue;
        }
        if (str_contains($entry, '/') && ipv4_in_cidr($remoteAddr, $entry)) {
            return true;
        }
        if ($remoteAddr === $entry) {
            return true;
        }
    }

    return false;
}

/**
 * Determines whether the current request arrived over HTTPS,
 * trusting X-Forwarded-Proto ONLY from configured trusted reverse proxies.
 */
function is_https_request(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }

    if (($_SERVER['SERVER_PORT'] ?? '') === '443') {
        return true;
    }

    $remoteAddr = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    if (is_trusted_proxy($remoteAddr)) {
        $forwardedProto = strtolower(trim((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')));
        // Handle comma-separated proxy chains (take the leftmost original client proto)
        $firstProto = trim(explode(',', $forwardedProto)[0]);
        if ($firstProto === 'https') {
            return true;
        }
    }

    return false;
}

/**
 * Starts a secure PHP session if not already active.
 */
function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = is_https_request();

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/**
 * Returns true if a user is currently logged in.
 */
function is_logged_in(): bool
{
    start_secure_session();
    return !empty($_SESSION['user_id']) && !empty($_SESSION['role']);
}

/**
 * Returns the currently authenticated user's session data, or null.
 */
function current_user(): ?array
{
    if (!is_logged_in()) {
        return null;
    }

    return [
        'user_id'   => (int) $_SESSION['user_id'],
        'full_name' => (string) ($_SESSION['full_name'] ?? ''),
        'email'     => (string) ($_SESSION['email'] ?? ''),
        'role'      => (string) $_SESSION['role'],
    ];
}

/**
 * Logs a user into the session and regenerates the session ID
 * to prevent session fixation attacks.
 */
function login_user(array $user): void
{
    start_secure_session();
    session_regenerate_id(true);

    $_SESSION['user_id']   = (int) $user['user_id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['email']     = $user['email'];
    $_SESSION['role']      = $user['role'];
}

/**
 * Redirects authenticated users to their role-specific dashboard.
 */
function redirect_to_dashboard(): never
{
    $user = current_user();
    if ($user && $user['role'] === 'admin') {
        redirect('admin/dashboard.php');
    }
    redirect('student/dashboard.php');
}

/**
 * Requires the visitor to be logged in; otherwise redirects to login.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('warning', 'Please log in to access that page.');
        redirect('login.php');
    }
}

/**
 * Requires the logged-in user to have a specific role ('student' or 'admin').
 * Redirects unauthorized roles to their own dashboard with an error message.
 */
function require_role(string $requiredRole): void
{
    require_login();

    $user = current_user();
    if ($user['role'] !== $requiredRole) {
        set_flash('danger', 'Access denied. You do not have permission to view that page.');
        redirect_to_dashboard();
    }
}

/**
 * Logs out the current user and destroys the session cleanly.
 */
function logout_user(): void
{
    start_secure_session();

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}
