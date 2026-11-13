<?php
// admin/review_requests.php - Member 6: Admin Review & Decision (Listing & Filtering)
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_role('admin');

$filterStatus = trim($_GET['status'] ?? 'all');
$search = trim($_GET['search'] ?? '');

$query = "SELECT * FROM academic_requests WHERE 1=1";
$params = [];

if (in_array($filterStatus, ['Pending', 'Approved', 'Rejected'])) {
    $query .= " AND status = ?";
    $params[] = $filterStatus;
}

if (!empty($search)) {
    $query .= " AND (student_name LIKE ? OR matric_no LIKE ? OR subject_code LIKE ?)";
    $searchTerm = "%{$search}%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$query .= " ORDER BY CASE WHEN status = 'Pending' THEN 1 ELSE 2 END, created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$requests = $stmt->fetchAll();

$pageTitle = 'Review Academic Requests';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Manage & Review Academic Requests</h1>
        <p class="page-subtitle">Review student appeal cases, make decisions, and issue official remarks</p>
    </div>
    <div>
        <a href="dashboard.php" class="btn btn-secondary">&larr; Dashboard</a>
    </div>
</div>

<div class="card" style="padding: 1.25rem;">
    <form method="GET" action="review_requests.php" style="display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center;">
        <input type="hidden" name="status" value="<?php echo htmlspecialchars($filterStatus); ?>">
        
        <div style="flex: 1; min-width: 250px;">
            <input type="text" name="search" class="form-control" placeholder="Search by student name, matric no, or subject code..." value="<?php echo htmlspecialchars($search); ?>">
        </div>

        <button type="submit" class="btn btn-primary">Search</button>
        <?php if (!empty($search)): ?>
            <a href="review_requests.php?status=<?php echo urlencode($filterStatus); ?>" class="btn btn-secondary">Clear Search</a>
        <?php endif; ?>
    </form>
</div>

<div class="tabs">
    <a href="review_requests.php?status=all<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" class="tab-btn <?php echo ($filterStatus === 'all') ? 'active' : ''; ?>">
        All Submissions
    </a>
    <a href="review_requests.php?status=Pending<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" class="tab-btn <?php echo ($filterStatus === 'Pending') ? 'active' : ''; ?>">
        ⏳ Pending Decisions
    </a>
    <a href="review_requests.php?status=Approved<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" class="tab-btn <?php echo ($filterStatus === 'Approved') ? 'active' : ''; ?>">
        ✅ Approved
    </a>
    <a href="review_requests.php?status=Rejected<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" class="tab-btn <?php echo ($filterStatus === 'Rejected') ? 'active' : ''; ?>">
        ❌ Rejected
    </a>
</div>

<div class="card">
    <?php if (empty($requests)): ?>
        <p style="color: var(--text-muted); text-align: center; padding: 2.5rem 0;">
            No requests matched your filter criteria.
        </p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Req ID</th>
                        <th>Student Information</th>
                        <th>Subject</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Submitted On</th>
                        <th>Decision / Remarks</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $req): ?>
                        <tr>
                            <td><strong>#<?php echo str_pad($req['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                            <td>
                                <div><strong><?php echo htmlspecialchars($req['student_name']); ?></strong></div>
                                <code style="font-size: 0.82rem; color: #475569;"><?php echo htmlspecialchars($req['matric_no']); ?></code>
                            </td>
                            <td>
                                <div><strong><?php echo htmlspecialchars($req['subject_code']); ?></strong></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($req['subject_name']); ?></div>
                            </td>
                            <td><?php echo htmlspecialchars($req['review_category']); ?></td>
                            <td>
                                <span class="badge badge-<?php echo strtolower($req['status']); ?>">
                                    <?php echo htmlspecialchars($req['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d M Y, h:i A', strtotime($req['created_at'])); ?></td>
                            <td>
                                <?php if (!empty($req['admin_remarks'])): ?>
                                    <div style="font-size: 0.82rem; max-width: 220px; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;" title="<?php echo htmlspecialchars($req['admin_remarks']); ?>">
                                        <?php echo htmlspecialchars($req['admin_remarks']); ?>
                                    </div>
                                    <div style="font-size: 0.72rem; color: var(--text-muted);">
                                        By: <?php echo htmlspecialchars($req['reviewed_by'] ?? 'Admin'); ?>
                                    </div>
                                <?php else: ?>
                                    <span style="font-size: 0.8rem; color: var(--warning); font-weight: 500;">Pending Review</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="request_detail.php?id=<?php echo $req['id']; ?>" class="btn <?php echo ($req['status'] === 'Pending') ? 'btn-primary' : 'btn-secondary'; ?> btn-sm">
                                    <?php echo ($req['status'] === 'Pending') ? '⚡ Review & Decide' : '👁️ View / Update'; ?>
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
