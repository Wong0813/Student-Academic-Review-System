# Comprehensive Test Cases & Evaluation Matrix
**System Name:** Student Academic Review System (SARS)  
**Course:** DES3083 Systems Analysis and Design / Software Engineering Practice  

---

## 1. Test Suite Summary

- **Total Test Cases:** 20
- **Test Categories:** Functional Testing, Validation Testing, Security & Access Control, Business Rule Integrity, Regression Testing
- **Execution Method:** Automated PHP CLI Suite (`tests/system_test.php`) & Manual UI Verification

---

## 2. Test Case Specifications

| TC ID | Requirement | Test Scenario | Test Input / Action | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-01** | FR1 (Member 1) | Student Login | Username: `D20231106337`, Pass: `password123` | Redirects to Student Dashboard with user's name | As expected | **PASS** |
| **TC-02** | FR1 (Member 1) | Admin Login | Username: `admin`, Pass: `admin123` | Redirects to Administrator Dashboard | As expected | **PASS** |
| **TC-03** | FR1 (Member 1) | Invalid Login | Username: `admin`, Pass: `wrongpass` | Displays "Invalid Username or Password" | As expected | **PASS** |
| **TC-04** | FR1 (Member 1) | Empty Credentials | Leave username/password blank and submit | Displays "Please enter both Username and Password" | As expected | **PASS** |
| **TC-05** | FR1 (Member 1) | Session Logout | Click "Logout" button | Clears session cookie, redirects to `login.php` with notice | As expected | **PASS** |
| **TC-06** | FR1 (Member 1) | Student Direct Access to Admin | Log in as student, manually browse to `admin/dashboard.php` | Access denied; redirected with unauthorized error alert | As expected | **PASS** |
| **TC-07** | FR1 (Member 1) | Unauthenticated Protected Access | Open `student/dashboard.php` in incognito window | Redirected to `login.php` with login required notice | As expected | **PASS** |
| **TC-08** | FR2 (Member 2) | Submit Review Request | Subject: `DES3083`, Semester: `Semester 1 2026/2027`, Justification: > 15 chars | Request stored in database with default status `Pending` | As expected | **PASS** |
| **TC-09** | FR2 (Member 2) | Submit Request Validation | Leave Subject Code blank | Form rejected with Subject Code required alert | As expected | **PASS** |
| **TC-10** | FR2 (Member 2) | Justification Length Check | Enter justification with < 15 chars (e.g. "Too short") | Form rejected with minimum character length alert | As expected | **PASS** |
| **TC-11** | Basic View (Member 3) | View Personal Requests | Navigate to `student/view_requests.php` | Table displays only requests belonging to active student | As expected | **PASS** |
| **TC-12** | Basic View (Member 3) | Status Tab Filtering | Click "Pending", "Approved", or "Rejected" tabs | List filters accurately to only records matching status | As expected | **PASS** |
| **TC-13** | Basic View (Member 3) | View Admin Feedback | View request with `Approved` or `Rejected` status | Admin decision remarks, reviewer name & date displayed | As expected | **PASS** |
| **TC-14** | FR4 (Member 4) | Update Pending Request | Edit Subject Name or Justification on `Pending` request | Updated in database, timestamp refreshed, success flash | As expected | **PASS** |
| **TC-15** | FR4 (Member 4) | Prevent Update on Approved Request | Attempt editing request with status `Approved` | Action blocked; displays error explaining processed records cannot be modified | As expected | **PASS** |
| **TC-16** | FR4 (Member 4) | Cross-User Update Attack | Attempt updating request ID belonging to another student | Access denied; request not found or unauthorized | As expected | **PASS** |
| **TC-17** | FR3 (Member 5) | Delete Pending Request | Click Delete on `Pending` request, confirm deletion | Request permanently deleted from database table | As expected | **PASS** |
| **TC-18** | FR3 (Member 5) | Prevent Delete on Rejected Request | Attempt deleting request with status `Rejected` | Action blocked; error alert displayed | As expected | **PASS** |
| **TC-19** | FR5 (Member 6) | Admin Approve Decision | Select "Approved" and provide remarks > 5 characters | Status updated to `Approved`, remarks and timestamp recorded | As expected | **PASS** |
| **TC-20** | FR5 (Member 6) | Admin Reject Decision | Select "Rejected" and provide remarks > 5 characters | Status updated to `Rejected`, remarks and timestamp recorded | As expected | **PASS** |

---

## 3. How to Run Automated Tests

To execute the automated regression test suite from the command line:

```bash
php tests/system_test.php
```
All 14 programmatic assertions will execute sequentially, validating database setup, authentication, and the full state machine.
