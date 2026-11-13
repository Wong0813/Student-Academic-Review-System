<?php
// student/dashboard.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_role('student');

$currentUser = current_user();

// Fetch metrics for current student
$metricsStmt = $pdo->prepare("
    SELECT 
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending_count,
        SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) AS approved_count,
        SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) AS rejected_count
    FROM academic_requests 
    WHERE user_id = ?
");
$metricsStmt->execute([$currentUser['id']]);
$metrics = $metricsStmt->fetch();

// Fetch recent 5 requests
$recentStmt = $pdo->prepare("
    SELECT * FROM academic_requests 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 5
");
$recentStmt->execute([$currentUser['id']]);
$recentRequests = $recentStmt->fetchAll();

$pageTitle = 'Student Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Welcome, <?php echo htmlspecialchars($currentUser['full_name']); ?>!</h1>
        <p class="page-subtitle">Matric No: <strong><?php echo htmlspecialchars($currentUser['matric_no']); ?></strong> | Student Academic Review Portal</p>
    </div>
    <div>
        <a href="submit_request.php" class="btn btn-primary">
            <span>➕</span> Submit Review Request
        </a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: #e0f2fe; color: #0284c7;">📋</div>
        <div class="stat-info">
            <div class="stat-value"><?php echo (int)($metrics['total'] ?? 0); ?></div>
            <div class="stat-label">Total Requests</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #fef3c7; color: #b45309;">⏳</div>
        <div class="stat-info">
            <div class="stat-value"><?php echo (int)($metrics['pending_count'] ?? 0); ?></div>
            <div class="stat-label">Pending Review</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #d1fae5; color: #059669;">✅</div>
        <div class="stat-info">
            <div class="stat-value"><?php echo (int)($metrics['approved_count'] ?? 0); ?></div>
            <div class="stat-label">Approved</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #fee2e2; color: #dc2626;">❌</div>
        <div class="stat-info">
            <div class="stat-value"><?php echo (int)($metrics['rejected_count'] ?? 0); ?></div>
            <div class="stat-label">Rejected</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span>Recent Academic Review Requests</span>
        <a href="view_requests.php" class="btn btn-secondary btn-sm">View All Requests &rarr;</a>
    </div>

    <?php if (empty($recentRequests)): ?>
        <p style="color: var(--text-muted); text-align: center; padding: 2rem 0;">
            You have not submitted any academic review requests yet.
        </p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Req ID</th>
                        <th>Subject Code</th>
                        <th>Subject Name</th>
                        <th>Category</th>
                        <th>Submitted On</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentRequests as $req): ?>
                        <tr>
                            <td>#<?php echo str_pad($req['id'], 4, '0', STR_PAD_LEFT); ?></td>
                            <td><strong><?php echo htmlspecialchars($req['subject_code']); ?></strong></td>
                            <td><?php echo htmlspecialchars($req['subject_name']); ?></td>
                            <td><?php echo htmlspecialchars($req['review_category']); ?></td>
                            <td><?php echo date('d M Y, h:i A', strtotime($req['created_at'])); ?></td>
                            <td>
                                <span class="badge badge-<?php echo strtolower($req['status']); ?>">
                                    <?php echo htmlspecialchars($req['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($req['status'] === 'Pending'): ?>
                                    <a href="update_request.php?id=<?php echo $req['id']; ?>" class="btn btn-secondary btn-sm" title="Edit request">✏️ Edit</a>
                                    <a href="delete_request.php?id=<?php echo $req['id']; ?>" class="btn btn-danger btn-sm btn-confirm-delete" data-subject="<?php echo htmlspecialchars($req['subject_code']); ?>" title="Delete request">🗑️ Delete</a>
                                <?php else: ?>
                                    <span style="font-size: 0.82rem; color: var(--text-muted);">🔒 Processed</span>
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
    <h3 style="font-size: 0.95rem; margin-bottom: 0.4rem; color: var(--primary);">📌 Academic Review Guidelines:</h3>
    <ul style="font-size: 0.85rem; color: #475569; padding-left: 1.25rem;">
        <li>Requests can only be <strong>Updated</strong> or <strong>Deleted</strong> while status is <span class="badge badge-pending">Pending</span>.</li>
        <li>Once an administrator reviews and sets the status to <span class="badge badge-approved">Approved</span> or <span class="badge badge-rejected">Rejected</span>, the record is locked to preserve academic audit integrity.</li>
    </ul>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
