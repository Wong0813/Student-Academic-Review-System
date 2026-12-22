<?php
/**
 * Administrator Student Account Approvals (Admin Only)
 * Allows administrators to review, approve, or reject newly registered student accounts.
 */

define('APP_RUNNING', true);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role('admin');

$allowedStatuses = ['Pending', 'Approved', 'Rejected'];
$statusFilter = clean_input($_GET['status'] ?? '');
if (!in_array($statusFilter, $allowedStatuses, true)) {
    $statusFilter = '';
}

$searchQuery = clean_input($_GET['q'] ?? '');

$whereClauses = ["role = 'student'"];
$params = [];

if ($statusFilter !== '') {
    $whereClauses[] = 'account_status = ?';
    $params[] = $statusFilter;
}

if ($searchQuery !== '') {
    $escapedLike = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $searchQuery) . '%';
    $whereClauses[] = '(full_name LIKE ? OR email LIKE ?)';
    $params[] = $escapedLike;
    $params[] = $escapedLike;
}

$sql = 'SELECT user_id, full_name, email, account_status, created_at
        FROM users
        WHERE ' . implode(' AND ', $whereClauses) . '
        ORDER BY FIELD(account_status, "Pending", "Approved", "Rejected"), created_at DESC, user_id DESC';

$pdo = getPDO();
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

$pageTitle = 'Student Accounts';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Student Account Approvals</h1>
        <p class="text-muted mb-0">Approve or reject newly registered student accounts before they can sign in.</p>
    </div>
    <a href="<?= e(base_url('admin/dashboard.php')) ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="<?= e(base_url('admin/manage_students.php')) ?>" method="GET" class="row g-3 align-items-end">
            <?php if ($statusFilter !== ''): ?>
                <input type="hidden" name="status" value="<?= e($statusFilter) ?>">
            <?php endif; ?>

            <div class="col-md-7">
                <label for="q" class="form-label fw-medium small text-muted">Search Student Accounts</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input
                        type="text"
                        class="form-control"
                        id="q"
                        name="q"
                        value="<?= e($searchQuery) ?>"
                        placeholder="Search by student name or university email..."
                    >
                </div>
            </div>

            <div class="col-md-5 d-flex gap-2">
                <button type="submit" class="btn btn-university fw-semibold">
                    <i class="bi bi-search me-1"></i>Search
                </button>
                <?php if ($searchQuery !== '' || $statusFilter !== ''): ?>
                    <a href="<?= e(base_url('admin/manage_students.php')) ?>" class="btn btn-outline-secondary">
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
            Registered Students <span class="badge bg-secondary ms-1"><?= count($students) ?></span>
        </span>
        <div class="btn-group btn-group-sm" role="group" aria-label="Filter by account status">
            <?php
            $allUrl = 'admin/manage_students.php' . ($searchQuery !== '' ? '?q=' . urlencode($searchQuery) : '');
            ?>
            <a href="<?= e(base_url($allUrl)) ?>" class="btn <?= $statusFilter === '' ? 'btn-university' : 'btn-outline-secondary' ?>">All</a>
            <?php foreach ($allowedStatuses as $st): ?>
                <?php
                $query = ['status' => $st];
                if ($searchQuery !== '') {
                    $query['q'] = $searchQuery;
                }
                $url = 'admin/manage_students.php?' . http_build_query($query);
                ?>
                <a href="<?= e(base_url($url)) ?>" class="btn <?= $statusFilter === $st ? 'btn-university' : 'btn-outline-secondary' ?>">
                    <?= e($st) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (empty($students)): ?>
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-people fs-1 d-block mb-2"></i>
            <p class="mb-0">No student accounts match your current filter or search criteria.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Registered Date</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $stu): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($stu['full_name']) ?></td>
                            <td><?= e($stu['email']) ?></td>
                            <td class="text-nowrap text-muted small">
                                <?= e(date('d M Y, h:i A', strtotime($stu['created_at']))) ?>
                            </td>
                            <td>
                                <span class="badge <?= e(status_badge_class($stu['account_status'])) ?>">
                                    <?= e($stu['account_status']) ?>
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <?php if ($stu['account_status'] === 'Pending'): ?>
                                    <form action="<?= e(base_url('admin/process_student.php')) ?>" method="POST" class="d-inline" onsubmit="return confirm('Approve student account for <?= e($stu['full_name']) ?>?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="user_id" value="<?= (int) $stu['user_id'] ?>">
                                        <input type="hidden" name="decision" value="Approved">
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-check-circle me-1"></i>Approve
                                        </button>
                                    </form>
                                    <form action="<?= e(base_url('admin/process_student.php')) ?>" method="POST" class="d-inline" onsubmit="return confirm('Reject student account for <?= e($stu['full_name']) ?>?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="user_id" value="<?= (int) $stu['user_id'] ?>">
                                        <input type="hidden" name="decision" value="Rejected">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-x-circle me-1"></i>Reject
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted small">Processed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
