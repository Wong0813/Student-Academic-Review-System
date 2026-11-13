<?php
// student/view_requests.php - Member 3: View Academic Review Requests
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_role('student');

$currentUser = current_user();

// Filter handling
$filterStatus = trim($_GET['status'] ?? 'all');
$validStatuses = ['Pending', 'Approved', 'Rejected'];

$query = "SELECT * FROM academic_requests WHERE user_id = ?";
$params = [$currentUser['id']];

if (in_array($filterStatus, $validStatuses)) {
    $query .= " AND status = ?";
    $params[] = $filterStatus;
}
$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$requests = $stmt->fetchAll();

$pageTitle = 'My Academic Review Requests';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">My Academic Review Requests</h1>
        <p class="page-subtitle">Track the evaluation status and admin remarks of your submissions</p>
    </div>
    <div>
        <a href="submit_request.php" class="btn btn-primary">
            <span>➕</span> Submit New Request
        </a>
    </div>
</div>

<div class="tabs">
    <a href="view_requests.php?status=all" class="tab-btn <?php echo ($filterStatus === 'all') ? 'active' : ''; ?>">
        All Requests
    </a>
    <a href="view_requests.php?status=Pending" class="tab-btn <?php echo ($filterStatus === 'Pending') ? 'active' : ''; ?>">
        ⏳ Pending
    </a>
    <a href="view_requests.php?status=Approved" class="tab-btn <?php echo ($filterStatus === 'Approved') ? 'active' : ''; ?>">
        ✅ Approved
    </a>
    <a href="view_requests.php?status=Rejected" class="tab-btn <?php echo ($filterStatus === 'Rejected') ? 'active' : ''; ?>">
        ❌ Rejected
    </a>
</div>

<div class="card">
    <?php if (empty($requests)): ?>
        <div style="text-align: center; padding: 3rem 1rem;">
            <div style="font-size: 3rem; margin-bottom: 0.5rem;">📄</div>
            <h3 style="color: var(--secondary); margin-bottom: 0.5rem;">No Academic Requests Found</h3>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">
                <?php echo ($filterStatus !== 'all') ? "No records with '{$filterStatus}' status." : "You haven't submitted any academic review requests yet."; ?>
            </p>
            <a href="submit_request.php" class="btn btn-primary">Submit a Request</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Req ID</th>
                        <th>Subject</th>
                        <th>Semester</th>
                        <th>Review Category</th>
                        <th>Submitted On</th>
                        <th>Status</th>
                        <th>Admin Remarks</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($requests as $req): ?>
                        <tr>
                            <td><strong>#<?php echo str_pad($req['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                            <td>
                                <div><strong><?php echo htmlspecialchars($req['subject_code']); ?></strong></div>
                                <div style="font-size: 0.82rem; color: var(--text-muted);"><?php echo htmlspecialchars($req['subject_name']); ?></div>
                            </td>
                            <td><?php echo htmlspecialchars($req['semester']); ?></td>
                            <td><?php echo htmlspecialchars($req['review_category']); ?></td>
                            <td><?php echo date('d M Y, h:i A', strtotime($req['created_at'])); ?></td>
                            <td>
                                <span class="badge badge-<?php echo strtolower($req['status']); ?>">
                                    <?php echo htmlspecialchars($req['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!empty($req['admin_remarks'])): ?>
                                    <div style="font-size: 0.85rem; background: #f8fafc; border-left: 3px solid var(--primary-light); padding: 0.4rem 0.6rem; border-radius: 4px;">
                                        <strong><?php echo htmlspecialchars($req['reviewed_by'] ?? 'Admin'); ?>:</strong><br>
                                        <?php echo nl2br(htmlspecialchars($req['admin_remarks'])); ?>
                                        <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.2rem;">
                                            Reviewed: <?php echo date('d M Y, h:i A', strtotime($req['reviewed_at'])); ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <span style="color: var(--text-muted); font-size: 0.85rem; font-style: italic;">Awaiting Board Review</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($req['status'] === 'Pending'): ?>
                                    <!-- Member 4: Update Request -->
                                    <a href="update_request.php?id=<?php echo $req['id']; ?>" class="btn btn-secondary btn-sm" title="Edit this pending request">
                                        ✏️ Edit
                                    </a>
                                    <!-- Member 5: Delete Request -->
                                    <a href="delete_request.php?id=<?php echo $req['id']; ?>" class="btn btn-danger btn-sm btn-confirm-delete" data-subject="<?php echo htmlspecialchars($req['subject_code']); ?>" title="Delete this pending request">
                                        🗑️ Delete
                                    </a>
                                <?php else: ?>
                                    <!-- Enforce Business Rule: Modifying processed requests is disabled -->
                                    <span class="badge" style="background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1;" title="Requests with Approved or Rejected status cannot be modified or deleted.">
                                        🔒 Locked
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="info-box">
    <div style="display: flex; gap: 0.5rem; align-items: flex-start;">
        <span style="font-size: 1.2rem;">ℹ️</span>
        <div>
            <strong style="color: var(--primary);">System Business Rule (FR4 & FR3):</strong>
            <p style="font-size: 0.85rem; color: #475569; margin-top: 0.2rem;">
                Students are permitted to <strong>Update</strong> or <strong>Delete</strong> their own review requests exclusively while the request status remains <span class="badge badge-pending">Pending</span>. Once an administrator renders an <span class="badge badge-approved">Approved</span> or <span class="badge badge-rejected">Rejected</span> decision, changes and deletions are strictly restricted to maintain official academic audit records.
            </p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
