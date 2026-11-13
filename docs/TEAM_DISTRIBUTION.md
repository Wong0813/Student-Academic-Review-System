# Team Task Distribution & Functional Requirements Matrix
**System Name:** Student Academic Review System (SARS)  
**Course:** DES3083 Systems Analysis and Design / Software Engineering Practice  
**SDLC Model:** Iterative Enhancement Model (3 Documented Iterations)  

---

## 1. Six System Functions – Team Task Distribution

| Team Member | System Function | Lecturer Requirement | Functional Description |
| :--- | :--- | :--- | :--- |
| **Member 1** | **User Login & Logout** | **FR1** | Allow students and administrators to authenticate securely into the system, access role-specific dashboards, and log out with session termination. |
| **Member 2** | **Submit Academic Review Request** | **FR2** | Allow students to submit an academic review request by supplying subject code, subject name, academic semester, review category, and detailed justification. |
| **Member 3** | **View Academic Review Requests** | **Basic Listing & Viewing** | Allow students to view a list of their own submitted review requests, inspect their current evaluation status (`Pending`, `Approved`, `Rejected`), and view admin feedback. |
| **Member 4** | **Update Academic Review Request** | **FR4** | Allow students to update and modify their own submitted request details **exclusively while the status remains `Pending`**. |
| **Member 5** | **Delete Academic Review Request** | **FR3** | Allow students to delete and cancel their own submitted request **exclusively while the status remains `Pending`** with confirmation safeguard. |
| **Member 6** | **Admin Review & Decision** | **FR5** | Allow administrators to evaluate student submissions, update status to `Approved` or `Rejected`, record official administrative remarks, and permanently lock processed records against modification. |

> **Note on Lecturer Requirement Mapping:**  
> - `View Academic Review Requests` (assigned to Member 3) corresponds to the **Common Business Rules** and fundamental operational requirements for students to track their submissions.
> - Full CRUD operations on academic review records are divided cleanly among Members 2 (Create), 3 (Read), 4 (Update), and 5 (Delete), while Member 1 handles Authentication/RBAC and Member 6 handles Administrative Governance/Approval.

---

## 2. Common Business Rules & Constraints

1. **Student Data Isolation & Ownership:**
   - A student can only view, update, or delete their own submitted requests (`user_id` / `matric_no` check).
   - Students cannot view or tamper with other students' submissions.

2. **State-Driven Action Restrictions (FR4 & FR3):**
   - When a review request is submitted, its status defaults to `Pending`.
   - **Update (FR4)** is strictly permitted **only when `status == 'Pending'`**.
   - **Delete (FR3)** is strictly permitted **only when `status == 'Pending'`**.
   - If a request has been processed (`status == 'Approved'` or `status == 'Rejected'`), the system disables edit/delete actions, locking the record to maintain academic audit integrity.

3. **Role-Based Access Control (RBAC):**
   - `student`: Access to personal dashboard, submit request, view own requests, edit/delete pending requests.
   - `admin`: Access to administrative review portal, view all student submissions, search/filter submissions, evaluate cases, render `Approved`/`Rejected` decisions, and issue official remarks.

4. **Audit Trail & Timestamps:**
   - Every request stores `created_at` and `updated_at`.
   - When reviewed by an administrator, `reviewed_by` and `reviewed_at` are recorded for audit compliance.
