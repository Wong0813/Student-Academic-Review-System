# SOFTWARE REQUIREMENT SPECIFICATION (SRS)
## Version 1.0

### STUDENT ACADEMIC REVIEW SYSTEM

**Faculty:** Faculty of Computing & Meta-Technology (FKMT), UPSI  
**Group:** Group 3  
**Leader Name:** [Enter Group Leader Name]

| TEAM MEMBER NAMES | MATRIC NUMBER |
|---|---|
| [Member 1 Name] | [Matric Number] |
| [Member 2 Name] | [Matric Number] |
| [Member 3 Name] | [Matric Number] |
| [Member 4 Name] | [Matric Number] |
| [Member 5 Name] | [Matric Number] |

---

## REVISION HISTORY & DOCUMENT APPROVAL

### REVISION HISTORY

| DATE | VERSION | AUTHOR | REVISION DETAILS |
|---|---|---|---|
| 20/12/2026 | Version 1.0 | Group 3 | Initial complete SRS based on Iterative Development Model (Iterations 1–5 & Online Deployment) |

### DOCUMENT APPROVAL

The following Software Requirements and Specification has been accepted and approved by the following:

| SIGNATURE | NAME | DATE |
|---|---|---|
| | [Group Leader Name] | 22.12.2026 |
| | [Lecturer / Supervisor Name] | |

| DOCUMENT IDENTIFICATION | |
|---|---|
| **APPLICATION NAME** | STUDENT ACADEMIC REVIEW SYSTEM |
| **VERSION** | 1.0 |

---

## TABLE OF CONTENTS

- REVISION HISTORY & DOCUMENT APPROVAL
- 1.0 INTRODUCTION
  - 1.1 Purpose
  - 1.2 Scope
  - 1.3 Definition, Acronyms, and Abbreviations
  - 1.4 References
  - 1.5 Overview
- 2.0 GENERAL DESCRIPTION
  - 2.1 Product Perspective
  - 2.2 Product Function
  - 2.3 User Characteristic
    - 2.3.1 User Classes Definition
    - 2.3.2 User Access Function
  - 2.4 General Constraints, Assumptions, and Dependencies
- 3.0 SPECIFIC REQUIREMENTS
  - 3.1 External Interface Requirement
    - 3.1.1 System Interface
    - 3.1.2 Hardware Interface
    - 3.1.3 Communication Interface
  - 3.2 User Interface
    - 3.2.1 Screen Flow (Wireframe) Diagram & Descriptions
      - 3.2.1.1 Screen Flow Diagram for Authentication (Register, Login, Logout)
      - 3.2.1.2 Screen Flow Diagram for Student Request Submission & Tracking
      - 3.2.1.3 Screen Flow Diagram for Student Request Management (Edit & Delete)
      - 3.2.1.4 Screen Flow Diagram for Administrator Management & Student Approval
  - 3.3 Functional Requirements
  - 3.4 Use Cases
    - 3.4.1 Use Case Diagram
      - 3.4.1.1 Top Level Use Case Diagram
      - 3.4.1.2 Use Case Diagram for Authentication Subsystem
      - 3.4.1.3 Use Case Diagram for Student Request Subsystem
      - 3.4.1.4 Use Case Diagram for Administrator Management Subsystem
    - 3.4.2 Use Case Descriptions (`UC001` – `UC013`)
  - 3.5 Structural (Classes / Data) Requirements
    - 3.5.1 Class Diagram
    - 3.5.2 Logical Database
  - 3.6 Behavioural Requirements
    - 3.6.1 Activity Diagrams
  - 3.7 Design Constraints Requirements
  - 3.8 Quality Requirements

---

## 1.0 INTRODUCTION

This section provides the purpose of this document and includes a compilation of definitions, acronyms, and abbreviations to enhance clarity and comprehension. It also offers an overview and scope description of the contents outlined in this Software Requirement Specification (SRS) document.

### 1.1 Purpose
The Software Requirement Specification (SRS) document for the **Student Academic Review System** is crafted with the intention of providing detailed references for developers, project managers, and stakeholders involved in the development process. It serves as a communication bridge, ensuring a shared understanding of the application's features, functionalities, and constraints, catering to both technical and non-technical audiences.

### 1.2 Scope
The **Student Academic Review System** is a web-based application designed for the **Faculty of Computing & Meta-Technology (FKMT)** to streamline the submission and processing of academic review requests. It features:
- Student registration (subject to administrator approval), login, and role-based access control.
- Submission of academic review requests (e.g., Grade Appeal, Examination Result Review, Academic Record Review, Academic Administrative Decision, or Other).
- Student request history, request details, and editing or deleting `Pending` requests.
- Administrator dashboard, search and status filtering, approval/rejection of `Pending` requests with mandatory remarks, and approval/rejection of new student accounts.

### 1.3 Definition, Acronyms, and Abbreviations

*Table 1.1: Definitions, Acronyms, and Abbreviations of Student Academic Review System*

| Term | Definition |
|---|---|
| **SRS** | Software Requirement Specification document detailing system requirements. |
| **FKMT** | Faculty of Computing & Meta-Technology. |
| **Student** | Registered and approved university student who submits and tracks academic review requests. |
| **Administrator (Admin)** | Authorised faculty staff member who reviews student accounts and processes academic review requests. |
| **PDO** | PHP Data Objects, used for secure prepared-statement database access. |
| **CSRF** | Cross-Site Request Forgery, mitigated via per-session cryptographic tokens. |
| **RBAC** | Role-Based Access Control separating Student and Administrator permissions. |

### 1.4 References
1. Group 3. (2026). *Student Academic Review System — System & Installation Guide (`README.md`)*.
2. Group 3. (2026). *Student Academic Review System — Testing & Security Audit Report (`docs/TESTING_REPORT.md`)*.
3. Group 3. (2026). *Student Academic Review System — Online Deployment Guide (`docs/DEPLOYMENT_GUIDE.md`)*.
4. IEEE Std 830-1998. *IEEE Recommended Practice for Software Requirements Specifications*.

### 1.5 Overview
The remaining sections of this document provide a comprehensive description of the system. Section 2 discusses the product's perspective, functions, user characteristics, general constraints, assumptions, and dependencies. Section 3 details specific requirements including external interfaces, user interfaces (screen flows and UI specifications), functional requirements, use case diagrams and descriptions, class and logical database models, activity diagrams, design constraints, and quality requirements.

---

## 2.0 GENERAL DESCRIPTION

This chapter provides a comprehensive overview of the **Student Academic Review System**, detailing its operational environment, user characteristics, constraints, assumptions, and dependencies.

### 2.1 Product Perspective

![Figure 1.0 Product Perspective for Student Academic Review System](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/diag_product_perspective.png)

*Figure 1.0: Product Perspective*

The **Student Academic Review System** is a centralized web-based academic review platform designed for FKMT students and faculty administrators. It acts as a bridge between students and administrative staff, replacing manual paper or email appeals with a structured, auditable workflow. As a responsive Bootstrap 5 web application hosted online (`https://student-academic-review-system.freehosting.dev/`) and runnable locally on Laragon, it guarantees compatibility across desktop, tablet, and mobile browsers.

### 2.2 Product Function
The system integrates four core modules:
1. **Authentication & Account Approval Module:** Enables new students to register (`Pending` status), administrators to approve or reject new student registrations, and approved users (students and administrators) to log in and log out securely.
2. **Academic Review Request Submission Module:** Enables authenticated students to submit review requests containing Subject Name, Reference Code (Course Code), Review Category (with conditional `Other` explanation), and Justification. Each request receives a unique `request_code` (`REQ-YYYY-XXXXXX`) and starts as `Pending`.
3. **Student Request Management Module:** Enables students to view live dashboard statistics, browse request history with status filters, inspect request details and administrator remarks, and edit or delete their own `Pending` requests.
4. **Administrator Management Module:** Enables administrators to view system-wide statistics, search and filter all student requests, inspect full request details, and approve or reject `Pending` requests with mandatory remarks inside a database transaction.

### 2.3 User Characteristic

#### 2.3.1 User Classes Definition

*Table 2.1: User classes definition table*

| UserClass / Type | Description |
|---|---|
| **Student** | Primary users who register for an account (pending admin approval), log in, submit academic review requests, view their request history and dashboard statistics, edit or delete `Pending` requests, and view administrator decisions and remarks. Students cannot access administrator pages or other students' requests. |
| **Administrator (Admin)** | Authorised faculty staff responsible for overseeing the system. They approve or reject new student registrations, view all submitted review requests, search and filter requests, examine details, and approve or reject `Pending` requests with remarks. |

#### 2.3.2 User Access Function

*Table 2.2: User Access Function Table*

| FUNCTION | | STUDENTS | ADMIN |
|---|---|---|---|
| **Authentication Function** | Register (Sign Up) | / | |
| | Log In | / | / |
| | Log Out | / | / |
| **Student Account Management** | Approve / Reject New Student Account | | / |
| **Academic Review Request** | View Dashboard Statistics | / | / |
| | Submit Review Request | / | |
| | View Own Request History & Details | / | |
| | Edit Pending Request | / | |
| | Delete Pending Request | / | |
| | View All Student Requests (Search & Filter) | | / |
| | Approve / Reject Pending Request | | / |

### 2.4 General Constraints, Assumptions, and Dependencies

*Table 2.3: General Constraints for Student Academic Review System*

| CR_ID | CONSTRAINTS REQUIREMENTS |
|---|---|
| **CR001** | Users **must** have an active internet connection (or local Laragon server) to access the web application. |
| **CR002** | The user interface **must** be simple, responsive, and intuitive using Bootstrap 5. |
| **CR003** | Users cannot access protected pages without valid credentials; role-based permissions **must** strictly separate Student and Admin access. |
| **CR004** | Newly registered student accounts **must** remain `Pending` until approved by an Administrator before login is permitted. |
| **CR005** | Only requests with `Pending` status **may** be edited or deleted by the owning student, or processed by an administrator. |
| **CR006** | All state-changing POST forms **must** be protected by CSRF tokens and server-side input validation. |
| **CR007** | All database queries **must** use PDO prepared statements (`ATTR_EMULATE_PREPARES => false`) to prevent SQL injection. |
| **CR008** | Sensitive configuration files (`config/`, `includes/`, `.env`, `.sql`) **must** be blocked from direct public HTTP access. |

#### Assumptions and Dependencies
1. Users access the system via a modern web browser with JavaScript and cookies enabled.
2. On local development, Laragon (Apache + PHP 8.1+ + MySQL) is running with `student_academic_review` imported.
3. On live hosting (InfinityFree), PHP 8.4, MySQL (`if0_43739965_review`), and `htdocs/config/production.php` are configured.

---

## 3.0 SPECIFIC REQUIREMENTS

### 3.1 External Interface Requirement

#### 3.1.1 System Interface
- **Database Interface:** Connects to MySQL (`student_academic_review` locally / `if0_43739965_review` on InfinityFree) via PHP PDO (`utf8mb4`).
- **Environment Configuration:** Reads runtime configuration from `config/env.php` (`config/production.php`, `.env`, or server environment variables).

#### 3.1.2 Hardware Interface
- **User Devices:** Compatible with desktop PCs, laptops, tablets, and smartphones (Android / iOS) running modern browsers (Chrome, Edge, Safari, Firefox).

#### 3.1.3 Communication Interface
- **Web Protocol:** HTTP / HTTPS (TLS) over standard ports `80` / `443`.
- **Session Cookies:** `HttpOnly`, `SameSite=Lax`, and `Secure` over HTTPS (including `X-Forwarded-Proto` only from `TRUSTED_PROXIES`).
- **Error Logging:** Technical errors are logged via PHP `error_log()` without exposing database credentials or SQL errors to end users in production.

---

### 3.2 User Interface

#### 3.2.1 Wireframe Diagrams and Descriptions

##### 3.2.1.1 Log In Page

![Figure 3.0 Wireframe of Log In Page](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/01_login.png)

*Figure 3.0: Wireframe of Log In Page*

- **UI Specifications:** University Navy navbar (`#14284b`), Gold accent (`#f0ad4e`), centered `.auth-card` (`max-width: 460px`), email/password validation, and seeded test account reference box.

##### 3.2.1.2 Student Registration Page

![Figure 3.1 Wireframe of Student Registration Page](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/02_register.png)

*Figure 3.1: Wireframe of Student Registration Page*

##### 3.2.1.3 Student Dashboard

![Figure 3.2 Wireframe of Student Dashboard](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/03_student_dashboard.png)

*Figure 3.2: Wireframe of Student Dashboard*

- **UI Specifications:** Displays live MySQL statistics cards (Total, Pending, Approved, Rejected), **Submit New Request** button, and the latest 5 review requests.

##### 3.2.1.4 Submit Academic Review Request Page

![Figure 3.3 Wireframe of Submit Academic Review Request Page](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/04_student_submit.png)

*Figure 3.3: Wireframe of Submit Academic Review Request Page*

- **UI Specifications:** Includes Subject (`e.g. Proses Kejuruteraan Perisian`), Reference Code (`e.g. DES3083`, helper `Course code.`), Review Category dropdown (with dynamic `Other` explanation), and Justification textarea with live `0 / 2000` counter.

##### 3.2.1.5 Student Request History Page

![Figure 3.4 Wireframe of Student Request History Page](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/05_student_my_requests.png)

*Figure 3.4: Wireframe of Student Request History Page*

##### 3.2.1.6 Student View Request Details Page

![Figure 3.5 Wireframe of Student View Request Details Page](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/06_student_view_request.png)

*Figure 3.5: Wireframe of Student View Request Details Page*

##### 3.2.1.7 Student Edit Pending Request Page

![Figure 3.6 Wireframe of Student Edit Pending Request Page](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/07_student_edit_request.png)

*Figure 3.6: Wireframe of Student Edit Pending Request Page*

##### 3.2.1.8 Administrator Dashboard

![Figure 3.7 Wireframe of Administrator Dashboard](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/08_admin_dashboard.png)

*Figure 3.7: Wireframe of Administrator Dashboard*

##### 3.2.1.9 Administrator Manage Requests Page

![Figure 3.8 Wireframe of Administrator Manage Requests Page](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/09_admin_manage_requests.png)

*Figure 3.8: Wireframe of Administrator Manage Requests Page*

##### 3.2.1.10 Administrator View & Process Request Page

![Figure 3.9 Wireframe of Administrator View Request Page](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/10_admin_view_request.png)

*Figure 3.9: Wireframe of Administrator View & Process Request Page*

##### 3.2.1.11 Administrator Student Account Approvals Page

![Figure 3.10 Wireframe of Student Account Approvals Page](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/11_admin_manage_students.png)

*Figure 3.10: Wireframe of Student Account Approvals Page*

---

### 3.3 Functional Requirements

*Table 3.0: Summary of Functional Requirements*

| FR_ID | Functional Requirements |
|---|---|
| **FR001** | Student Registration (with `Pending` approval status) |
| **FR002** | User Log In & Role-Based Redirection |
| **FR003** | User Log Out |
| **FR004** | Administrator Approve / Reject New Student Account |
| **FR005** | View Student Dashboard Statistics & Recent Requests |
| **FR006** | Submit Academic Review Request |
| **FR007** | View Student Request History & Details |
| **FR008** | Edit Pending Academic Review Request |
| **FR009** | Delete Pending Academic Review Request |
| **FR010** | View Administrator Dashboard Statistics & Recent Submissions |
| **FR011** | Search & Filter All Student Review Requests |
| **FR012** | Approve Pending Academic Review Request with Remarks |
| **FR013** | Reject Pending Academic Review Request with Remarks |

---

### 3.4 Use Cases

#### 3.4.1 Use Case Diagram

##### 3.4.1.1 Top Level Use Case Diagram

![Figure 3.11 Top Level Use Case Diagram](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/diag_usecase_top.png)

*Figure 3.11: Top Level Use Case Diagram for Student Academic Review System*

##### 3.4.1.2 Use Case Diagram for Authentication Subsystem

![Figure 3.12 Use Case Diagram for Authentication Subsystem](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/diag_usecase_auth.png)

*Figure 3.12: Use Case Diagram for Authentication Subsystem*

##### 3.4.1.3 Use Case Diagram for Student Request Subsystem

![Figure 3.13 Use Case Diagram for Student Request Subsystem](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/diag_usecase_student.png)

*Figure 3.13: Use Case Diagram for Student Request Subsystem*

##### 3.4.1.4 Use Case Diagram for Administrator Management Subsystem

![Figure 3.14 Use Case Diagram for Administrator Management Subsystem](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/diag_usecase_admin.png)

*Figure 3.14: Use Case Diagram for Administrator Management Subsystem*

---

#### 3.4.2 Use Case Descriptions

*Table 3.1: Use Case Description for Student Registration (`UC001`)*

| Field | Details |
|---|---|
| **Use Case ID** | UC001 |
| **Use Case Name** | Student Registration |
| **Actor** | Student |
| **Description** | Allows a new student to create an account, which is placed in `Pending` status until approved by an Administrator. |
| **Pre-condition** | User is not logged in and has internet/server access. |
| **Basic Steps** | 1. Student opens `register.php`.<br>2. Student enters Full Name, University Email, Password, and Confirm Password.<br>3. Student clicks **Register Account**.<br>4. System validates inputs, hashes password with `password_hash()`, inserts record with `role = 'student'` and `account_status = 'Pending'`, and redirects to `login.php`. |
| **Alternate Steps** | If email already exists, system displays `"An account with this email address already exists."` |
| **Exception** | Invalid CSRF token, invalid email format, password < 8 chars, mismatched passwords, or database error displays an error alert. |
| **Post Condition** | Student record is saved in `users` with `account_status = 'Pending'`. |
| **Business Validation / Rules** | Must have valid CSRF token `[CR006]`; duplicate emails are prohibited; account requires admin approval `[CR004]`. |

*Table 3.2: Use Case Description for Log In (`UC002`)*

| Field | Details |
|---|---|
| **Use Case ID** | UC002 |
| **Use Case Name** | Log In |
| **Actor** | Student, Administrator |
| **Description** | Authenticates registered users and redirects them to their role-specific dashboard. |
| **Pre-condition** | User has an existing account in `users`. |
| **Basic Steps** | 1. User opens `login.php`.<br>2. User enters University Email and Password and clicks **Log In**.<br>3. System verifies password with `password_verify()` and checks `account_status`.<br>4. System regenerates session ID and redirects Student to `student/dashboard.php` or Admin to `admin/dashboard.php`. |
| **Alternate Steps** | If student `account_status` is `Pending` or `Rejected`, login is denied with a status-specific message. |
| **Exception** | Incorrect email/password displays `"Invalid email address or password."` |
| **Post Condition** | Authenticated session created with `user_id`, `full_name`, `email`, and `role`. |
| **Business Validation / Rules** | Session ID must regenerate on login; `Pending`/`Rejected` students cannot log in `[CR004]`. |

*Table 3.3: Use Case Description for Log Out (`UC003`)*

| Field | Details |
|---|---|
| **Use Case ID** | UC003 |
| **Use Case Name** | Log Out |
| **Actor** | Student, Administrator |
| **Description** | Securely terminates the user's active session. |
| **Pre-condition** | User is currently logged in. |
| **Basic Steps** | 1. User clicks **Log Out** in the navbar dropdown.<br>2. Form submits POST request with CSRF token to `logout.php`.<br>3. System clears `$_SESSION`, expires session cookie, destroys session, and redirects to `login.php`. |
| **Alternate Steps** | N/A |
| **Exception** | Non-POST or invalid CSRF request redirects to `index.php` with a warning flash message. |
| **Post Condition** | Session is destroyed and protected pages redirect to `login.php`. |
| **Business Validation / Rules** | Must use POST + CSRF protection `[CR006]`. |

*Table 3.4: Use Case Description for Approve / Reject Student Account (`UC004`)*

| Field | Details |
|---|---|
| **Use Case ID** | UC004 |
| **Use Case Name** | Approve / Reject Student Account |
| **Actor** | Administrator |
| **Description** | Allows an Administrator to approve or reject `Pending` student registrations. |
| **Pre-condition** | Admin is logged in (`require_role('admin')`). |
| **Basic Steps** | 1. Admin opens `admin/manage_students.php`.<br>2. Admin filters by `Pending` or searches by name/email.<br>3. Admin clicks **Approve** or **Reject** and confirms.<br>4. `admin/process_student.php` updates `users.account_status` and redirects with a confirmation alert. |
| **Alternate Steps** | If no students match filter, system displays `"No student accounts match your current filter"`. |
| **Exception** | Invalid CSRF token, non-existent user, or already processed account displays an error/warning flash message. |
| **Post Condition** | Student `account_status` is updated to `Approved` or `Rejected`. |
| **Business Validation / Rules** | Only Admin role permitted `[CR003]`; only `Pending` student accounts can be processed. |

*Table 3.5: Use Case Description for Submit Review Request (`UC006`)*

| Field | Details |
|---|---|
| **Use Case ID** | UC006 |
| **Use Case Name** | Submit Academic Review Request |
| **Actor** | Student |
| **Description** | Allows an approved, logged-in student to submit a new academic review request. |
| **Pre-condition** | Student is logged in (`require_role('student')`). |
| **Basic Steps** | 1. Student opens `student/submit_request.php`.<br>2. Student enters Subject Name, Reference Code, Review Category (and explanation if `Other`), and Justification.<br>3. Student clicks **Submit Request**.<br>4. System validates input, generates unique `request_code` (`REQ-YYYY-XXXXXX`), saves with `status = 'Pending'`, and redirects to `student/view_request.php?id=...`. |
| **Alternate Steps** | If a `Pending` request with the same subject and reference code already exists for this student, system displays a duplicate warning. |
| **Exception** | Empty/invalid fields or invalid CSRF token preserve entered values and display validation errors. |
| **Post Condition** | New record inserted into `review_requests` with `status = 'Pending'`. |
| **Business Validation / Rules** | `student_id` taken strictly from session; PDO prepared statements required `[CR007]`. |

*Table 3.6: Use Case Description for Edit Pending Request (`UC008`)*

| Field | Details |
|---|---|
| **Use Case ID** | UC008 |
| **Use Case Name** | Edit Pending Request |
| **Actor** | Student |
| **Description** | Allows a student to update their own `Pending` academic review request. |
| **Pre-condition** | Student is logged in and owns a request with `status = 'Pending'`. |
| **Basic Steps** | 1. Student clicks **Edit** on a `Pending` request.<br>2. `student/edit_request.php` loads existing values.<br>3. Student modifies fields and clicks **Save Changes**.<br>4. System validates input, runs conditional SQL `UPDATE ... WHERE request_id = ? AND student_id = ? AND status = 'Pending'`, and redirects to `student/view_request.php?id=...`. |
| **Alternate Steps** | If request is `Approved` or `Rejected`, system blocks editing and redirects to `view_request.php`. |
| **Exception** | Unauthorized ownership or invalid CSRF token blocks the update. |
| **Post Condition** | Request details and `updated_at` updated; `request_code`, `created_at`, `student_id`, and `status` remain unchanged. |
| **Business Validation / Rules** | Only `Pending` requests owned by the student can be updated `[CR005]`. |

*Table 3.7: Use Case Description for Delete Pending Request (`UC009`)*

| Field | Details |
|---|---|
| **Use Case ID** | UC009 |
| **Use Case Name** | Delete Pending Request |
| **Actor** | Student |
| **Description** | Allows a student to delete their own `Pending` academic review request. |
| **Pre-condition** | Student is logged in and owns a request with `status = 'Pending'`. |
| **Basic Steps** | 1. Student clicks **Delete** on a `Pending` request.<br>2. Browser displays confirmation dialog.<br>3. Upon confirmation, POST + CSRF request is sent to `student/delete_request.php`.<br>4. System executes conditional SQL `DELETE ... WHERE request_id = ? AND student_id = ? AND status = 'Pending'` and redirects to `student/my_requests.php`. |
| **Alternate Steps** | If user cancels confirmation dialog, no request is sent. |
| **Exception** | Attempting to delete `Approved`/`Rejected` or another student's request is blocked on the server. |
| **Post Condition** | Record is permanently removed from `review_requests`. |
| **Business Validation / Rules** | Must use POST + CSRF `[CR006]`; only `Pending` requests owned by the student may be deleted `[CR005]`. |

*Table 3.8: Use Case Description for Approve / Reject Review Request (`UC012` & `UC013`)*

| Field | Details |
|---|---|
| **Use Case ID** | UC012 / UC013 |
| **Use Case Name** | Approve or Reject Academic Review Request |
| **Actor** | Administrator |
| **Description** | Allows an Administrator to review a `Pending` request, enter mandatory remarks, and record an `Approved` or `Rejected` decision. |
| **Pre-condition** | Admin is logged in and selected request has `status = 'Pending'`. |
| **Basic Steps** | 1. Admin opens `admin/view_request.php?id=...`.<br>2. Admin reviews student details and justification.<br>3. Admin enters Decision Remarks (5–1,000 chars) and clicks **Approve Request** or **Reject Request**, confirming the dialog.<br>4. `admin/process_decision.php` begins a PDO transaction, locks row (`FOR UPDATE`), updates `review_requests.status`, inserts `review_decisions` (`admin_id`, `decision`, `remarks`, `decision_date`), commits, and redirects. |
| **Alternate Steps** | If request is already `Approved` or `Rejected`, form is hidden and decision is displayed read-only. |
| **Exception** | Remarks < 5 chars, invalid CSRF token, or concurrent duplicate submission rolls back transaction and shows error. |
| **Post Condition** | `review_requests.status` updated and `review_decisions` record created atomically. |
| **Business Validation / Rules** | Only Admin role permitted `[CR003]`; only `Pending` requests can receive a decision `[CR005]`. |

---

### 3.5 Structural (Classes / Data) Requirements

#### 3.5.1 Class Diagram

![Figure 3.15 Class Diagram](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/diag_class.png)

*Figure 3.15: Class Diagram for Student Academic Review System*

#### 3.5.2 Logical Database

The MySQL database (`student_academic_review`) consists of three normalized InnoDB tables:

![Figure 3.16 Entity Relationship Diagram](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/diag_erd.png)

*Figure 3.16: Entity Relationship Diagram for Student Academic Review System*

---

### 3.6 Behavioural Requirements

#### 3.6.1 Activity Diagrams

##### 3.6.1.1 Activity Diagram for Log In Function

![Figure 3.17 Activity Diagram for Log In](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/diag_activity_login.png)

*Figure 3.17: Activity Diagram for Log In*

##### 3.6.1.2 Activity Diagram for Submit Academic Review Request

![Figure 3.18 Activity Diagram for Submit Review Request](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/diag_activity_submit.png)

*Figure 3.18: Activity Diagram for Submit Academic Review Request*

##### 3.6.1.3 Activity Diagram for Edit & Delete Pending Request

![Figure 3.19 Activity Diagram for Edit and Delete Pending Request](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/diag_activity_edit_delete.png)

*Figure 3.19: Activity Diagram for Edit and Delete Pending Request*

##### 3.6.1.4 Activity Diagram for Administrator Review & Decision

![Figure 3.20 Activity Diagram for Administrator Review and Decision](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/diag_activity_admin_decision.png)

*Figure 3.20: Activity Diagram for Administrator Review and Decision*

##### 3.6.1.5 Activity Diagram for Administrator Student Account Approval

![Figure 3.21 Activity Diagram for Student Account Approval](C:/Users/User/.gemini/antigravity/brain/e82ad2a8-0984-4cea-a07b-2915bcbc0869/scratch/srs_images/diag_activity_student_approval.png)

*Figure 3.21: Activity Diagram for Administrator Student Account Approval*

---

### 3.7 Design Constraints Requirements

*Table 3.19: Design Constraints for Student Academic Review System*

| CR_ID | CONSTRAINTS REQUIREMENTS | RELATED FR_ID |
|---|---|---|
| **CR001** | Must have internet access (or local Laragon server) to operate. | General |
| **CR002** | The user interface must be responsive and simple to navigate across desktop, tablet, and mobile. | General |
| **CR003** | Role-based permissions must strictly isolate Student and Admin routes. | FR002, FR004 |
| **CR004** | Newly registered student accounts must remain `Pending` until approved by an Administrator. | FR001, FR004 |
| **CR005** | Only `Pending` requests may be edited, deleted, or processed for a decision. | FR008, FR009, FR012, FR013 |
| **CR006** | All state-changing POST operations must validate CSRF tokens. | FR001–FR013 |
| **CR007** | All parameterized SQL queries must use PDO prepared statements. | FR001–FR013 |
| **CR008** | Sensitive configuration files (`config/`, `includes/`, `.env`, `.sql`) must deny direct HTTP access. | General |

---

### 3.8 Quality Requirements

*Table 3.20: Quality Requirements for Student Academic Review System*

| QR_ID | QUALITY REQUIREMENTS | RELATED FR_ID |
|---|---|---|
| **QR001** | The interface shall provide intuitive Bootstrap 5 navigation with active page indicators and clear status badges. | FR005, FR010 |
| **QR002** | Passwords shall be hashed using `password_hash()`, and sessions shall use `HttpOnly` + `SameSite=Lax` cookies. | FR001, FR002 |
| **QR003** | All user-supplied output shall be escaped with `e()` (`htmlspecialchars`) to prevent XSS. | FR006–FR013 |
| **QR004** | Administrator decisions shall execute atomically inside a PDO transaction with row locking (`FOR UPDATE`). | FR012, FR013 |
| **QR005** | Production mode (`APP_ENV=production`) shall suppress raw PHP/SQL error messages from users. | General |
| **QR006** | Shared validation and helper functions shall be centralized in `includes/functions.php` for maintainability. | FR006, FR008 |
