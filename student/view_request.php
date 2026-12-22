<?php
/**
 * View Single Academic Review Request Details (Student Only)
 * Iteration 2: FR2.6
 */

define('APP_RUNNING', true);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');
$user = current_user();

$requestId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$requestId || $requestId <= 0) {
    set_flash('danger', 'Invalid request identifier.');
    redirect('student/my_requests.php');
}

$pdo = getPDO();
$stmt = $pdo->prepare(
    'SELECT rr.*,
            rd.decision AS admin_decision,
            rd.remarks AS admin_remarks,
            rd.decision_date,
            u.full_name AS admin_name
     FROM review_requests rr
     LEFT JOIN review_decisions rd ON rd.request_id = rr.request_id
     LEFT JOIN users u ON u.user_id = rd.admin_id
     WHERE rr.request_id = ? AND rr.student_id = ?
     LIMIT 1'
);
$stmt->execute([$requestId, $user['user_id']]);
$request = $stmt->fetch();

if (!$request) {
    set_flash('danger', 'Request not found or you do not have permission to view it.');
    redirect('student/my_requests.php');
}

$pageTitle = 'Request ' . $request['request_code'];
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Request Details: <?= e($request['request_code']) ?></h1>
        <p class="text-muted mb-0">Submitted on <?= e(date('d M Y, h:i A', strtotime($request['created_at']))) ?></p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if ($request['status'] === 'Pending'): ?>
            <a href="<?= e(base_url('student/edit_request.php?id=' . (int) $request['request_id'])) ?>" class="btn btn-university btn-sm">
                <i class="bi bi-pencil me-1"></i>Edit Request
            </a>
            <form action="<?= e(base_url('student/delete_request.php')) ?>" method="POST" class="d-inline delete-request-form" data-request-code="<?= e($request['request_code']) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="request_id" value="<?= (int) $request['request_id'] ?>">
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i>Delete Request
                </button>
            </form>
        <?php endif; ?>
        <a href="<?= e(base_url('student/my_requests.php')) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to My Requests
        </a>
        <a href="<?= e(base_url('student/dashboard.php')) ?>" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-speedometer2 me-1"></i>Dashboard
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Submission Information</h2>
                <span class="badge <?= e(status_badge_class($request['status'])) ?> fs-6">
                    <?= e($request['status']) ?>
                </span>
            </div>
            <div class="card-body p-4">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Request Code</dt>
                    <dd class="col-sm-8 fw-semibold"><?= e($request['request_code']) ?></dd>

                    <dt class="col-sm-4 text-muted">Subject Name</dt>
                    <dd class="col-sm-8"><?= e($request['subject']) ?></dd>

                    <dt class="col-sm-4 text-muted">Reference Code</dt>
                    <dd class="col-sm-8"><code><?= e($request['reference_code']) ?></code></dd>

                    <dt class="col-sm-4 text-muted">Review Category</dt>
                    <dd class="col-sm-8"><?= e($request['review_category']) ?></dd>

                    <dt class="col-sm-4 text-muted">Date Submitted</dt>
                    <dd class="col-sm-8"><?= e(date('d M Y, h:i A', strtotime($request['created_at']))) ?></dd>

                    <dt class="col-sm-4 text-muted">Last Updated</dt>
                    <dd class="col-sm-8"><?= e(date('d M Y, h:i A', strtotime($request['updated_at']))) ?></dd>

                    <dt class="col-sm-4 text-muted">Justification</dt>
                    <dd class="col-sm-8">
                        <div class="bg-light border rounded p-3">
                            <?= nl2br(e($request['justification'])) ?>
                        </div>
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0">Administrator Review</h2>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($request['admin_decision'])): ?>
                    <div class="mb-3">
                        <div class="small text-muted mb-1">Decision</div>
                        <span class="badge <?= e(status_badge_class($request['admin_decision'])) ?>">
                            <?= e($request['admin_decision']) ?>
                        </span>
                    </div>
                    <div class="mb-3">
                        <div class="small text-muted mb-1">Reviewed By</div>
                        <div class="fw-medium"><?= e($request['admin_name'] ?? 'Faculty Administrator') ?></div>
                    </div>
                    <div class="mb-3">
                        <div class="small text-muted mb-1">Decision Date</div>
                        <div><?= e(date('d M Y, h:i A', strtotime($request['decision_date']))) ?></div>
                    </div>
                    <div>
                        <div class="small text-muted mb-1">Administrator Remarks</div>
                        <div class="bg-light border rounded p-3">
                            <?= nl2br(e($request['admin_remarks'])) ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3 text-muted">
                        <i class="bi bi-hourglass-split fs-2 text-warning d-block mb-2"></i>
                        <p class="mb-0 small">
                            Your request is currently <strong>Pending</strong> review by a Faculty Administrator. Remarks will appear here once a decision is recorded.
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
