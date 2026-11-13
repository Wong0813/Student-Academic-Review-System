# Iteration 2 Documentation: Record Management
**Working Version:** 2.0  
**Phase:** Complete Student Lifecycle (CRUD), Security Rules & UI Refinement  
**Target Delivery Date:** Week 4  

---

## 1. Objectives & Scope
Iteration 2 builds directly upon the feedback from Iteration 1 to provide comprehensive record lifecycle management for students:
1. **Member 4 (FR4):** Develop **Update Academic Review Request** for pending records.
2. **Member 5 (FR3):** Develop **Delete Academic Review Request** for pending records with confirmation safeguards.
3. **UI & Usability Enhancements:** Improve interfaces, add color-coded badges, and implement tabs for status filtering.
4. **Business Rule Enforcement:** Enforce strict checking to prevent modifications of processed requests.

---

## 2. Revision Records (Changes from Iteration 1 Feedback)

| Revision ID | Description of Change / Enhancement | Justification / Feedback Source | Implemented By |
| :--- | :--- | :--- | :--- |
| **REV-01** | Added Edit button and `student/update_request.php` | Iteration 1 Evaluation: Students could not correct submission errors. | Member 4 |
| **REV-02** | Added Delete button and `student/delete_request.php` with confirmation modal | Iteration 1 Evaluation: Students could not cancel erroneous/duplicate requests. | Member 5 |
| **REV-03** | Color-coded status badges (`badge-pending`, `badge-approved`, `badge-rejected`) | UI Evaluation: Improve visual hierarchy and state recognition. | Entire Team |
| **REV-04** | Status Filter Tabs on `view_requests.php` | Usability feedback: Quickly find pending vs completed records. | Member 3 |
| **REV-05** | Double-layer verification of status in backend scripts before execution | Security review: Prevent race conditions or URL tampering when editing/deleting. | Members 4 & 5 |

---

## 3. Design & Business Rule Enforcement

### 3.1 State Validation Matrix
```
[User Action: Edit / Delete]
       |
       v
[Is Request Status == 'Pending'?]
   ├── YES ──> Allow Edit / Delete operation; update record or remove from DB.
   └── NO  ──> Deny operation; display error flash: "Access Denied: Processed requests cannot be modified."
```

### 3.2 Confirmation Safeguard
- Client-side confirmation (`btn-confirm-delete` in `app.js`) prompts the student before deletion.
- Fallback server-side confirmation page displayed if accessed without explicit POST confirmation.

---

## 4. Development Activities

- **Member 4 (Update Request - FR4):**
  - Created `student/update_request.php`.
  - Implemented automatic data pre-filling for Subject Code, Subject Name, Semester, Category, and Justification.
  - Implemented verification logic checking both `user_id == current_user['id']` and `status == 'Pending'`.
  - Added timestamp tracking for `updated_at`.
- **Member 5 (Delete Request - FR3):**
  - Created `student/delete_request.php`.
  - Implemented server-side check ensuring `status === 'Pending'`.
  - Implemented both interactive JS confirmation and standalone confirmation page to prevent accidental data loss.
- **Team (UI Refinements):**
  - Updated `assets/css/style.css` with responsive grid cards and distinct alert styles.
  - Added quick-fill credentials on login screen to streamline evaluation demonstrations.

---

## 5. Testing & Verification (Iteration 2)

| Test Case ID | Feature / Component | Test Steps | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-07** | Member 4: Update Pending Request | Edit subject code from `DES3083` to `DES3083-A` on a `Pending` request | Record updated in DB; redirect to view page with success notice | Updated successfully, flash displayed | **PASS** |
| **TC-08** | Member 4: Form Validation on Update | Attempt saving update with blank Justification | Update rejected; error message displayed | Form rejected, validation error shown | **PASS** |
| **TC-09** | Member 5: Delete Pending Request | Click Delete on pending request, confirm dialog | Request deleted from DB; removed from table | Record removed, confirmation flash shown | **PASS** |
| **TC-10** | Member 5: Delete Cancellation | Click Delete on pending request, click "Cancel" in dialog | Deletion cancelled; record remains intact | Record untouched | **PASS** |
| **TC-11** | Full CRUD Integration | Perform Add &rarr; View &rarr; Update &rarr; Delete sequence | All 4 operations function harmoniously without data corruption | All operations verified | **PASS** |

---

## 6. Evaluation Findings & Shortcomings Identified

Upon evaluating Working Version 2.0, the student management subsystem was complete, but critical governance gaps were identified:
1. **Lack of Administrator Governance (FR5):** The system has no portal for academic board administrators to evaluate, approve, or reject student requests.
2. **Missing Admin Feedback:** Students could not receive official justifications or remarks explaining why a request was approved or rejected.
3. **Pending-State Stagnation:** Requests remained in `Pending` state indefinitely because no decision-making mechanism existed.
4. **Need for Regression Testing:** Ensuring that adding the admin review workflow in Iteration 3 will not break student authentication, submission, editing, or deletion.
5. **Conclusion for Iteration 3:** Deliver **Admin Review & Decision (Member 6)**, implement immutable locking for processed requests, and perform end-to-end regression testing.
