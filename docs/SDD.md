# Software Design Document (SDD)

## Student Academic Review System (SARS)

**SCM Document Version:** 1.0.0  
**Configuration Item ID:** CI-019  
**Baseline:** Design Baseline (v1.0.0-des)  
**Document Status:** Proposed – Pending Approval

## 1. Introduction

This Software Design Document describes the system architecture, database structure, software components, interface design and security mechanisms of the Student Academic Review System (SARS).

## 2. System Architecture

The system adopts an MVC-oriented lightweight web architecture using PHP and a relational database. The architecture separates user interfaces, application logic and database operations to improve maintainability and support systematic configuration management.

### 2.1 Presentation Layer

The presentation layer provides web interfaces for students and administrators, including login pages, dashboards, request submission forms and review interfaces.

### 2.2 Application Layer

The application layer handles authentication, session management, input validation, request processing, administrative decisions and business rule enforcement.

### 2.3 Data Layer

The data layer manages database connections, user information, academic review requests and administrative review records.

## 3. System Components

| Component | File or Directory | Description |
|---|---|---|
| Authentication | config/auth.php | Session management and access control |
| Database Connection | config/db.php | Database connectivity |
| Student Dashboard | student/dashboard.php | Student dashboard interface |
| Request Submission | student/submit_request.php | Submission of academic review requests |
| Request Viewing | student/view_requests.php | Display of student requests and feedback |
| Request Update | student/update_request.php | Modification of pending requests |
| Request Deletion | student/delete_request.php | Deletion of pending requests |
| Admin Dashboard | admin/dashboard.php | Administrative overview |
| Review Management | admin/review_requests.php | Review queue, searching and filtering |
| Decision Management | admin/request_detail.php | Approval, rejection and official remarks |
| Database Schema | database/schema.sql | Database structure |
| User Interface | assets/ | Stylesheets and JavaScript resources |
| System Testing | tests/system_test.php | Automated system testing |

## 4. Database Design

### 4.1 Users Entity

The users entity stores account information and user roles.

Attributes:

- id (Primary Key)
- username
- password
- full_name
- role
- matric_no
- email
- created_at

### 4.2 Academic Requests Entity

The academic_requests entity stores student academic review submissions and administrative decisions.

Attributes documented across the development iterations:

- id (Primary Key)
- user_id (Foreign Key)
- matric_no
- student_name
- subject_code
- subject_name
- semester
- review_category
- justification
- status
- admin_remarks
- reviewed_by
- reviewed_at
- created_at
- updated_at

### 4.3 Entity Relationship

One user may submit multiple academic review requests. Each academic review request belongs to one submitting user.

Relationship: Users (1) to Academic Requests (Many).

The final physical database structure shall be verified against database/schema.sql.

## 5. User Interface Design

The student interface provides request submission, viewing, updating and deletion functions.

The administrator interface provides dashboard statistics, request filtering, searching, review decisions and official remarks.

Color-coded status indicators distinguish Pending, Approved and Rejected requests.

## 6. Request Status Management

All newly submitted requests receive a Pending status.

Students may update or delete their own pending requests. Administrators may approve or reject pending requests. Once approved or rejected, requests are locked against student modification or deletion.

## 7. Security Design

The system incorporates the following security mechanisms:

- Session-based authentication.
- Secure password verification.
- Role-based access control.
- Request ownership verification.
- Server-side input validation.
- Pending status verification before modification or deletion.
- Confirmation safeguards before deletion.
- Administrative review information and timestamps.

## 8. Design Artifacts

The following supporting design artifacts are proposed for the Design Baseline:

- ARCHITECTURE.md – System Architecture Diagram.
- ERD.md – Entity Relationship Diagram.
- USE_CASE.md – UML Use Case Diagram.

## 9. Source Documentation

This document consolidates design information from:

- ITERATION_1.md
- ITERATION_2.md
- ITERATION_3.md
- Existing project directory structure.

## 10. Baseline Approval

This document is proposed for inclusion in the Design Baseline (v1.0.0-des), subject to team review and approval.
