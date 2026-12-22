<?php
/**
 * Edit Pending Academic Review Request (Student Only)
 * Iteration 3: FR4
 */

define('APP_RUNNING', true);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role('student');
$user = current_user();
$categories = get_review_categories();

$requestId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$requestId || $requestId <= 0) {
    $requestId = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
}

if (!$requestId || $requestId <= 0) {
    set_flash('danger', 'Invalid request identifier.');
    redirect('student/my_requests.php');
}

$pdo = getPDO();
$stmt = $pdo->prepare(
    'SELECT request_id, request_code, student_id, subject, reference_code, review_category, justification, status, created_at, updated_at
     FROM review_requests
     WHERE request_id = ? AND student_id = ?
     LIMIT 1'
);
$stmt->execute([$requestId, $user['user_id']]);
$request = $stmt->fetch();

if (!$request) {
    set_flash('danger', 'Request not found or you do not have permission to edit it.');
    redirect('student/my_requests.php');
}

if ($request['status'] !== 'Pending') {
    set_flash('danger', 'Only Pending requests can be edited. This request has already been ' . $request['status'] . '.');
    redirect('student/view_request.php?id=' . $requestId);
}

$parsedCategory   = parse_review_category($request['review_category']);
$subject          = $request['subject'];
$referenceCode    = $request['reference_code'];
$selectedCategory = $parsedCategory['selected_category'];
$otherCategory    = $parsedCategory['other_category'];
$justification    = $request['justification'];
$errors           = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid security token. Please refresh the page and try again.';
    } else {
        $validated        = validate_review_request_input($_POST);
        $errors           = $validated['errors'];
        $subject          = $validated['subject'];
        $referenceCode    = $validated['reference_code'];
        $selectedCategory = $validated['selected_category'];
        $otherCategory    = $validated['other_category'];
        $finalCategory    = $validated['final_category'];
        $justification    = $validated['justification'];

        if (empty($errors)) {
            try {
                // Prevent duplicate Pending request for another record with same subject & reference code
                $dupStmt = $pdo->prepare(
                    'SELECT request_code FROM review_requests
                     WHERE student_id = ? AND subject = ? AND reference_code = ? AND status = ? AND request_id != ?
                     LIMIT 1'
                );
                $dupStmt->execute([$user['user_id'], $subject, $referenceCode, 'Pending', $requestId]);
                $existing = $dupStmt->fetch();

                if ($existing) {
                    $errors[] = 'You already have another Pending review request (' . $existing['request_code'] . ') for this subject and reference code.';
                } else {
                    // Conditional update: enforces ownership AND status = 'Pending' at the SQL level
                    $updateStmt = $pdo->prepare(
                        'UPDATE review_requests
                         SET subject = ?, reference_code = ?, review_category = ?, justification = ?, updated_at = CURRENT_TIMESTAMP
                         WHERE request_id = ? AND student_id = ? AND status = ?'
                    );
                    $updateStmt->execute([
                        $subject,
                        $referenceCode,
                        $finalCategory,
                        $justification,
                        $requestId,
                        $user['user_id'],
                        'Pending',
                    ]);

                    if ($updateStmt->rowCount() === 0) {
                        set_flash('danger', 'Unable to update request. It may have already been reviewed.');
                        redirect('student/view_request.php?id=' . $requestId);
                    }

                    set_flash('success', 'Request ' . $request['request_code'] . ' has been updated successfully.');
                    redirect('student/view_request.php?id=' . $requestId);
                }
            } catch (PDOException $e) {
                error_log('Request update failed: ' . $e->getMessage());
                $errors[] = 'A database error occurred while updating your request. Please try again.';
            }
        }
    }
}

$pageTitle = 'Edit Request ' . $request['request_code'];
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Edit Request: <?= e($request['request_code']) ?></h1>
        <p class="text-muted mb-0">Update the details of your pending academic review request.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= e(base_url('student/view_request.php?id=' . $requestId)) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Details
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <span class="fw-semibold">
                    Request Code: <code><?= e($request['request_code']) ?></code>
                </span>
                <span class="badge <?= e(status_badge_class($request['status'])) ?>">
                    <?= e($request['status']) ?>
                </span>
            </div>
            <div class="card-body p-4 p-md-5">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-1"></i>Please fix the following errors:</div>
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= e(base_url('student/edit_request.php?id=' . $requestId)) ?>" method="POST" class="needs-validation prevent-double-submit" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="request_id" value="<?= (int) $requestId ?>">

                    <div class="mb-3">
                        <label for="subject" class="form-label fw-medium">
                            Subject / Academic Record Name <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            class="form-control"
                            id="subject"
                            name="subject"
                            value="<?= e($subject) ?>"
                            minlength="3"
                            maxlength="150"
                            required
                            autofocus
                        >
                        <div class="form-text">3 to 150 characters.</div>
                        <div class="invalid-feedback">Please enter a subject name (3 to 150 characters).</div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="reference_code" class="form-label fw-medium">
                                Reference Code <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control"
                                id="reference_code"
                                name="reference_code"
                                value="<?= e($referenceCode) ?>"
                                minlength="2"
                                maxlength="50"
                                required
                            >
                            <div class="form-text">Course code.</div>
                            <div class="invalid-feedback">Please enter a valid reference code (2 to 50 characters).</div>
                        </div>

                        <div class="col-md-6">
                            <label for="review_category" class="form-label fw-medium">
                                Review Category <span class="text-danger">*</span>
                            </label>
                            <select
                                class="form-select"
                                id="review_category"
                                name="review_category"
                                required
                            >
                                <option value="">-- Select a category --</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= e($category) ?>" <?= $selectedCategory === $category ? 'selected' : '' ?>>
                                        <?= e($category) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Please select a review category.</div>
                        </div>
                    </div>

                    <div class="mb-3 <?= $selectedCategory === 'Other' ? '' : 'd-none' ?>" id="otherCategoryGroup">
                        <label for="other_category" class="form-label fw-medium">
                            Specify Other Category <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            class="form-control"
                            id="other_category"
                            name="other_category"
                            value="<?= e($otherCategory) ?>"
                            minlength="3"
                            maxlength="80"
                            <?= $selectedCategory === 'Other' ? 'required' : '' ?>
                        >
                        <div class="form-text">3 to 80 characters.</div>
                        <div class="invalid-feedback">Please explain your review category (3 to 80 characters).</div>
                    </div>

                    <div class="mb-4">
                        <label for="justification" class="form-label fw-medium">
                            Justification / Explanation <span class="text-danger">*</span>
                        </label>
                        <textarea
                            class="form-control"
                            id="justification"
                            name="justification"
                            rows="5"
                            minlength="20"
                            maxlength="2000"
                            required
                        ><?= e($justification) ?></textarea>
                        <div class="d-flex justify-content-between form-text">
                            <span>Minimum 20 characters, maximum 2,000 characters.</span>
                            <span id="justificationCounter">0 / 2000</span>
                        </div>
                        <div class="invalid-feedback">Please provide a justification of at least 20 characters.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= e(base_url('student/view_request.php?id=' . $requestId)) ?>" class="btn btn-light border">Cancel</a>
                        <button type="submit" class="btn btn-university px-4 fw-semibold">
                            <i class="bi bi-save me-1"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
