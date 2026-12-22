<?php
/**
 * Administrator Request Management (Admin Only)
 * Iteration 4: View, filter, and search all student academic review requests.
 */

define('APP_RUNNING', true);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('admin');

$allowedStatuses = ['Pending', 'Approved', 'Rejected'];
$statusFilter = clean_input($_GET['status'] ?? '');
if (!in_array($statusFilter, $allowedStatuses, true)) {
    $statusFilter = '';
}

$searchQuery = clean_input($_GET['q'] ?? '');

$whereClauses = [];
$params = [];

if ($statusFilter !== '') {
    $whereClauses[] = 'rr.status = ?';
    $params[] = $statusFilter;
}

if ($searchQuery !== '') {
    $escapedLike = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $searchQuery) . '%';
    $whereClauses[] = '(u.full_name LIKE ? OR rr.request_code LIKE ? OR rr.subject LIKE ? OR rr.reference_code LIKE ?)';
    $params[] = $escapedLike;
    $params[] = $escapedLike;
    $params[] = $escapedLike;
    $params[] = $escapedLike;
}

$sql = 'SELECT rr.request_id, rr.request_code, rr.subject, rr.reference_code,
               rr.review_category, rr.status, rr.created_at,
               u.full_name AS student_name
        FROM review_requests rr
        INNER JOIN users u ON u.user_id = rr.student_id';

if (!empty($whereClauses)) {
    $sql .= ' WHERE ' . implode(' AND ', $whereClauses);
}

$sql .= ' ORDER BY rr.created_at DESC, rr.request_id DESC';

$pdo = getPDO();
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$requests = $stmt->fetchAll();

$pageTitle = 'Manage Review Requests';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Manage Academic Review Requests</h1>
        <p class="text-muted mb-0">Search, filter, and examine student review submissions.</p>
    </div>
    <a href="<?= e(base_url('admin/dashboard.php')) ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="<?= e(base_url('admin/manage_requests.php')) ?>" method="GET" class="row g-3 align-items-end">
            <?php if ($statusFilter !== ''): ?>
                <input type="hidden" name="status" value="<?= e($statusFilter) ?>">
            <?php endif; ?>

            <div class="col-md-7">
                <label for="q" class="form-label fw-medium small text-muted">Search Requests</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input
                        type="text"
                        class="form-control"
                        id="q"
                        name="q"
                        value="<?= e($searchQuery) ?>"
                        placeholder="Search by student name, request code, subject, or reference code..."
                    >
                </div>
            </div>

            <div class="col-md-5 d-flex gap-2">
                <button type="submit" class="btn btn-university fw-semibold">
                    <i class="bi bi-search me-1"></i>Search
                </button>
                <?php if ($searchQuery !== '' || $statusFilter !== ''): ?>
                    <a href="<?= e(base_url('admin/manage_requests.php')) ?>" class="btn btn-outline-secondary">
                        Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
        <span class="fw-semibold">
            Review Requests <span class="badge bg-secondary ms-1"><?= count($requests) ?></span>
        </span>
        <div class="btn-group btn-group-sm" role="group" aria-label="Filter by status">
            <?php
            $allUrl = 'admin/manage_requests.php' . ($searchQuery !== '' ? '?q=' . urlencode($searchQuery) : '');
            ?>
            <a href="<?= e(base_url($allUrl)) ?>" class="btn <?= $statusFilter === '' ? 'btn-university' : 'btn-outline-secondary' ?>">All</a>
            <?php foreach ($allowedStatuses as $st): ?>
                <?php
                $query = ['status' => $st];
                if ($searchQuery !== '') {
                    $query['q'] = $searchQuery;
                }
                $url = 'admin/manage_requests.php?' . http_build_query($query);
                ?>
                <a href="<?= e(base_url($url)) ?>" class="btn <?= $statusFilter === $st ? 'btn-university' : 'btn-outline-secondary' ?>">
                    <?= e($st) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (empty($requests)): ?>
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            <p class="mb-0">No academic review requests match your current filter or search criteria.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Request Code</th>
                        <th>Student Name</th>
                        <th>Subject</th>
                        <th>Reference Code</th>
                        <th>Category</th>
                        <th>Submission Date</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $req): ?>
                        <tr>
                            <td class="fw-semibold text-nowrap"><?= e($req['request_code']) ?></td>
                            <td><?= e($req['student_name']) ?></td>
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
                                <a href="<?= e(base_url('admin/view_request.php?id=' . (int) $req['request_id'])) ?>" class="btn btn-sm <?= $req['status'] === 'Pending' ? 'btn-university' : 'btn-outline-primary' ?>">
                                    <i class="bi bi-eye me-1"></i><?= $req['status'] === 'Pending' ? 'Review' : 'View Details' ?>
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
