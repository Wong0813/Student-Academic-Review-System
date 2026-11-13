# Iteration 3 Documentation: Admin Review & Improvement (Final)
**Working Version:** 3.0 (Release Candidate & Final Delivery)  
**Phase:** Administrative Governance, Status Transitions, Immutable Locking & Regression Testing  
**Target Delivery Date:** Week 6  

---

## 1. Objectives & Scope
Iteration 3 is the culmination of the iterative development cycle, completing all lecturer requirements and institutional academic review policies:
1. **Member 6 (FR5):** Develop **Admin Review & Decision** module.
2. **Status Transition Engine:** Transition requests between `Pending`, `Approved`, and `Rejected`.
3. **Official Remarks & Audit Trail:** Allow admins to issue formal decision rationales with reviewer name and timestamp.
4. **Enforce Immutability on Processed Requests:** Prevent students from modifying or deleting requests once an administrator renders a decision.
5. **Comprehensive Integration & Regression Testing:** Verify that all previous functional requirements (FR1 to FR4) remain 100% operational alongside FR5.

---

## 2. Design & Architecture (Iteration 3)

### 2.1 Admin Portal Architecture
- **Admin Dashboard (`admin/dashboard.php`):**
  - High-level metric KPI cards (Total Submissions, Pending Decisions, Total Approved, Total Rejected).
  - Prioritized table displaying pending requests requiring urgent evaluation.
- **Review Queue & Filtering (`admin/review_requests.php`):**
  - Status tabs (`All`, `Pending`, `Approved`, `Rejected`).
  - Search engine supporting student name, matric number, or subject code.
- **Decision Engine (`admin/request_detail.php`):**
  - Side-by-side view: Student submission & justification on the left; Decision form & remarks on the right.
  - Recording `status`, `admin_remarks`, `reviewed_by`, and `reviewed_at`.

### 2.2 Academic Integrity State Machine
```
   [Student Submits Request]
               │
               ▼
       ┌───────────────┐
       │    Pending    │ <────── Students CAN Update (FR4) / Delete (FR3)
       └───────┬───────┘
               │
               │ [Admin Reviews & Decides (FR5)]
               ├─────────────────────────┐
               ▼                         ▼
       ┌───────────────┐         ┌───────────────┐
       │   Approved    │         │   Rejected    │
       └───────────────┘         └───────────────┘
               │                         │
               └────────────┬────────────┘
                            │
                            ▼
               ┌─────────────────────────┐
               │  PERMANENTLY LOCKED 🔒  │ <── Students CANNOT Update or Delete
               └─────────────────────────┘
```

---

## 3. Development Activities

- **Member 6 (Admin Review & Decision - FR5):**
  - Built `admin/dashboard.php`, `admin/review_requests.php`, and `admin/request_detail.php`.
  - Added access controls (`require_role('admin')`) preventing students from accessing the admin endpoints.
  - Implemented decision processing with input validation requiring official remarks before approval or rejection.
  - Stored audit metadata: reviewer name (`Academic Review Board Admin`) and `reviewed_at` timestamp.
- **System Improvement & Hardening:**
  - Enforced business rules in `student/update_request.php` and `student/delete_request.php`: Any attempt to edit or delete a record whose status is not `Pending` is rejected with an alert.
  - Updated `student/view_requests.php` to display admin remarks in a distinct feedback card and replace edit/delete buttons with a `Locked 🔒` badge for processed records.
  - Added automated test script `tests/system_test.php` verifying the entire system programmatically.

---

## 4. Regression Testing Execution (Iteration 3)

To guarantee that new admin features did not compromise existing student capabilities, a full regression testing suite was executed across all components:

| Test Case | Module / FR | Test Description | Iteration 1 & 2 Baseline | Iteration 3 Regression Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **RT-01** | FR1 (Member 1) | Student login with valid credentials | Redirects to Student Dashboard | Verified: Works as expected | **PASS** |
| **RT-02** | FR1 (Member 1) | Admin login with valid credentials | Redirects to Admin Dashboard | Verified: Works as expected | **PASS** |
| **RT-03** | FR1 (Member 1) | Unauthorized access without session | Redirects to `login.php` | Verified: Works as expected | **PASS** |
| **RT-04** | FR1 (Member 1) | Student attempts accessing `admin/` | Redirects with "Unauthorized access" | Verified: Access blocked | **PASS** |
| **RT-05** | FR2 (Member 2) | Submit review request | Inserts with `Pending` status | Verified: Request saved with status `Pending` | **PASS** |
| **RT-06** | Basic View (Member 3) | View list of student requests | Shows student's own requests | Verified: Displays table with admin remarks | **PASS** |
| **RT-07** | FR4 (Member 4) | Update `Pending` request | Allows editing fields | Verified: Fields successfully updated | **PASS** |
| **RT-08** | FR4 (Member 4) | Attempt updating `Approved` request | Blocked by system | Verified: Blocked with error message | **PASS** |
| **RT-09** | FR3 (Member 5) | Delete `Pending` request | Deletes after confirmation | Verified: Record removed | **PASS** |
| **RT-10** | FR3 (Member 5) | Attempt deleting `Approved` request | Blocked by system | Verified: Blocked with error message | **PASS** |
| **RT-11** | FR5 (Member 6) | Admin approves pending request | Status becomes `Approved` + remarks | Verified: Status updated, remarks recorded | **PASS** |
| **RT-12** | FR5 (Member 6) | Admin rejects pending request | Status becomes `Rejected` + remarks | Verified: Status updated, remarks recorded | **PASS** |
| **RT-13** | FR5 (Member 6) | Search requests by Matric No / Subject | Filters matching submissions | Verified: Search filters accurately | **PASS** |

---

## 5. Final Evaluation & Delivery Summary

Working Version 3.0 successfully satisfies all institutional and academic specifications:
1. **Full Functional Requirements Completed:** FR1 (Member 1), FR2 (Member 2), Basic View (Member 3), FR4 (Member 4), FR3 (Member 5), FR5 (Member 6).
2. **Robust Security & Policy Compliance:** Strict role segregation and data immutability for reviewed records.
3. **Comprehensive Regression Proof:** 100% pass rate across all 14 automated system tests and 13 regression manual scenarios.
4. **Ready for Production Demonstration:** Pre-seeded demo accounts and automated database setup ensure effortless execution by lecturers and evaluators.
