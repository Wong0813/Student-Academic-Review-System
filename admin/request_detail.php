<?php
// admin/request_detail.php - Member 6: Admin Review & Decision Action
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_role('admin');

$currentUser = current_user();
$requestId = intval($_GET['id'] ?? 0);
$errors = [];

if ($requestId <= 0) {
    set_flash('danger', 'Invalid Academic Review Request ID.');
    header("Location: review_requests.php");
    exit();
}

// Fetch request record
$stmt = $pdo->prepare("SELECT * FROM academic_requests WHERE id = ?");
$stmt->execute([$requestId]);
$request = $stmt->fetch();

if (!$request) {
    set_flash('danger', 'The requested academic review submission was not found.');
    header("Location: review_requests.php");
    exit();
}

// Handle Admin Decision Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $decision = trim($_POST['decision'] ?? '');
    $adminRemarks = trim($_POST['admin_remarks'] ?? '');

    if (!in_array($decision, ['Approved', 'Rejected', 'Pending'])) {
        $errors[] = 'Please select a valid decision status (Approved or Rejected).';
    }

    if (empty($adminRemarks) || strlen($adminRemarks) < 5) {
        $errors[] = 'Official administrative remarks/explanation are required (minimum 5 characters).';
    }

    if (empty($errors)) {
        $updateStmt = $pdo->prepare("
            UPDATE academic_requests 
            SET status = ?, admin_remarks = ?, reviewed_by = ?, reviewed_at = CURRENT_TIMESTAMP, updated_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ");

        $reviewerName = !empty($currentUser['full_name']) ? $currentUser['full_name'] : 'Academic Review Board Admin';

        $success = $updateStmt->execute([
            $decision,
            $adminRemarks,
            $reviewerName,
            $requestId
        ]);

        if ($success) {
            set_flash('success', "Decision recorded successfully! Request #{$requestId} status is now '{$decision}'.");
            header("Location: review_requests.php?status=" . urlencode($decision));
            exit();
        } else {
            $errors[] = 'Failed to record decision due to a database error.';
        }
    }
}

$pageTitle = "Review Request #{$requestId}";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Review Academic Request #<?php echo str_pad($requestId, 4, '0', STR_PAD_LEFT); ?></h1>
        <p class="page-subtitle">Evaluate student appeal and record official Board Decision</p>
    </div>
    <div>
        <a href="review_requests.php" class="btn btn-secondary">&larr; Back to Requests</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 1.5rem; align-items: start;">
    <!-- Left Column: Student Submission Details -->
    <div>
        <div class="card">
            <div class="card-header">
                <span>Student & Request Details</span>
                <span class="badge badge-<?php echo strtolower($request['status']); ?>">
                    <?php echo htmlspecialchars($request['status']); ?>
                </span>
            </div>

            <table style="width: 100%; border-collapse: collapse; font-size: 0.92rem;">
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 0.6rem 0; color: var(--text-muted); width: 35%;">Student Name:</td>
                    <td style="padding: 0.6rem 0;"><strong><?php echo htmlspecialchars($request['student_name']); ?></strong></td>
                </tr>
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 0.6rem 0; color: var(--text-muted);">Matric Number:</td>
                    <td style="padding: 0.6rem 0;"><code><?php echo htmlspecialchars($request['matric_no']); ?></code></td>
                </tr>
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 0.6rem 0; color: var(--text-muted);">Subject Code:</td>
                    <td style="padding: 0.6rem 0;"><strong><?php echo htmlspecialchars($request['subject_code']); ?></strong></td>
                </tr>
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 0.6rem 0; color: var(--text-muted);">Subject Name:</td>
                    <td style="padding: 0.6rem 0;"><?php echo htmlspecialchars($request['subject_name']); ?></td>
                </tr>
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 0.6rem 0; color: var(--text-muted);">Semester:</td>
                    <td style="padding: 0.6rem 0;"><?php echo htmlspecialchars($request['semester']); ?></td>
                </tr>
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 0.6rem 0; color: var(--text-muted);">Review Category:</td>
                    <td style="padding: 0.6rem 0;"><span class="badge badge-role"><?php echo htmlspecialchars($request['review_category']); ?></span></td>
                </tr>
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 0.6rem 0; color: var(--text-muted);">Submitted Date:</td>
                    <td style="padding: 0.6rem 0;"><?php echo date('d M Y, h:i A', strtotime($request['created_at'])); ?></td>
                </tr>
                <?php if (!empty($request['reviewed_at'])): ?>
                <tr>
                    <td style="padding: 0.6rem 0; color: var(--text-muted);">Last Decision Date:</td>
                    <td style="padding: 0.6rem 0;"><?php echo date('d M Y, h:i A', strtotime($request['reviewed_at'])); ?></td>
                </tr>
                <?php endif; ?>
            </table>

            <div style="margin-top: 1.25rem;">
                <label class="form-label" style="font-weight: 700; color: var(--secondary);">Student's Stated Justification:</label>
                <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: 6px; padding: 1rem; font-size: 0.92rem; line-height: 1.6;">
                    <?php echo nl2br(htmlspecialchars($request['justification'])); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Board Decision Form -->
    <div>
        <div class="card" style="border-top: 4px solid var(--primary-light);">
            <div class="card-header">
                <span>Academic Board Decision (FR5)</span>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul style="margin-left: 1.25rem;">
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="request_detail.php?id=<?php echo $requestId; ?>">
                <div class="form-group">
                    <label class="form-label">Decision Outcome <span style="color:var(--danger)">*</span></label>
                    <div style="display: flex; gap: 0.75rem; margin-top: 0.5rem;">
                        <label style="flex: 1; border: 2px solid #a7f3d0; background: #ecfdf5; padding: 0.75rem; border-radius: 8px; cursor: pointer; text-align: center;">
                            <input type="radio" name="decision" value="Approved" <?php echo ($request['status'] === 'Approved' || ($_POST['decision'] ?? '') === 'Approved') ? 'checked' : ''; ?> required>
                            <div style="font-weight: 700; color: #065f46; margin-top: 0.25rem;">✅ Approve</div>
                        </label>

                        <label style="flex: 1; border: 2px solid #fecaca; background: #fff1f2; padding: 0.75rem; border-radius: 8px; cursor: pointer; text-align: center;">
                            <input type="radio" name="decision" value="Rejected" <?php echo ($request['status'] === 'Rejected' || ($_POST['decision'] ?? '') === 'Rejected') ? 'checked' : ''; ?> required>
                            <div style="font-weight: 700; color: #991b1b; margin-top: 0.25rem;">❌ Reject</div>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="admin_remarks">Official Remarks & Reason for Decision <span style="color:var(--danger)">*</span></label>
                    <textarea id="admin_remarks" name="admin_remarks" class="form-control" rows="5" placeholder="State official reasons, review findings, recalculated score, or required next steps for the student..." required><?php echo htmlspecialchars($_POST['admin_remarks'] ?? $request['admin_remarks'] ?? ''); ?></textarea>
                    <span class="form-hint">These remarks will be visible directly on the student's portal.</span>
                </div>

                <div class="info-box" style="font-size: 0.8rem; color: #64748b; margin-bottom: 1.25rem;">
                    🔒 <strong>Enforced Business Rule:</strong> Once set to Approved or Rejected, the student is automatically prevented from editing or deleting this request.
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.75rem; font-size: 0.95rem;">
                    Confirm & Record Decision
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
