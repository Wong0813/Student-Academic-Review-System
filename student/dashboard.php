<?php
/**
 * Student Dashboard (Protected: Student role only)
 * Iteration 2: Live MySQL statistics and latest 5 review requests.
 */

define('APP_RUNNING', true);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('student');
$user = current_user();
$pdo = getPDO();

// Fetch real request statistics for this student
$statsStmt = $pdo->prepare(
    "SELECT
        COUNT(*) AS total_count,
        COALESCE(SUM(status = 'Pending'), 0) AS pending_count,
        COALESCE(SUM(status = 'Approved'), 0) AS approved_count,
        COALESCE(SUM(status = 'Rejected'), 0) AS rejected_count
     FROM review_requests
     WHERE student_id = ?"
);
$statsStmt->execute([$user['user_id']]);
$stats = $statsStmt->fetch() ?: [
    'total_count'    => 0,
    'pending_count'  => 0,
    'approved_count' => 0,
    'rejected_count' => 0,
];

// Fetch latest 5 requests for this student
$recentStmt = $pdo->prepare(
    'SELECT request_id, request_code, subject, status, created_at
     FROM review_requests
     WHERE student_id = ?
     ORDER BY created_at DESC, request_id DESC
     LIMIT 5'
);
$recentStmt->execute([$user['user_id']]);
$recentRequests = $recentStmt->fetchAll();

$pageTitle = 'Student Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Student Dashboard</h1>
        <p class="text-muted mb-0">
            Welcome back, <strong><?= e($user['full_name']) ?></strong>. Submit academic review requests and track their progress below.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= e(base_url('student/my_requests.php')) ?>" class="btn btn-outline-secondary">
            <i class="bi bi-list-ul me-1"></i>My Requests
        </a>
        <a href="<?= e(base_url('student/submit_request.php')) ?>" class="btn btn-university fw-semibold">
            <i class="bi bi-plus-circle me-1"></i>Submit New Request
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-folder2-open"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Requests</div>
                    <div class="h4 fw-bold mb-0"><?= (int) $stats['total_count'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <div class="text-muted small">Pending</div>
                    <div class="h4 fw-bold mb-0"><?= (int) $stats['pending_count'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <div class="text-muted small">Approved</div>
                    <div class="h4 fw-bold mb-0"><?= (int) $stats['approved_count'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-danger-subtle text-danger">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div>
                    <div class="text-muted small">Rejected</div>
                    <div class="h4 fw-bold mb-0"><?= (int) $stats['rejected_count'] ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold mb-0">Recent Review Requests</h2>
        <a href="<?= e(base_url('student/my_requests.php')) ?>" class="btn btn-sm btn-link text-decoration-none">
            View All <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <?php if (empty($recentRequests)): ?>
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            <p class="mb-3">You have not submitted any academic review requests yet.</p>
            <a href="<?= e(base_url('student/submit_request.php')) ?>" class="btn btn-university btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Submit Your First Request
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Request Code</th>
                        <th>Subject</th>
                        <th>Date Submitted</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentRequests as $req): ?>
                        <tr>
                            <td class="fw-semibold text-nowrap"><?= e($req['request_code']) ?></td>
                            <td><?= e($req['subject']) ?></td>
                            <td class="text-nowrap text-muted small">
                                <?= e(date('d M Y, h:i A', strtotime($req['created_at']))) ?>
                            </td>
                            <td>
                                <span class="badge <?= e(status_badge_class($req['status'])) ?>">
                                    <?= e($req['status']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="<?= e(base_url('student/view_request.php?id=' . (int) $req['request_id'])) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>View Details
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
