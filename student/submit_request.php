<?php
// student/submit_request.php - Member 2: Submit Academic Review Request
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';
require_role('student');

$currentUser = current_user();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjectCode = strtoupper(trim($_POST['subject_code'] ?? ''));
    $subjectName = trim($_POST['subject_name'] ?? '');
    $semester = trim($_POST['semester'] ?? '');
    $reviewCategory = trim($_POST['review_category'] ?? '');
    $justification = trim($_POST['justification'] ?? '');

    // Validation
    if (empty($subjectCode)) {
        $errors[] = 'Subject Code is required (e.g. DES3083).';
    }
    if (empty($subjectName)) {
        $errors[] = 'Subject Name is required.';
    }
    if (empty($semester)) {
        $errors[] = 'Academic Semester is required.';
    }
    if (empty($reviewCategory)) {
        $errors[] = 'Review Category must be selected.';
    }
    if (empty($justification) || strlen($justification) < 15) {
        $errors[] = 'Justification is required and must be at least 15 characters describing your reason.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO academic_requests 
            (user_id, matric_no, student_name, subject_code, subject_name, semester, review_category, justification, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')
        ");
        
        $success = $stmt->execute([
            $currentUser['id'],
            $currentUser['matric_no'],
            $currentUser['full_name'],
            $subjectCode,
            $subjectName,
            $semester,
            $reviewCategory,
            $justification
        ]);

        if ($success) {
            set_flash('success', "Academic review request for {$subjectCode} submitted successfully with 'Pending' status!");
            header("Location: view_requests.php");
            exit();
        } else {
            $errors[] = 'Failed to submit request due to a database error. Please try again.';
        }
    }
}

$pageTitle = 'Submit Academic Review Request';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Submit Academic Review Request</h1>
        <p class="page-subtitle">Fill in the subject details and justification for evaluation by the Academic Board</p>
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
        <form method="POST" action="submit_request.php">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label" for="matric_no">Student Matric Number</label>
                    <input type="text" id="matric_no" class="form-control" value="<?php echo htmlspecialchars($currentUser['matric_no']); ?>" readonly style="background-color: #f1f5f9;">
                </div>

                <div class="form-group">
                    <label class="form-label" for="student_name">Student Full Name</label>
                    <input type="text" id="student_name" class="form-control" value="<?php echo htmlspecialchars($currentUser['full_name']); ?>" readonly style="background-color: #f1f5f9;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label" for="subject_code">Subject Code <span style="color:var(--danger)">*</span></label>
                    <input type="text" id="subject_code" name="subject_code" class="form-control" placeholder="e.g. DES3083" value="<?php echo htmlspecialchars($_POST['subject_code'] ?? ''); ?>" required>
                    <span class="form-hint">Course code as listed in syllabus</span>
                </div>

                <div class="form-group">
                    <label class="form-label" for="subject_name">Subject Name <span style="color:var(--danger)">*</span></label>
                    <input type="text" id="subject_name" name="subject_name" class="form-control" placeholder="e.g. Systems Analysis and Design" value="<?php echo htmlspecialchars($_POST['subject_name'] ?? ''); ?>" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label" for="semester">Academic Semester <span style="color:var(--danger)">*</span></label>
                    <select id="semester" name="semester" class="form-control" required>
                        <option value="">-- Select Academic Semester --</option>
                        <option value="Semester 1 2026/2027" <?php echo (($_POST['semester'] ?? '') === 'Semester 1 2026/2027') ? 'selected' : ''; ?>>Semester 1 2026/2027</option>
                        <option value="Semester 2 2025/2026" <?php echo (($_POST['semester'] ?? '') === 'Semester 2 2025/2026') ? 'selected' : ''; ?>>Semester 2 2025/2026</option>
                        <option value="Semester 1 2025/2026" <?php echo (($_POST['semester'] ?? '') === 'Semester 1 2025/2026') ? 'selected' : ''; ?>>Semester 1 2025/2026</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="review_category">Review Category <span style="color:var(--danger)">*</span></label>
                    <select id="review_category" name="review_category" class="form-control" required>
                        <option value="">-- Select Review Category --</option>
                        <option value="Grade Remarking" <?php echo (($_POST['review_category'] ?? '') === 'Grade Remarking') ? 'selected' : ''; ?>>Grade Remarking</option>
                        <option value="Assignment Re-evaluation" <?php echo (($_POST['review_category'] ?? '') === 'Assignment Re-evaluation') ? 'selected' : ''; ?>>Assignment Re-evaluation</option>
                        <option value="Final Result Appeal" <?php echo (($_POST['review_category'] ?? '') === 'Final Result Appeal') ? 'selected' : ''; ?>>Final Result Appeal</option>
                        <option value="Exam Attendance Dispute" <?php echo (($_POST['review_category'] ?? '') === 'Exam Attendance Dispute') ? 'selected' : ''; ?>>Exam Attendance Dispute</option>
                        <option value="Course Exemption / Credit Transfer" <?php echo (($_POST['review_category'] ?? '') === 'Course Exemption / Credit Transfer') ? 'selected' : ''; ?>>Course Exemption / Credit Transfer</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="justification">Detailed Justification & Reason <span style="color:var(--danger)">*</span></label>
                <textarea id="justification" name="justification" class="form-control" rows="5" placeholder="Clearly describe why you are requesting an academic review, citing relevant coursework components, marks discrepancy, or mitigating circumstances..." required><?php echo htmlspecialchars($_POST['justification'] ?? ''); ?></textarea>
                <span class="form-hint">Minimum 15 characters. Be specific and accurate.</span>
            </div>

            <div class="form-group" style="margin-top: 1.5rem; display: flex; gap: 0.75rem;">
                <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.75rem;">
                    Submit Review Request
                </button>
                <a href="view_requests.php" class="btn btn-secondary" style="padding: 0.75rem 1.25rem;">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
