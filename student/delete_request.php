<?php
// student/delete_request.php - Member 5: Delete Academic Review Request
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_role('student');

$currentUser = current_user();
$requestId = intval($_GET['id'] ?? 0);

if ($requestId <= 0) {
    set_flash('danger', 'Invalid Academic Review Request ID.');
    header("Location: view_requests.php");
    exit();
}

// Check record existence and ownership
$stmt = $pdo->prepare("SELECT * FROM academic_requests WHERE id = ? AND user_id = ?");
$stmt->execute([$requestId, $currentUser['id']]);
$request = $stmt->fetch();

if (!$request) {
    set_flash('danger', 'Review request not found or you do not have permission to delete it.');
    header("Location: view_requests.php");
    exit();
}

// Business Rule: Only 'Pending' requests can be deleted
if ($request['status'] !== 'Pending') {
    set_flash('danger', "Cannot Delete: Request #{$requestId} has already been {$request['status']}. Processed requests cannot be deleted.");
    header("Location: view_requests.php");
    exit();
}

// If confirmed via POST or GET (with protection)
if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['confirm'])) {
    // Re-verify status right before deletion
    $checkStmt = $pdo->prepare("SELECT status FROM academic_requests WHERE id = ?");
    $checkStmt->execute([$requestId]);
    $currentStatus = $checkStmt->fetchColumn();

    if ($currentStatus !== 'Pending') {
        set_flash('danger', "This request was just processed by the Administrator and cannot be deleted.");
        header("Location: view_requests.php");
        exit();
    }

    $deleteStmt = $pdo->prepare("DELETE FROM academic_requests WHERE id = ? AND user_id = ?");
    $deleted = $deleteStmt->execute([$requestId, $currentUser['id']]);

    if ($deleted) {
        set_flash('success', "Academic review request #{$requestId} ({$request['subject_code']}) has been successfully deleted.");
    } else {
        set_flash('danger', "Failed to delete request due to an unexpected database error.");
    }

    header("Location: view_requests.php");
    exit();
}

// If accessed directly without confirm parameter, display confirmation page
$pageTitle = "Confirm Deletion of Request #{$requestId}";
require_once __DIR__ . '/../includes/header.php';
?>

<div style="max-width: 580px; margin: 3rem auto;">
    <div class="card" style="border-top: 4px solid var(--danger);">
        <div style="text-align: center; margin-bottom: 1.5rem;">
            <div style="font-size: 3rem; margin-bottom: 0.5rem;">⚠️</div>
            <h2 style="color: var(--danger); font-size: 1.4rem;">Confirm Request Deletion</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.25rem;">
                Are you sure you want to delete this academic review request?
            </p>
        </div>

        <div class="info-box" style="background: #fff5f5; border-color: #fed7d7;">
            <table style="width: 100%; font-size: 0.9rem;">
                <tr>
                    <td style="color: var(--text-muted); width: 40%; padding: 0.25rem 0;">Request ID:</td>
                    <td><strong>#<?php echo str_pad($request['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                </tr>
                <tr>
                    <td style="color: var(--text-muted); padding: 0.25rem 0;">Subject:</td>
                    <td><strong><?php echo htmlspecialchars($request['subject_code']); ?></strong> - <?php echo htmlspecialchars($request['subject_name']); ?></td>
                </tr>
                <tr>
                    <td style="color: var(--text-muted); padding: 0.25rem 0;">Category:</td>
                    <td><?php echo htmlspecialchars($request['review_category']); ?></td>
                </tr>
                <tr>
                    <td style="color: var(--text-muted); padding: 0.25rem 0;">Current Status:</td>
                    <td><span class="badge badge-pending">Pending</span></td>
                </tr>
            </table>
        </div>

        <p style="font-size: 0.85rem; color: #dc2626; margin-bottom: 1.5rem; text-align: center;">
            <strong>Notice:</strong> This action is permanent and cannot be undone.
        </p>

        <form method="POST" action="delete_request.php?id=<?php echo $requestId; ?>" style="display: flex; gap: 0.75rem; justify-content: center;">
            <button type="submit" class="btn btn-danger" style="padding: 0.65rem 1.5rem;">
                Yes, Delete Request
            </button>
            <a href="view_requests.php" class="btn btn-secondary" style="padding: 0.65rem 1.25rem;">Cancel</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
