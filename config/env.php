<?php
/**
 * Lightweight Environment Configuration Loader
 *
 * Reads configuration in priority order:
 * 1. Real server environment variables (getenv / $_ENV / $_SERVER)
 * 2. Optional .env file (checked one level above project root first, then project root)
 * 3. Provided fallback default
 */

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Access denied.');
}

/**
 * Loads key=value pairs from a .env file into an internal cache.
 *
 * @return array<string, string>
 */
function load_env_file_vars(): array
{
    static $vars = null;
    if ($vars !== null) {
        return $vars;
    }

    $vars = [];

    // Option A: PHP config array (recommended for InfinityFree File Manager where dotfiles are blocked)
    $phpConfigPath = __DIR__ . DIRECTORY_SEPARATOR . 'production.php';
    if (@is_file($phpConfigPath) && @is_readable($phpConfigPath)) {
        $loaded = require $phpConfigPath;
        if (is_array($loaded)) {
            foreach ($loaded as $key => $val) {
                $vars[(string) $key] = (string) $val;
            }
            return $vars;
        }
    }

    // Option B: .env file (outside web root first, then project root)
    $candidates = [
        dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env', // Outside public_html (recommended)
        dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env',    // Inside project root
    ];

    foreach ($candidates as $path) {
        if (!@is_file($path) || !@is_readable($path)) {
            continue;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            continue;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }

            $eqPos = strpos($trimmed, '=');
            if ($eqPos === false) {
                continue;
            }

            $key = trim(substr($trimmed, 0, $eqPos));
            $val = trim(substr($trimmed, $eqPos + 1));

            // Strip matching surrounding quotes
            if (
                (str_starts_with($val, '"') && str_ends_with($val, '"')) ||
                (str_starts_with($val, "'") && str_ends_with($val, "'"))
            ) {
                $val = substr($val, 1, -1);
            }

            if ($key !== '' && !array_key_exists($key, $vars)) {
                $vars[$key] = $val;
            }
        }
        break;
    }

    return $vars;
}

/**
 * Retrieves an environment variable with an optional default.
 */
function env_value(string $key, ?string $default = null): ?string
{
    $serverVal = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    if ($serverVal !== false && $serverVal !== null && $serverVal !== '') {
        return (string) $serverVal;
    }

    $fileVars = load_env_file_vars();
    if (array_key_exists($key, $fileVars) && $fileVars[$key] !== '') {
        return $fileVars[$key];
    }

    return $default;
}

/**
 * Returns true if the application is running in production mode.
 */
function is_production(): bool
{
    return strtolower((string) env_value('APP_ENV', 'local')) === 'production';
}

// Suppress raw PHP error output in production
if (is_production()) {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}
