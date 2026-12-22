<?php
/**
 * Process Student Account Approval/Rejection (Admin Only, POST + CSRF)
 */

define('APP_RUNNING', true);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('danger', 'Invalid request method.');
    redirect('admin/manage_students.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Invalid security token. Please refresh the page and try again.');
    redirect('admin/manage_students.php');
}

$studentUserId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
$decision      = clean_input($_POST['decision'] ?? '');

if (!$studentUserId || $studentUserId <= 0) {
    set_flash('danger', 'Invalid student account identifier.');
    redirect('admin/manage_students.php');
}

if (!in_array($decision, ['Approved', 'Rejected'], true)) {
    set_flash('danger', 'Invalid decision value.');
    redirect('admin/manage_students.php');
}

try {
    $pdo = getPDO();

    $checkStmt = $pdo->prepare(
        "SELECT user_id, full_name, account_status
         FROM users
         WHERE user_id = ? AND role = 'student'
         LIMIT 1"
    );
    $checkStmt->execute([$studentUserId]);
    $student = $checkStmt->fetch();

    if (!$student) {
        set_flash('danger', 'Student account not found.');
        redirect('admin/manage_students.php');
    }

    if ($student['account_status'] !== 'Pending') {
        set_flash('warning', 'This student account has already been ' . $student['account_status'] . '.');
        redirect('admin/manage_students.php');
    }

    $updateStmt = $pdo->prepare(
        "UPDATE users
         SET account_status = ?
         WHERE user_id = ? AND role = 'student' AND account_status = 'Pending'"
    );
    $updateStmt->execute([$decision, $studentUserId]);

    if ($updateStmt->rowCount() > 0) {
        set_flash('success', 'Student account for ' . $student['full_name'] . ' has been ' . $decision . '.');
    } else {
        set_flash('warning', 'Unable to update student account status.');
    }
} catch (PDOException $e) {
    error_log('Student account approval failed: ' . $e->getMessage());
    set_flash('danger', 'A database error occurred while updating the student account.');
}

redirect('admin/manage_students.php');
