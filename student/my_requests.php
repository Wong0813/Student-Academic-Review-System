<?php
/**
 * Student Request History (Student Only)
 * Iteration 2: FR2.5
 */

define('APP_RUNNING', true);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');
$user = current_user();

$allowedStatuses = ['Pending', 'Approved', 'Rejected'];
$statusFilter = clean_input($_GET['status'] ?? '');
if (!in_array($statusFilter, $allowedStatuses, true)) {
    $statusFilter = '';
}

$pdo = getPDO();

if ($statusFilter !== '') {
    $stmt = $pdo->prepare(
        'SELECT request_id, request_code, subject, reference_code, review_category, status, created_at
         FROM review_requests
         WHERE student_id = ? AND status = ?
         ORDER BY created_at DESC, request_id DESC'
    );
    $stmt->execute([$user['user_id'], $statusFilter]);
} else {
    $stmt = $pdo->prepare(
        'SELECT request_id, request_code, subject, reference_code, review_category, status, created_at
         FROM review_requests
         WHERE student_id = ?
         ORDER BY created_at DESC, request_id DESC'
    );
    $stmt->execute([$user['user_id']]);
}

$requests = $stmt->fetchAll();

$pageTitle = 'My Review Requests';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">My Academic Review Requests</h1>
        <p class="text-muted mb-0">View the complete history and status of your submitted requests.</p>
    </div>
    <a href="<?= e(base_url('student/submit_request.php')) ?>" class="btn btn-university fw-semibold">
        <i class="bi bi-plus-circle me-1"></i>Submit New Request
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
        <span class="fw-semibold">
            Submitted Requests <span class="badge bg-secondary ms-1"><?= count($requests) ?></span>
        </span>
        <div class="btn-group btn-group-sm" role="group" aria-label="Filter by status">
            <a href="<?= e(base_url('student/my_requests.php')) ?>" class="btn <?= $statusFilter === '' ? 'btn-university' : 'btn-outline-secondary' ?>">All</a>
            <?php foreach ($allowedStatuses as $st): ?>
                <a href="<?= e(base_url('student/my_requests.php?status=' . urlencode($st))) ?>" class="btn <?= $statusFilter === $st ? 'btn-university' : 'btn-outline-secondary' ?>">
                    <?= e($st) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (empty($requests)): ?>
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            <p class="mb-3">
                <?= $statusFilter !== '' ? 'No ' . e($statusFilter) . ' requests found.' : 'You have not submitted any academic review requests yet.' ?>
            </p>
            <a href="<?= e(base_url('student/submit_request.php')) ?>" class="btn btn-university btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Submit Your First Request
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Request ID</th>
                        <th>Subject</th>
                        <th>Reference Code</th>
                        <th>Category</th>
                        <th>Date Submitted</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $req): ?>
                        <tr>
                            <td class="fw-semibold text-nowrap"><?= e($req['request_code']) ?></td>
                            <td><?= e($req['subject']) ?></td>
                            <td><code><?= e($req['reference_code']) ?></code></td>
                            <td><?= e($req['review_category']) ?></td>
                            <td class="text-nowrap text-muted small">
                                <?= e(date('d M Y, h:i A', strtotime($req['created_at']))) ?>
                            </td>
                            <td>
                                <span class="badge <?= e(status_badge_class($req['status'])) ?>">
                                    <?= e($req['status']) ?>
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?= e(base_url('student/view_request.php?id=' . (int) $req['request_id'])) ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i>View Details
                                    </a>
                                    <?php if ($req['status'] === 'Pending'): ?>
                                        <a href="<?= e(base_url('student/edit_request.php?id=' . (int) $req['request_id'])) ?>" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-pencil me-1"></i>Edit
                                        </a>
                                        <form action="<?= e(base_url('student/delete_request.php')) ?>" method="POST" class="d-inline delete-request-form" data-request-code="<?= e($req['request_code']) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="request_id" value="<?= (int) $req['request_id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash me-1"></i>Delete
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
