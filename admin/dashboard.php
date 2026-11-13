<?php
// admin/dashboard.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_role('admin');

$currentUser = current_user();

// Fetch summary metrics
$metrics = $pdo->query("
    SELECT 
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending_count,
        SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) AS approved_count,
        SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) AS rejected_count
    FROM academic_requests
")->fetch();

// Fetch top 5 pending requests requiring immediate review
$pendingStmt = $pdo->query("
    SELECT * FROM academic_requests 
    WHERE status = 'Pending' 
    ORDER BY created_at ASC 
    LIMIT 5
");
$pendingRequests = $pendingStmt->fetchAll();

$pageTitle = 'Administrator Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Administrator Portal</h1>
        <p class="page-subtitle">Academic Review Board Management & Decisions (Iteration 3 Final)</p>
    </div>
    <div>
        <a href="review_requests.php?status=Pending" class="btn btn-primary">
            <span>⚡</span> Review Pending Requests (<?php echo (int)($metrics['pending_count'] ?? 0); ?>)
        </a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: #e0f2fe; color: #0284c7;">📁</div>
        <div class="stat-info">
            <div class="stat-value"><?php echo (int)($metrics['total'] ?? 0); ?></div>
            <div class="stat-label">Total Submissions</div>
        </div>
    </div>

    <div class="stat-card" style="border-left: 4px solid var(--warning);">
        <div class="stat-icon" style="background: #fef3c7; color: #b45309;">⏳</div>
        <div class="stat-info">
            <div class="stat-value"><?php echo (int)($metrics['pending_count'] ?? 0); ?></div>
            <div class="stat-label">Pending Decisions</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #d1fae5; color: #059669;">✅</div>
        <div class="stat-info">
            <div class="stat-value"><?php echo (int)($metrics['approved_count'] ?? 0); ?></div>
            <div class="stat-label">Total Approved</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: #fee2e2; color: #dc2626;">❌</div>
        <div class="stat-info">
            <div class="stat-value"><?php echo (int)($metrics['rejected_count'] ?? 0); ?></div>
            <div class="stat-label">Total Rejected</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span>Action Required: Pending Requests Awaiting Decision</span>
        <a href="review_requests.php" class="btn btn-secondary btn-sm">View All Submissions &rarr;</a>
    </div>

    <?php if (empty($pendingRequests)): ?>
        <p style="color: var(--text-muted); text-align: center; padding: 2rem 0;">
            🎉 All academic review requests have been processed! No pending requests.
        </p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Req ID</th>
                        <th>Student Name</th>
                        <th>Matric No</th>
                        <th>Subject</th>
                        <th>Category</th>
                        <th>Date Submitted</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pendingRequests as $req): ?>
                        <tr>
                            <td><strong>#<?php echo str_pad($req['id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                            <td><strong><?php echo htmlspecialchars($req['student_name']); ?></strong></td>
                            <td><code><?php echo htmlspecialchars($req['matric_no']); ?></code></td>
                            <td>
                                <div><strong><?php echo htmlspecialchars($req['subject_code']); ?></strong></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($req['subject_name']); ?></div>
                            </td>
                            <td><?php echo htmlspecialchars($req['review_category']); ?></td>
                            <td><?php echo date('d M Y, h:i A', strtotime($req['created_at'])); ?></td>
                            <td>
                                <a href="request_detail.php?id=<?php echo $req['id']; ?>" class="btn btn-primary btn-sm">
                                    Review & Decide &rarr;
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="info-box">
    <h3 style="font-size: 0.95rem; margin-bottom: 0.4rem; color: var(--primary);">📋 Member 6 - Admin Review Workflow:</h3>
    <p style="font-size: 0.85rem; color: #475569;">
        As an Administrator, you can review each student's justification, decide whether to <strong>Approve</strong> or <strong>Reject</strong> the application, and provide official administrative feedback remarks. Upon submitting a decision, the status transition is permanently recorded and the student is prohibited from further editing or deleting the submission.
    </p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
