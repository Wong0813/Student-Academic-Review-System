# Student Academic Review System

**Group:** Group 3  
**Development Model:** Iterative Development Model (Iterations 1–5)  
**Technology Stack:** HTML5, CSS3, JavaScript, Bootstrap 5, PHP 8+, MySQL (PDO), Laragon

---

## A. System Overview

The **Student Academic Review System** is a web-based university faculty portal that enables students to submit formal requests to review academic records or administrative decisions, and enables faculty administrators to examine those requests and record official decisions with remarks.

### Objectives
- Provide secure, role-based access for **Students** and **Faculty Administrators**.
- Streamline submission, tracking, updating, and deletion of pending academic review requests.
- Maintain a transparent, auditable decision trail (`review_decisions`) with administrator remarks and timestamps.

### User Roles
- **Student:** Register, log in/out, view personal dashboard statistics, submit requests, view request history/details, edit or delete `Pending` requests, and view administrator decisions/remarks.
- **Administrator:** Log in/out, view system-wide dashboard statistics, search and filter all student requests, inspect full request details, and approve or reject `Pending` requests with mandatory remarks.

---

## B. Project Folder Structure

```text
Student Academic Review System/
├── admin/
│   ├── dashboard.php              # Administrator dashboard (live stats + latest 5 submissions)
│   ├── manage_requests.php        # Search & status filter table for all student requests
│   ├── process_decision.php       # Transactional POST + CSRF approve/reject handler
│   └── view_request.php           # Request details & approve/reject form
├── assets/
│   ├── css/style.css              # University-style theme & responsive layout styles
│   └── js/main.js                 # Validation, "Other" category toggle, char counter, confirmations
├── config/
│   └── database.php               # PDO MySQL connection configuration
├── database/
│   └── student_academic_review.sql# Database schema + seeded test accounts
├── docs/
│   └── TESTING_REPORT.md          # Functional, security, DB integrity & regression test report
├── includes/
│   ├── auth.php                   # Session cookies, login/logout, require_role() guards
│   ├── csrf.php                   # CSRF token generation & verification
│   ├── footer.php                 # Shared footer & Bootstrap 5 JS bundle
│   ├── functions.php              # Escaping e(), base_url(), flash messages, shared validation
│   └── header.php                 # Shared navbar with active-link state & flash alerts
├── student/
│   ├── dashboard.php              # Student dashboard (live stats + latest 5 requests)
│   ├── delete_request.php         # POST + CSRF delete handler for Pending requests
│   ├── edit_request.php           # Edit form for Pending requests
│   ├── my_requests.php            # Student request history + status filter
│   ├── submit_request.php         # Submit new academic review request
│   └── view_request.php           # Request details & administrator remarks
├── index.php                      # Entry point (redirects to login or role dashboard)
├── login.php                      # Shared login page for Students & Administrators
├── logout.php                     # POST + CSRF logout handler
├── register.php                   # Student self-registration page
└── README.md                      # System, installation & user documentation
```

---

## C. Functional Requirements Implementation

- **FR1 (Authentication):** Implemented in `login.php`, `register.php`, `logout.php`, and `includes/auth.php` using `password_hash()` / `password_verify()`, `session_regenerate_id(true)`, `HttpOnly`/`SameSite=Lax` cookies, and `require_role('student' | 'admin')`.
- **FR2 (Submit Academic Review Request):** Implemented in `student/submit_request.php` with Subject, Reference Code, Review Category (including conditional `Other` explanation), and Justification; generates unique `request_code` (`REQ-YYYY-XXXXXX`) and sets initial status to `Pending`.
- **FR3 (Delete Pending Request):** Implemented in `student/delete_request.php` (POST + CSRF + confirmation dialog) using conditional SQL `WHERE request_id = ? AND student_id = ? AND status = 'Pending'`.
- **FR4 (Update Pending Request):** Implemented in `student/edit_request.php` with pre-populated fields, shared validation, conditional SQL `UPDATE` restricted to owner + `Pending`, and preservation of `request_code`, `student_id`, `created_at`, and `status`.
- **FR5 (Administrator Approval or Rejection):** Implemented in `admin/manage_requests.php`, `admin/view_request.php`, and `admin/process_decision.php` using a PDO transaction (`SELECT ... FOR UPDATE`, `UPDATE review_requests`, `INSERT INTO review_decisions`) to prevent duplicate or concurrent decisions.

---

## D. Database Documentation (`student_academic_review`)

Defined in `database/student_academic_review.sql`:

1. **`users`**: `user_id` (PK), `full_name`, `email` (UNIQUE), `password`, `role` (`'student'` | `'admin'`), `created_at`.
2. **`review_requests`**: `request_id` (PK), `request_code` (UNIQUE), `student_id` (FK -> `users.user_id` `ON DELETE CASCADE`), `subject`, `reference_code`, `review_category`, `justification`, `status` (`'Pending'` | `'Approved'` | `'Rejected'`), `created_at`, `updated_at`.
3. **`review_decisions`**: `decision_id` (PK), `request_id` (FK -> `review_requests.request_id` `ON DELETE CASCADE`, UNIQUE), `admin_id` (FK -> `users.user_id` `ON DELETE RESTRICT`), `decision` (`'Approved'` | `'Rejected'`), `remarks`, `decision_date`.

---

## E. Installation Guide (Laragon)

1. **Start Laragon:** Open Laragon and click **Start All** to start Apache and MySQL.
2. **Import the Database:**
   - Open phpMyAdmin (`http://localhost/phpmyadmin`).
   - Click **Import**, choose `database/student_academic_review.sql`, and click **Go**.
3. **Configure Database Connection (if needed):**
   - Default settings in `config/database.php` are `DB_HOST = '127.0.0.1'`, `DB_NAME = 'student_academic_review'`, `DB_USER = 'root'`, `DB_PASS = ''` (Laragon defaults).
4. **Run the Application:**
   - Open `http://localhost/Student%20Academic%20Review%20System/` in your browser.
5. **Seeded Test Accounts:**
   - **Student:** `student@university.edu` / `Student@123`
   - **Administrator:** `admin@university.edu` / `Admin@123`

---

## F. User Guide

### For Students
1. Register via **Student Register** (or log in with the seeded student account).
2. On the **Student Dashboard**, click **Submit New Request**, fill in the subject, reference code, category, and justification, and submit.
3. View all submissions in **My Requests** and filter by `Pending`, `Approved`, or `Rejected`.
4. For `Pending` requests, use **Edit** to update details or **Delete** (with confirmation) to remove the request.
5. Once an administrator records a decision, open **View Details** to read the final status, decision date, and administrator remarks.

### For Administrators
1. Log in on `login.php` using an administrator account.
2. Use the **Administrator Dashboard** to monitor totals and jump directly to the **Pending Queue**.
3. Use **Manage Requests** to search by student name, request code, subject, or reference code, and filter by status.
4. Click **Review** on any `Pending` request, enter official remarks (5–1,000 characters), and click **Approve Request** or **Reject Request**.
