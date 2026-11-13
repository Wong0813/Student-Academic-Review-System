<?php
// student/update_request.php - Member 4: Update Academic Review Request
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_role('student');

$currentUser = current_user();
$requestId = intval($_GET['id'] ?? 0);
$errors = [];

if ($requestId <= 0) {
    set_flash('danger', 'Invalid Academic Review Request ID.');
    header("Location: view_requests.php");
    exit();
}

// Fetch request record and verify ownership
$stmt = $pdo->prepare("SELECT * FROM academic_requests WHERE id = ? AND user_id = ?");
$stmt->execute([$requestId, $currentUser['id']]);
$request = $stmt->fetch();

if (!$request) {
    set_flash('danger', 'Review request not found or you do not have permission to edit it.');
    header("Location: view_requests.php");
    exit();
}

// Business Rule Verification: Only 'Pending' requests can be updated
if ($request['status'] !== 'Pending') {
    set_flash('danger', "Access Denied: Request #{$requestId} has already been {$request['status']}. Processed requests cannot be modified.");
    header("Location: view_requests.php");
    exit();
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjectCode = strtoupper(trim($_POST['subject_code'] ?? ''));
    $subjectName = trim($_POST['subject_name'] ?? '');
    $semester = trim($_POST['semester'] ?? '');
    $reviewCategory = trim($_POST['review_category'] ?? '');
    $justification = trim($_POST['justification'] ?? '');

    // Validation
    if (empty($subjectCode)) {
        $errors[] = 'Subject Code is required.';
    }
    if (empty($subjectName)) {
        $errors[] = 'Subject Name is required.';
    }
    if (empty($semester)) {
        $errors[] = 'Semester is required.';
    }
    if (empty($reviewCategory)) {
        $errors[] = 'Review Category must be selected.';
    }
    if (empty($justification) || strlen($justification) < 15) {
        $errors[] = 'Justification is required and must be at least 15 characters.';
    }

    if (empty($errors)) {
        // Re-check status before updating to prevent race conditions
        $checkStmt = $pdo->prepare("SELECT status FROM academic_requests WHERE id = ?");
        $checkStmt->execute([$requestId]);
        $currentStatus = $checkStmt->fetchColumn();

        if ($currentStatus !== 'Pending') {
            set_flash('danger', "This request was just processed by the Administrator and can no longer be updated.");
            header("Location: view_requests.php");
            exit();
        }

        $updateStmt = $pdo->prepare("
            UPDATE academic_requests 
            SET subject_code = ?, subject_name = ?, semester = ?, review_category = ?, justification = ?, updated_at = CURRENT_TIMESTAMP
            WHERE id = ? AND user_id = ?
        ");

        $updated = $updateStmt->execute([
            $subjectCode,
            $subjectName,
            $semester,
            $reviewCategory,
            $justification,
            $requestId,
            $currentUser['id']
        ]);

        if ($updated) {
            set_flash('success', "Academic review request #{$requestId} ({$subjectCode}) has been updated successfully.");
            header("Location: view_requests.php");
            exit();
        } else {
            $errors[] = 'Failed to update request due to an unexpected database error.';
        }
    }
}

$pageTitle = "Update Request #{$requestId}";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Update Academic Review Request</h1>
        <p class="page-subtitle">Modifying Request #<?php echo str_pad($requestId, 4, '0', STR_PAD_LEFT); ?> (Status: <span class="badge badge-pending">Pending</span>)</p>
    </div>
    <div>
        <a href="view_requests.php" class="btn btn-secondary">&larr; Back to Requests</a>
    </div>
</div>

<div style="max-width: 750px; margin: 0 auto;">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul style="margin-left: 1.25rem;">
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="update_request.php?id=<?php echo $requestId; ?>">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Student Matric Number</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($currentUser['matric_no']); ?>" readonly style="background-color: #f1f5f9;">
                </div>

                <div class="form-group">
                    <label class="form-label">Student Full Name</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($currentUser['full_name']); ?>" readonly style="background-color: #f1f5f9;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label" for="subject_code">Subject Code <span style="color:var(--danger)">*</span></label>
                    <input type="text" id="subject_code" name="subject_code" class="form-control" value="<?php echo htmlspecialchars($_POST['subject_code'] ?? $request['subject_code']); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="subject_name">Subject Name <span style="color:var(--danger)">*</span></label>
                    <input type="text" id="subject_name" name="subject_name" class="form-control" value="<?php echo htmlspecialchars($_POST['subject_name'] ?? $request['subject_name']); ?>" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label" for="semester">Academic Semester <span style="color:var(--danger)">*</span></label>
                    <select id="semester" name="semester" class="form-control" required>
                        <?php 
                        $currentSem = $_POST['semester'] ?? $request['semester'];
                        $semOptions = ['Semester 1 2026/2027', 'Semester 2 2025/2026', 'Semester 1 2025/2026'];
                        foreach ($semOptions as $opt): 
                        ?>
                            <option value="<?php echo $opt; ?>" <?php echo ($currentSem === $opt) ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="review_category">Review Category <span style="color:var(--danger)">*</span></label>
                    <select id="review_category" name="review_category" class="form-control" required>
                        <?php 
                        $currentCat = $_POST['review_category'] ?? $request['review_category'];
                        $catOptions = [
                            'Grade Remarking',
                            'Assignment Re-evaluation',
                            'Final Result Appeal',
                            'Exam Attendance Dispute',
                            'Course Exemption / Credit Transfer'
                        ];
                        foreach ($catOptions as $opt): 
                        ?>
                            <option value="<?php echo $opt; ?>" <?php echo ($currentCat === $opt) ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="justification">Detailed Justification & Reason <span style="color:var(--danger)">*</span></label>
                <textarea id="justification" name="justification" class="form-control" rows="5" required><?php echo htmlspecialchars($_POST['justification'] ?? $request['justification']); ?></textarea>
                <span class="form-hint">Clearly explain updates or corrections made to your original submission.</span>
            </div>

            <div class="form-group" style="margin-top: 1.5rem; display: flex; gap: 0.75rem;">
                <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.75rem;">
                    Save Changes
                </button>
                <a href="view_requests.php" class="btn btn-secondary" style="padding: 0.75rem 1.25rem;">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
