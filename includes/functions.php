<?php
/**
 * General Application Helper Functions
 */

if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit('Access denied.');
}

require_once __DIR__ . '/../config/env.php';

/**
 * Escapes HTML special characters to prevent XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Builds an application URL using APP_URL/BASE_URL when configured,
 * or auto-detecting from SCRIPT_NAME for Laragon and standard web roots.
 */
function base_url(string $path = ''): string
{
    $cleanPath = ltrim($path, '/');
    $configuredUrl = env_value('APP_URL') ?? env_value('BASE_URL');

    if ($configuredUrl !== null && $configuredUrl !== '') {
        $base = rtrim($configuredUrl, '/');
        return $cleanPath === '' ? $base . '/' : $base . '/' . $cleanPath;
    }

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $dir = dirname($scriptName);

    if (preg_match('#/(student|admin)$#', $dir)) {
        $dir = dirname($dir);
    }

    $dir = rtrim($dir, '/');

    if ($cleanPath === '') {
        return $dir === '' ? '/' : $dir . '/';
    }

    return $dir . '/' . $cleanPath;
}

/**
 * Redirects to an application-relative path and exits immediately.
 */
function redirect(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}

/**
 * Stores a one-time flash message in the session.
 *
 * @param string $type Bootstrap alert type: success, danger, warning, info
 */
function set_flash(string $type, string $message): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Retrieves and clears the current flash message, if any.
 */
function get_flash(): ?array
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Trims and normalizes a string input.
 */
function clean_input(?string $value): string
{
    return trim((string) ($value ?? ''));
}

/**
 * Returns 'active' if the current script path ends with the given route.
 */
function nav_active(string $route): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    return str_ends_with($script, '/' . ltrim($route, '/')) ? 'active fw-semibold' : '';
}

/**
 * Returns the standard list of academic review categories.
 *
 * @return string[]
 */
function get_review_categories(): array
{
    return [
        'Academic Record Review',
        'Examination Result Review',
        'Grade Appeal',
        'Academic Administrative Decision',
        'Other',
    ];
}

/**
 * Returns the Bootstrap badge CSS class for a request status.
 */
function status_badge_class(string $status): string
{
    return match ($status) {
        'Approved' => 'bg-success',
        'Rejected' => 'bg-danger',
        default    => 'bg-warning text-dark',
    };
}

/**
 * Generates a unique, human-readable request code (e.g. REQ-2026-A1B2C3).
 */
function generate_request_code(PDO $pdo): string
{
    $year = date('Y');
    $stmt = $pdo->prepare('SELECT 1 FROM review_requests WHERE request_code = ? LIMIT 1');

    do {
        $random = strtoupper(bin2hex(random_bytes(3)));
        $code = "REQ-{$year}-{$random}";
        $stmt->execute([$code]);
    } while ($stmt->fetch());

    return $code;
}

/**
 * Validates academic review request form input (shared by submit & edit).
 *
 * @return array{
 *   errors: string[],
 *   subject: string,
 *   reference_code: string,
 *   selected_category: string,
 *   other_category: string,
 *   final_category: string,
 *   justification: string
 * }
 */
function validate_review_request_input(array $input): array
{
    $categories       = get_review_categories();
    $subject          = clean_input($input['subject'] ?? '');
    $referenceCode    = clean_input($input['reference_code'] ?? '');
    $selectedCategory = clean_input($input['review_category'] ?? '');
    $otherCategory    = clean_input($input['other_category'] ?? '');
    $justification    = clean_input($input['justification'] ?? '');
    $errors           = [];

    if ($subject === '' || mb_strlen($subject) < 3 || mb_strlen($subject) > 150) {
        $errors[] = 'Subject Name must be between 3 and 150 characters.';
    }

    if ($referenceCode === '' || mb_strlen($referenceCode) < 2 || mb_strlen($referenceCode) > 50) {
        $errors[] = 'Reference Code must be between 2 and 50 characters.';
    } elseif (!preg_match('/^[A-Za-z0-9\-\/_.\s]+$/', $referenceCode)) {
        $errors[] = 'Reference Code may only contain letters, numbers, spaces, hyphens, slashes, underscores, and dots.';
    }

    if ($selectedCategory === '' || !in_array($selectedCategory, $categories, true)) {
        $errors[] = 'Please select a valid Review Category.';
    }

    $finalCategory = $selectedCategory;
    if ($selectedCategory === 'Other') {
        if ($otherCategory === '' || mb_strlen($otherCategory) < 3 || mb_strlen($otherCategory) > 80) {
            $errors[] = 'Please specify your category explanation (3 to 80 characters) when selecting "Other".';
        } else {
            $finalCategory = 'Other: ' . $otherCategory;
        }
    }

    if ($justification === '' || mb_strlen($justification) < 20 || mb_strlen($justification) > 2000) {
        $errors[] = 'Justification must be between 20 and 2,000 characters.';
    }

    return [
        'errors'            => $errors,
        'subject'           => $subject,
        'reference_code'    => $referenceCode,
        'selected_category' => $selectedCategory,
        'other_category'    => $otherCategory,
        'final_category'    => $finalCategory,
        'justification'     => $justification,
    ];
}

/**
 * Splits a stored review_category into dropdown value and optional "Other" text.
 *
 * @return array{selected_category: string, other_category: string}
 */
function parse_review_category(string $storedCategory): array
{
    if (str_starts_with($storedCategory, 'Other: ')) {
        return [
            'selected_category' => 'Other',
            'other_category'    => substr($storedCategory, 7),
        ];
    }

    return [
        'selected_category' => $storedCategory,
        'other_category'    => '',
    ];
}

