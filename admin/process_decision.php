<?php
/**
 * Process Administrator Decision (Admin Only, POST + CSRF + Transaction)
 * Iteration 4: Approve or Reject a Pending academic review request.
 */

define('APP_RUNNING', true);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role('admin');
$user = current_user();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('danger', 'Invalid request method for processing a decision.');
    redirect('admin/manage_requests.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Invalid security token. Please refresh the page and try again.');
    redirect('admin/manage_requests.php');
}

$requestId = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
if (!$requestId || $requestId <= 0) {
    set_flash('danger', 'Invalid request identifier.');
    redirect('admin/manage_requests.php');
}

$decision = clean_input($_POST['decision'] ?? '');
$remarks  = clean_input($_POST['remarks'] ?? '');

if (!in_array($decision, ['Approved', 'Rejected'], true)) {
    set_flash('danger', 'Invalid decision value. Please choose Approve or Reject.');
    redirect('admin/view_request.php?id=' . $requestId);
}

if ($remarks === '' || mb_strlen($remarks) < 5 || mb_strlen($remarks) > 1000) {
    set_flash('danger', 'Decision remarks must be between 5 and 1,000 characters.');
    redirect('admin/view_request.php?id=' . $requestId);
}

$pdo = getPDO();

try {
    $pdo->beginTransaction();

    // Lock the row to prevent concurrent duplicate decisions
    $lockStmt = $pdo->prepare(
        'SELECT request_id, request_code, status
         FROM review_requests
         WHERE request_id = ?
         FOR UPDATE'
    );
    $lockStmt->execute([$requestId]);
    $request = $lockStmt->fetch();

    if (!$request) {
        $pdo->rollBack();
        set_flash('danger', 'Academic review request not found.');
        redirect('admin/manage_requests.php');
    }

    if ($request['status'] !== 'Pending') {
        $pdo->rollBack();
        set_flash('danger', 'This request has already been ' . $request['status'] . ' and cannot be processed again.');
        redirect('admin/view_request.php?id=' . $requestId);
    }

    $updateStmt = $pdo->prepare(
        'UPDATE review_requests
         SET status = ?, updated_at = CURRENT_TIMESTAMP
         WHERE request_id = ? AND status = ?'
    );
    $updateStmt->execute([$decision, $requestId, 'Pending']);

    if ($updateStmt->rowCount() === 0) {
        $pdo->rollBack();
        set_flash('danger', 'Unable to process request because its status has already changed.');
        redirect('admin/view_request.php?id=' . $requestId);
    }

    $insertStmt = $pdo->prepare(
        'INSERT INTO review_decisions (request_id, admin_id, decision, remarks)
         VALUES (?, ?, ?, ?)'
    );
    $insertStmt->execute([
        $requestId,
        $user['user_id'],
        $decision,
        $remarks,
    ]);

    $pdo->commit();
    set_flash('success', 'Request ' . $request['request_code'] . ' has been ' . $decision . '.');
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Decision processing failed: ' . $e->getMessage());
    set_flash('danger', 'A database error occurred while recording the decision.');
}

redirect('admin/view_request.php?id=' . $requestId);
