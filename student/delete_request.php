<?php
/**
 * Delete Pending Academic Review Request (Student Only, POST + CSRF)
 * Iteration 3: FR3
 */

define('APP_RUNNING', true);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role('student');
$user = current_user();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('danger', 'Invalid request method for deletion.');
    redirect('student/my_requests.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Invalid security token. Please refresh the page and try again.');
    redirect('student/my_requests.php');
}

$requestId = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
if (!$requestId || $requestId <= 0) {
    set_flash('danger', 'Invalid request identifier.');
    redirect('student/my_requests.php');
}

try {
    $pdo = getPDO();

    $checkStmt = $pdo->prepare(
        'SELECT request_id, request_code, status
         FROM review_requests
         WHERE request_id = ? AND student_id = ?
         LIMIT 1'
    );
    $checkStmt->execute([$requestId, $user['user_id']]);
    $request = $checkStmt->fetch();

    if (!$request) {
        set_flash('danger', 'Request not found or you do not have permission to delete it.');
        redirect('student/my_requests.php');
    }

    if ($request['status'] !== 'Pending') {
        set_flash('danger', 'Only Pending requests can be deleted. This request has already been ' . $request['status'] . '.');
        redirect('student/my_requests.php');
    }

    // Conditional delete: enforces ownership AND status = 'Pending' at the SQL level
    $deleteStmt = $pdo->prepare(
        'DELETE FROM review_requests
         WHERE request_id = ? AND student_id = ? AND status = ?'
    );
    $deleteStmt->execute([$requestId, $user['user_id'], 'Pending']);

    if ($deleteStmt->rowCount() === 0) {
        set_flash('danger', 'Unable to delete request. It may have already been reviewed or removed.');
    } else {
        set_flash('success', 'Request ' . $request['request_code'] . ' has been deleted.');
    }
} catch (PDOException $e) {
    error_log('Request deletion failed: ' . $e->getMessage());
    set_flash('danger', 'A database error occurred while deleting your request.');
}

redirect('student/my_requests.php');
