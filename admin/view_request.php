<?php
/**
 * Administrator Request Details & Decision View (Admin Only)
 * Iteration 4: Examine request details and approve/reject Pending requests.
 */

define('APP_RUNNING', true);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role('admin');

$requestId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$requestId || $requestId <= 0) {
    set_flash('danger', 'Invalid request identifier.');
    redirect('admin/manage_requests.php');
}

$pdo = getPDO();
$stmt = $pdo->prepare(
    'SELECT rr.*,
            stu.full_name AS student_name,
            stu.email AS student_email,
            rd.decision AS admin_decision,
            rd.remarks AS admin_remarks,
            rd.decision_date,
            adm.full_name AS admin_name
     FROM review_requests rr
     INNER JOIN users stu ON stu.user_id = rr.student_id
     LEFT JOIN review_decisions rd ON rd.request_id = rr.request_id
     LEFT JOIN users adm ON adm.user_id = rd.admin_id
     WHERE rr.request_id = ?
     LIMIT 1'
);
$stmt->execute([$requestId]);
$request = $stmt->fetch();

if (!$request) {
    set_flash('danger', 'Academic review request not found.');
    redirect('admin/manage_requests.php');
}

$pageTitle = 'Review ' . $request['request_code'];
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Review Request: <?= e($request['request_code']) ?></h1>
        <p class="text-muted mb-0">Submitted by <strong><?= e($request['student_name']) ?></strong> on <?= e(date('d M Y, h:i A', strtotime($request['created_at']))) ?></p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= e(base_url('admin/manage_requests.php')) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Manage Requests
        </a>
        <a href="<?= e(base_url('admin/dashboard.php')) ?>" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-speedometer2 me-1"></i>Dashboard
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Request Details</h2>
                <span class="badge <?= e(status_badge_class($request['status'])) ?> fs-6">
                    <?= e($request['status']) ?>
                </span>
            </div>
            <div class="card-body p-4">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Request Code</dt>
                    <dd class="col-sm-8 fw-semibold"><?= e($request['request_code']) ?></dd>

                    <dt class="col-sm-4 text-muted">Student Name</dt>
                    <dd class="col-sm-8"><?= e($request['student_name']) ?></dd>

                    <dt class="col-sm-4 text-muted">Student Email</dt>
                    <dd class="col-sm-8">
                        <a href="mailto:<?= e($request['student_email']) ?>" class="text-decoration-none">
                            <?= e($request['student_email']) ?>
                        </a>
                    </dd>

                    <dt class="col-sm-4 text-muted">Subject Name</dt>
                    <dd class="col-sm-8"><?= e($request['subject']) ?></dd>

                    <dt class="col-sm-4 text-muted">Reference Code</dt>
                    <dd class="col-sm-8"><code><?= e($request['reference_code']) ?></code></dd>

                    <dt class="col-sm-4 text-muted">Review Category</dt>
                    <dd class="col-sm-8"><?= e($request['review_category']) ?></dd>

                    <dt class="col-sm-4 text-muted">Submission Date</dt>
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

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0">
                    <?= $request['status'] === 'Pending' ? 'Record Administrative Decision' : 'Recorded Decision' ?>
                </h2>
            </div>
            <div class="card-body p-4">
                <?php if ($request['status'] === 'Pending'): ?>
                    <p class="text-muted small mb-3">
                        Examine the student's justification carefully. Provide clear remarks explaining your decision before approving or rejecting this request.
                    </p>

                    <form action="<?= e(base_url('admin/process_decision.php')) ?>" method="POST" class="needs-validation decision-form" data-request-code="<?= e($request['request_code']) ?>" novalidate>
                        <?= csrf_field() ?>
                        <input type="hidden" name="request_id" value="<?= (int) $request['request_id'] ?>">

                        <div class="mb-3">
                            <label for="remarks" class="form-label fw-medium">
                                Decision Remarks <span class="text-danger">*</span>
                            </label>
                            <textarea
                                class="form-control"
                                id="remarks"
                                name="remarks"
                                rows="5"
                                placeholder="Enter official remarks or explanation for the student..."
                                minlength="5"
                                maxlength="1000"
                                required
                            ></textarea>
                            <div class="form-text">5 to 1,000 characters.</div>
                            <div class="invalid-feedback">Please provide decision remarks (at least 5 characters).</div>
                        </div>

                        <div class="d-grid gap-2 d-sm-flex justify-content-sm-end">
                            <button
                                type="submit"
                                name="decision"
                                value="Rejected"
                                class="btn btn-danger fw-semibold decision-btn"
                                data-action="Reject"
                            >
                                <i class="bi bi-x-circle me-1"></i>Reject Request
                            </button>
                            <button
                                type="submit"
                                name="decision"
                                value="Approved"
                                class="btn btn-success fw-semibold decision-btn"
                                data-action="Approve"
                            >
                                <i class="bi bi-check-circle me-1"></i>Approve Request
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="mb-3">
                        <div class="small text-muted mb-1">Final Decision</div>
                        <span class="badge <?= e(status_badge_class($request['admin_decision'] ?? $request['status'])) ?> fs-6">
                            <?= e($request['admin_decision'] ?? $request['status']) ?>
                        </span>
                    </div>
                    <div class="mb-3">
                        <div class="small text-muted mb-1">Processed By</div>
                        <div class="fw-medium"><?= e($request['admin_name'] ?? 'Faculty Administrator') ?></div>
                    </div>
                    <div class="mb-3">
                        <div class="small text-muted mb-1">Decision Date</div>
                        <div><?= !empty($request['decision_date']) ? e(date('d M Y, h:i A', strtotime($request['decision_date']))) : 'N/A' ?></div>
                    </div>
                    <div>
                        <div class="small text-muted mb-1">Administrator Remarks</div>
                        <div class="bg-light border rounded p-3">
                            <?= !empty($request['admin_remarks']) ? nl2br(e($request['admin_remarks'])) : 'No remarks recorded.' ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
