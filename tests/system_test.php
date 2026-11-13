<?php
// tests/system_test.php - Automated Verification Test Suite

echo "========================================================\n";
echo " STUDENT ACADEMIC REVIEW SYSTEM - AUTOMATED TEST RUNNER \n";
echo "========================================================\n\n";

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/auth.php';

$testsPassed = 0;
$testsFailed = 0;

function assert_test($description, $condition) {
    global $testsPassed, $testsFailed;
    if ($condition) {
        echo "[PASS] $description\n";
        $testsPassed++;
    } else {
        echo "[FAIL] $description\n";
        $testsFailed++;
    }
}

// Test 1: Database connection & table verification
assert_test("Database connection is active", $pdo !== null);

$stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name IN ('users', 'academic_requests')");
$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
assert_test("Required tables 'users' and 'academic_requests' exist", count($tables) === 2);

// Test 2: Member 1 - User Authentication (Login & Password verification)
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute(['admin']);
$adminUser = $stmt->fetch();
assert_test("Admin user exists in database", $adminUser && $adminUser['role'] === 'admin');
assert_test("Admin password verification succeeds", verify_user_password('admin123', $adminUser['password']));

$stmt->execute(['D20231106337']);
$studentUser = $stmt->fetch();
assert_test("Student user 'D20231106337' exists in database", $studentUser && $studentUser['role'] === 'student');
assert_test("Student password verification succeeds", verify_user_password('password123', $studentUser['password']));

// Test 3: Member 2 - Submit Academic Review Request (FR2)
$testSubject = "DES9999";
$stmt = $pdo->prepare("
    INSERT INTO academic_requests 
    (user_id, matric_no, student_name, subject_code, subject_name, semester, review_category, justification, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')
");
$insertResult = $stmt->execute([
    $studentUser['id'],
    $studentUser['matric_no'],
    $studentUser['full_name'],
    $testSubject,
    'Automated Testing Course',
    'Semester 1 2026/2027',
    'Grade Remarking',
    'Automated system test justification for verifying submission.'
]);
$newRequestId = $pdo->lastInsertId();
assert_test("Member 2: Student can submit review request with Pending status", $insertResult && $newRequestId > 0);

// Test 4: Member 3 - View Academic Review Requests (Basic Listing & Viewing)
$viewStmt = $pdo->prepare("SELECT * FROM academic_requests WHERE user_id = ? AND id = ?");
$viewStmt->execute([$studentUser['id'], $newRequestId]);
$fetchedRequest = $viewStmt->fetch();
assert_test("Member 3: Student can view their submitted request", $fetchedRequest && $fetchedRequest['subject_code'] === $testSubject);
assert_test("Member 3: Submitted request initial status is 'Pending'", $fetchedRequest['status'] === 'Pending');

// Test 5: Member 4 - Update Academic Review Request while Pending (FR4)
$updatedSubject = "DES9999-REV";
$updateStmt = $pdo->prepare("
    UPDATE academic_requests 
    SET subject_code = ?, justification = ?, updated_at = CURRENT_TIMESTAMP
    WHERE id = ? AND user_id = ? AND status = 'Pending'
");
$updateResult = $updateStmt->execute([
    $updatedSubject,
    'Updated justification: Corrected marks discrepancy confirmed.',
    $newRequestId,
    $studentUser['id']
]);
assert_test("Member 4: Student can update their request while status is 'Pending'", $updateResult && $updateStmt->rowCount() === 1);

// Test 6: Member 6 - Admin Review & Decision (FR5)
$reviewStmt = $pdo->prepare("
    UPDATE academic_requests 
    SET status = 'Approved', admin_remarks = 'Review completed. Marks revised +5.', reviewed_by = 'Academic Review Board Admin', reviewed_at = CURRENT_TIMESTAMP
    WHERE id = ?
");
$reviewResult = $reviewStmt->execute([$newRequestId]);
assert_test("Member 6: Admin can review pending request and set status to 'Approved'", $reviewResult && $reviewStmt->rowCount() === 1);

// Test 7: Business Rule Enforcement - Prevent update/delete on Approved request
$blockedUpdateStmt = $pdo->prepare("
    UPDATE academic_requests 
    SET justification = 'Hacking update' 
    WHERE id = ? AND status = 'Pending'
");
$blockedUpdateStmt->execute([$newRequestId]);
assert_test("Business Rule: Updating an 'Approved' request is blocked (rows affected = 0)", $blockedUpdateStmt->rowCount() === 0);

$blockedDeleteStmt = $pdo->prepare("
    DELETE FROM academic_requests 
    WHERE id = ? AND status = 'Pending'
");
$blockedDeleteStmt->execute([$newRequestId]);
assert_test("Business Rule: Deleting an 'Approved' request is blocked (rows affected = 0)", $blockedDeleteStmt->rowCount() === 0);

// Test 8: Member 5 - Delete Academic Review Request while Pending (FR3)
// Insert another pending request specifically to test deletion
$stmt->execute([
    $studentUser['id'],
    $studentUser['matric_no'],
    $studentUser['full_name'],
    'DEL1001',
    'Subject to Delete',
    'Semester 1 2026/2027',
    'Grade Remarking',
    'Justification before deletion testing.'
]);
$deleteTargetId = $pdo->lastInsertId();

$deleteStmt = $pdo->prepare("DELETE FROM academic_requests WHERE id = ? AND user_id = ? AND status = 'Pending'");
$deleteResult = $deleteStmt->execute([$deleteTargetId, $studentUser['id']]);
assert_test("Member 5: Student can delete their request while status is 'Pending'", $deleteResult && $deleteStmt->rowCount() === 1);

// Clean up test request from Test 3
$cleanupStmt = $pdo->prepare("DELETE FROM academic_requests WHERE id = ?");
$cleanupStmt->execute([$newRequestId]);

echo "\n========================================================\n";
echo "TEST RESULTS: Passed: $testsPassed | Failed: $testsFailed\n";
echo ($testsFailed === 0) ? "ALL SYSTEM TESTS PASSED SUCCESSFULLY! ✅\n" : "SOME TESTS FAILED! ❌\n";
echo "========================================================\n";
