# Iteration 1 Documentation: Basic System Development
**Working Version:** 1.0  
**Phase:** Initial System Setup, Authentication & Core Request Submission  
**Target Delivery Date:** Week 2  

---

## 1. Objectives & Scope
The objective of Iteration 1 is to establish the core foundational architecture for the Student Academic Review System (SARS), create the shared database and base UI layouts, and deliver the minimum viable features:
1. **Member 1 (FR1):** User Login & Logout with session-based authentication.
2. **Member 2 (FR2):** Submit Academic Review Request with default `Pending` status.
3. **Member 3 (Basic Listing & Viewing):** View Academic Review Requests for authenticated students.
4. **Entire Team:** Initialize relational database schema (`users`, `academic_requests`), define styling and layout templates.

---

## 2. Design & Architecture (Iteration 1)

### 2.1 System Architecture
- **Pattern:** Model-View-Controller (MVC) oriented lightweight web architecture using PHP and SQLite/MySQL.
- **Directory Structure:**
  - `config/`: Connection (`db.php`) and session handling (`auth.php`).
  - `includes/`: Shared responsive `header.php` and `footer.php`.
  - `student/`: Student self-service pages (`dashboard.php`, `submit_request.php`, `view_requests.php`).
  - `assets/`: Custom modern CSS stylesheet and JS handlers.

### 2.2 Database Design (Initial Schema)
- **Table `users`:**
  - `id`, `username`, `password`, `full_name`, `role`, `matric_no`, `email`, `created_at`.
- **Table `academic_requests`:**
  - `id`, `user_id`, `matric_no`, `student_name`, `subject_code`, `subject_name`, `semester`, `review_category`, `justification`, `status` (DEFAULT 'Pending'), `created_at`, `updated_at`.

---

## 3. Development Activities

- **Member 1 (Login & Logout):**
  - Developed `login.php` with authentication checking against the `users` table.
  - Implemented secure password verification and role-based session initialization (`$_SESSION['user_id']`, `$_SESSION['role']`).
  - Developed `logout.php` to destroy session and cookie securely.
- **Member 2 (Submit Request):**
  - Built `student/submit_request.php` with input forms for Subject Code, Subject Name, Semester, Category, and Justification.
  - Implemented server-side validation ensuring justification length is adequate and subject codes are formatted properly.
  - Set default submission status to `Pending`.
- **Member 3 (View Requests):**
  - Developed `student/view_requests.php` and `student/dashboard.php`.
  - Filtered requests by `user_id` so students only see their own submissions.
  - Displayed status tags and submission timestamps.

---

## 4. Testing & Verification (Iteration 1)

| Test Case ID | Feature / Component | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-01** | Member 1: Valid Login | Enter valid credentials for student (`D20231106337` / `password123`) | Successfully redirects to Student Dashboard with welcome notice | Redirected correctly to `student/dashboard.php` | **PASS** |
| **TC-02** | Member 1: Invalid Login | Enter incorrect password for student account | Displays error alert: "Invalid Username or Password" | Error message displayed on page | **PASS** |
| **TC-03** | Member 1: Logout | Click logout button from navigation bar | Session destroyed; redirects to login page with notice | Redirected to `login.php` with info flash | **PASS** |
| **TC-04** | Member 2: Submit Request | Submit request for subject `DES3083` with valid justification | Record inserted into DB with status `Pending`; redirected to view page | Record added, status `Pending`, flash message shown | **PASS** |
| **TC-05** | Member 2: Form Validation | Submit form with blank Subject Code or justification < 15 chars | Form submission rejected with clear error prompts | Form rejected with validation alert | **PASS** |
| **TC-06** | Member 3: View Requests | Navigate to `student/view_requests.php` as student | Displays table of student's own requests; does not reveal other students' requests | Only own requests displayed | **PASS** |

---

## 5. Evaluation Findings & Shortcomings Identified

Upon team review and evaluation of Working Version 1.0, the following critical issues and feedback were noted:
1. **Inability to Correct Mistakes:** Students who made typographical errors or omitted vital details during submission had no way to edit their request.
2. **Inability to Cancel Requests:** If a student submitted a duplicate request or resolved their issue directly with their lecturer, they could not withdraw or delete their pending request.
3. **UI Improvements Needed:** Status tags were plain text and lacked color indicators. Mobile responsiveness needed refinement.
4. **Conclusion for Iteration 2:** The team must introduce **Update (Member 4)** and **Delete (Member 5)** functionalities in Iteration 2, with strict business rules that restrict these operations to `Pending` records only.
