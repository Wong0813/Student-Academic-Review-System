# Testing & Security Audit Report

**Project:** Student Academic Review System  
**Environment:** Laragon (Apache + PHP 8.4.12 + MySQL)  
**Test Execution Date:** 2026-12-20

---

## 1. Automated Functional & Regression Test Report

All automated tests were executed via HTTP requests (`curl.exe`) against `http://localhost/Student%20Academic%20Review%20System/` connected to the live `student_academic_review` MySQL database, followed by `php -l` syntax verification across all 20 PHP files.

| Test ID | Test Description | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| **T-01** | PHP syntax check (`php -l` on all 20 `.php` files) | Zero syntax errors | All 20 files reported `No syntax errors detected` | Pass |
| **T-02** | Student registration (`register.php`) | New student created with hashed password and redirected to login | Redirected to `login.php` with `Registration successful` flash | Pass |
| **T-03** | Student login & active navbar (`login.php`) | Redirects to `student/dashboard.php` with active nav link | Landed on `Student Dashboard` with `active fw-semibold` nav link | Pass |
| **T-04** | Submit valid review request (`student/submit_request.php`) | Saves row with unique `request_code` and `Pending` status | Redirected to `student/view_request.php?id=...` with `Pending` status | Pass |
| **T-05** | Empty & invalid form submission | Server-side validation rejects invalid/empty input | Validation error messages displayed for subject, reference code, category, justification | Pass |
| **T-06** | View student request history (`student/my_requests.php`) | Displays only the logged-in student's requests | Submitted request appeared in table; isolated from other students | Pass |
| **T-07** | Edit pending request (`student/edit_request.php`) | Updates fields, updates `updated_at`, preserves `request_code` & `created_at` | `updated successfully` flash; DB verified `created_at` & `request_code` unchanged | Pass |
| **T-08** | Delete pending request (`student/delete_request.php`) | Removes row from MySQL and redirects to `my_requests.php` | `has been deleted` flash; `SELECT COUNT(*) = 0` in MySQL | Pass |
| **T-09** | Edit/Delete blocked on Approved & Rejected requests | Server blocks modification/deletion of processed requests | Rejected with `Only Pending requests can be edited/deleted` | Pass |
| **T-10** | Student data isolation (`view_request.php`, `edit_request.php`, `delete_request.php`) | Student 2 cannot view, edit, or delete Student 1's requests | Blocked with `do not have permission` | Pass |
| **T-11** | Admin login & live dashboard statistics (`admin/dashboard.php`) | Displays live MySQL counts and recent submissions | Dashboard `Total Requests` matched `SELECT COUNT(*) FROM review_requests` | Pass |
| **T-12** | Admin multi-student list, search & status filter (`admin/manage_requests.php`) | Search by student name/code and status filter return matching rows | Matched `Regression Student`, `Maya Lin`, `request_code`, and `Approved` filter | Pass |
| **T-13** | Admin approve & reject with remarks (`admin/process_decision.php`) | Transaction updates `review_requests.status` and inserts `review_decisions` | Status updated and `review_decisions` recorded `admin_id`, `decision`, `remarks`, `decision_date` | Pass |
| **T-14** | Prevent duplicate admin decision | Second decision on processed request is blocked | Blocked with `already been Approved` | Pass |
| **T-15** | Student views final decision & remains read-only | Student sees remarks/decision; Edit/Delete buttons hidden & blocked | Remarks displayed; Edit/Delete hidden and blocked on server | Pass |
| **T-16** | Logout & session destruction (`logout.php`) | Redirects to `login.php` and blocks subsequent protected access | `302` to `login.php`; subsequent `admin/dashboard.php` returned `302` | Pass |

*(Note: Manual browser visual inspection across desktop, tablet, and mobile viewports and screenshot capture should be performed by the user in Laragon, as CLI testing verified HTTP/HTML/DB behavior without a headless browser.)*

---

## 2. Security Audit Summary

| Security Area | Verification Result | Implementation Details |
|---|---|---|
| **Password Hashing** | Verified | `password_hash(..., PASSWORD_DEFAULT)` on registration and seed accounts; `password_verify()` on login. |
| **Session Security** | Verified | `HttpOnly` + `SameSite=Lax` cookie params and `session_regenerate_id(true)` on login in `includes/auth.php`. |
| **SQL Injection** | Verified | All parameterized queries use PDO prepared statements with `ATTR_EMULATE_PREPARES => false`. |
| **XSS Prevention** | Verified | All user-supplied output escaped via `e()` (`htmlspecialchars(..., ENT_QUOTES \| ENT_SUBSTITUTE, 'UTF-8')`). |
| **CSRF Protection** | Verified | `csrf_field()` + `verify_csrf()` (`hash_equals`) enforced on all POST forms; invalid tokens rejected in tests. |
| **Access Control (RBAC)** | Verified | `require_role('student')` and `require_role('admin')` enforced on every protected page; SQL queries scope student actions by `student_id`. |
| **Concurrency / Integrity** | Verified | `admin/process_decision.php` wraps `SELECT ... FOR UPDATE`, `UPDATE`, and `INSERT` in a PDO transaction. |

---

## 3. Database Integrity Verification

Verified via `information_schema.TABLE_CONSTRAINTS` on `student_academic_review`:
- `users`: `PRIMARY KEY (user_id)`, `UNIQUE KEY uq_users_email (email)`
- `review_requests`: `PRIMARY KEY (request_id)`, `UNIQUE KEY uq_review_requests_code (request_code)`, `FOREIGN KEY fk_review_requests_student (student_id -> users.user_id)`
- `review_decisions`: `PRIMARY KEY (decision_id)`, `UNIQUE KEY uq_review_decisions_request (request_id)`, `FOREIGN KEY fk_review_decisions_request (request_id -> review_requests.request_id)`, `FOREIGN KEY fk_review_decisions_admin (admin_id -> users.user_id)`
