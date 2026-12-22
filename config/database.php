<?php
/**
 * Database Configuration & PDO Connection
 *
 * Reads credentials from environment variables / .env (via config/env.php),
 * falling back to Laragon local defaults when running in local mode.
 */

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Access denied.');
}

require_once __DIR__ . '/env.php';

define('DB_HOST', env_value('DB_HOST', '127.0.0.1'));
define('DB_PORT', env_value('DB_PORT', '3306'));
define('DB_NAME', env_value('DB_NAME', 'student_academic_review'));
define('DB_USER', env_value('DB_USER', 'root'));
define('DB_PASS', env_value('DB_PASS', '') ?? '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Returns a shared PDO instance for the application.
 *
 * @return PDO
 */
function getPDO(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log('Database connection failed: ' . $e->getMessage());
            http_response_code(500);
            if (is_production()) {
                exit('Service temporarily unavailable. Please try again later.');
            }
            exit('Database connection error. Please ensure MySQL is running and the database has been imported.');
        }
    }

    return $pdo;
}
