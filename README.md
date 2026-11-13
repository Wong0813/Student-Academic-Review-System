# Student Academic Review System (SARS)
**Course:** DES3083 Systems Analysis and Design / Software Engineering Practice  
**University:** Universiti Pendidikan Sultan Idris (UPSI)  
**Development Methodology:** Iterative Enhancement Model (3 Documented Iterations)  
**GitHub Repository:** [https://github.com/Wong0813/Student-Academic-Review-System.git](https://github.com/Wong0813/Student-Academic-Review-System.git)

---

## 📖 Project Overview
The **Student Academic Review System (SARS)** is a centralized web-based platform designed to facilitate and formalize the academic review and appeals process between university students and academic review board administrators. Students can submit requests for grade remarking, assignment re-evaluations, exam attendance disputes, and result appeals, while administrators review cases and record official decisions with audit-compliant remarks.

---

## 👥 1. Six System Functions & Team Task Distribution

| Team Member | System Function | Lecturer Requirement | Description |
| :--- | :--- | :--- | :--- |
| **Member 1** | **User Login & Logout** | **FR1** | Secure authentication for students and administrators with role-based access control (RBAC). |
| **Member 2** | **Submit Academic Review Request** | **FR2** | Allow students to submit review requests specifying subject code, semester, review category, and justification (default `Pending`). |
| **Member 3** | **View Academic Review Requests** | **Basic Listing & Viewing** | Allow students to track their own submissions, inspect status changes, and view administrator feedback. |
| **Member 4** | **Update Academic Review Request** | **FR4** | Allow students to update and edit their submissions **exclusively while status is `Pending`**. |
| **Member 5** | **Delete Academic Review Request** | **FR3** | Allow students to delete and cancel their requests **exclusively while status is `Pending`** with confirmation safeguard. |
| **Member 6** | **Admin Review & Decision** | **FR5** | Allow administrators to review pending submissions, decide on `Approved` or `Rejected`, record official remarks, and lock records. |

> **Note on Requirement Mapping:**  
> `View Academic Review Requests` is the fundamental viewing feature required by the Common Business Rules to enable students to manage their submissions. Full CRUD lifecycle is partitioned among Members 2, 3, 4, and 5, complemented by Member 1 (Auth) and Member 6 (Governance).

---

## 🔄 2. Iterative Development Model (3 Iterations)

The development lifecycle is divided into three documented iterations, each encompassing **Design**, **Development**, **Testing**, and **Evaluation**:

```
Iteration 1: Basic System Development (v1.0)
 ├── Member 1: User Login & Logout (FR1)
 ├── Member 2: Submit Academic Review Request (FR2)
 ├── Member 3: View Academic Review Requests (Basic View)
 └── Team: Initial DB Schema & Base UI Layout
         │
         ▼ (Evaluation & Feedback: need edit/delete capabilities)
Iteration 2: Record Management (v2.0)
 ├── Member 4: Update Academic Review Request (FR4)
 ├── Member 5: Delete Academic Review Request (FR3)
 ├── Business Rules: Restrict edits/deletes to 'Pending' only
 └── Team: UI refinements, status badges & filter tabs
         │
         ▼ (Evaluation & Feedback: need admin evaluation & immutability)
Iteration 3: Admin Review & Improvement (v3.0 Final)
 ├── Member 6: Admin Review & Decision (FR5)
 ├── Workflow: Transition requests to 'Approved' / 'Rejected'
 ├── Integrity: Lock processed records against student modification
 └── Regression Testing: End-to-end validation of all 6 functions
```

Detailed documentation for each iteration can be found in the `docs/` folder:
- [Iteration 1 Documentation](docs/ITERATION_1.md)
- [Iteration 2 Documentation](docs/ITERATION_2.md)
- [Iteration 3 Documentation](docs/ITERATION_3.md)
- [Team Task Distribution](docs/TEAM_DISTRIBUTION.md)
- [Comprehensive Test Cases](docs/TEST_CASES.md)

---

## 🔒 3. Common Business Rules & Constraints

1. **Student Data Isolation:** Students can only view, edit, or delete requests associated with their own matric number / user account.
2. **State-Driven Modification Locking:**
   - When submitted, request status defaults to **`Pending`**.
   - **Update (FR4)** is strictly permitted only when status is **`Pending`**.
   - **Delete (FR3)** is strictly permitted only when status is **`Pending`**.
   - Once an administrator marks a request as **`Approved`** or **`Rejected`**, the record is **locked (`🔒 Processed`)** to guarantee academic record integrity.
3. **Role-Based Access Control (RBAC):** Students attempting to access administrator URLs are blocked and redirected.

---

## ⚡ 4. Quick Start & Setup Guide

### Option A: Run using PHP Built-in Server (Zero Configuration - Recommended)
1. Ensure PHP 8.x is installed on your machine.
2. Open terminal in the project root directory:
   ```bash
   php -S localhost:8000
   ```
3. Open your web browser and visit:  
   👉 **`http://localhost:8000`**  
   *(The system automatically initializes the SQLite database with default tables and demo seed data upon first visit!)*

### Option B: Run using XAMPP / Apache + MySQL
1. Copy the project folder into your XAMPP `htdocs` directory: `C:\xampp\htdocs\SARS`.
2. Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. Create a database named `student_academic_review` in phpMyAdmin.
4. Import `database/schema.sql`.
5. Open `config/db.php` and set `$DB_DRIVER = 'mysql';`.
6. Visit `http://localhost/SARS` in your browser.

---

## 🔑 5. Demo Accounts

| Role | Username / Matric No | Password | Description |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin` | `admin123` | Academic Review Board Admin (Review & Decisions) |
| **Student** | `D20231106337` | `password123` | Wong Chun Liang (Sample Student Account) |
| **Student** | `D20231106001` | `password123` | Nurul Aisyah (Sample Student Account) |
| **Student** | `D20231106002` | `password123` | Muhammad Farhan (Sample Student Account) |

*(Quick-Fill demo buttons are also provided on the login page for rapid testing!)*

---

## 🧪 6. Automated Testing & Verification

Run the automated test runner from your command terminal:
```bash
php tests/system_test.php
```

**Test Output:**
```
========================================================
 STUDENT ACADEMIC REVIEW SYSTEM - AUTOMATED TEST RUNNER 
========================================================
[PASS] Database connection is active
[PASS] Required tables 'users' and 'academic_requests' exist
[PASS] Admin user exists in database
[PASS] Admin password verification succeeds
[PASS] Student user 'D20231106337' exists in database
[PASS] Student password verification succeeds
[PASS] Member 2: Student can submit review request with Pending status
[PASS] Member 3: Student can view their submitted request
[PASS] Member 3: Submitted request initial status is 'Pending'
[PASS] Member 4: Student can update their request while status is 'Pending'
[PASS] Member 6: Admin can review pending request and set status to 'Approved'
[PASS] Business Rule: Updating an 'Approved' request is blocked (rows affected = 0)
[PASS] Business Rule: Deleting an 'Approved' request is blocked (rows affected = 0)
[PASS] Member 5: Student can delete their request while status is 'Pending'

========================================================
TEST RESULTS: Passed: 14 | Failed: 0
ALL SYSTEM TESTS PASSED SUCCESSFULLY! ✅
========================================================
```

---

## 📂 7. Project Directory Structure

```
Student-Academic-Review-System/
├── assets/
│   ├── css/
│   │   └── style.css            # Custom responsive modern stylesheet
│   └── js/
│       └── app.js               # Frontend helper scripts (delete confirm, alerts)
├── config/
│   ├── auth.php                 # Member 1: Authentication & session management
│   └── db.php                   # Database connection (SQLite auto-init & MySQL toggle)
├── database/
│   ├── database.sqlite          # Auto-generated SQLite database (git-ignored)
│   └── schema.sql               # MySQL/SQLite DDL & seed data script
├── docs/
│   ├── ITERATION_1.md           # Iteration 1 development & evaluation documentation
│   ├── ITERATION_2.md           # Iteration 2 record management & revision logs
│   ├── ITERATION_3.md           # Iteration 3 admin review & regression testing
│   ├── TEAM_DISTRIBUTION.md     # Team task distribution & FR mapping
│   └── TEST_CASES.md            # Comprehensive test matrix (TC-01 to TC-20)
├── includes/
│   ├── footer.php               # Shared footer template
│   └── header.php               # Shared navigation & alert display
├── admin/
│   ├── dashboard.php            # Member 6: Administrator dashboard & metrics
│   ├── request_detail.php       # Member 6: Review & decision action form
│   └── review_requests.php      # Member 6: Submissions queue & filtering
├── student/
│   ├── dashboard.php            # Student dashboard overview
│   ├── delete_request.php       # Member 5: Delete request (Pending only)
│   ├── submit_request.php       # Member 2: Submit academic review request
│   ├── update_request.php       # Member 4: Update request (Pending only)
│   └── view_requests.php        # Member 3: View personal requests & status
├── tests/
│   └── system_test.php          # Automated PHP CLI regression test suite
├── .gitignore                   # Git ignore file
├── index.php                    # Routing entry point
├── login.php                    # Member 1: User login
├── logout.php                   # Member 1: User logout
└── README.md                    # Project documentation
```
