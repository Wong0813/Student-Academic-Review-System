# Software Requirements Specification (SRS)

## Student Academic Review System (SARS)

**SCM Document Version:** 1.0.0  
**Configuration Item ID:** CI-018  
**Baseline:** Requirement Baseline (v1.0.0-req)  
**Document Status:** Proposed – Pending Approval

## 1. Introduction

The Student Academic Review System (SARS) is a web-based application designed to facilitate the submission, management and evaluation of academic review requests. The system enables students to submit and manage their academic review requests while allowing administrators to evaluate submissions and provide official decisions.

## 2. System Objectives

- Provide a centralized platform for academic review requests.
- Enable students to submit, view, update and delete eligible requests.
- Allow administrators to approve or reject academic review requests.
- Maintain data security, integrity and accountability.
- Prevent unauthorized modification of processed requests.

## 3. User Requirements

| ID | User | Requirement |
|---|---|---|
| UR-01 | Student | Log in and log out securely. |
| UR-02 | Student | Submit academic review requests. |
| UR-03 | Student | View personal requests and their current status. |
| UR-04 | Student | Update pending requests. |
| UR-05 | Student | Delete pending requests with confirmation. |
| UR-06 | Administrator | Review, search, approve or reject requests. |
| UR-07 | Student | View official administrator remarks and decisions. |

## 4. Functional Requirements

| ID | Requirement | Description |
|---|---|---|
| FR1 | User Login and Logout | The system shall authenticate users and manage user sessions according to their assigned roles. |
| FR2 | Submit Academic Review Request | The system shall allow authenticated students to submit requests with a default Pending status. |
| FR3 | Delete Academic Review Request | The system shall allow students to delete their own pending requests after confirmation. |
| FR4 | Update Academic Review Request | The system shall allow students to update their own pending requests. |
| FR5 | Admin Review and Decision | The system shall allow administrators to review, search, approve or reject requests and provide official remarks. |
| Basic View | View Academic Review Requests | The system shall allow students to view their own requests, status and administrator feedback. |

## 5. Non-Functional Requirements

| ID | Category | Requirement |
|---|---|---|
| NFR-01 | Security | The system shall implement password verification, session management and role-based access control. |
| NFR-02 | Privacy | Students shall only access their own academic review requests. |
| NFR-03 | Usability | The system shall provide clear navigation, validation messages and color-coded status indicators. |
| NFR-04 | Compatibility | The system shall provide a responsive web interface for desktop and mobile devices. |
| NFR-05 | Data Integrity | The system shall validate input and prevent unauthorized modification of processed requests. |
| NFR-06 | Maintainability | The system shall organize source code into modular directories to support maintenance. |
| NFR-07 | Accountability | The system shall record administrator remarks, reviewer information and review timestamps. |

## 6. Business Rules

- BR-01: All newly submitted requests shall have a Pending status.
- BR-02: Students shall only update or delete their own pending requests.
- BR-03: Approved and rejected requests shall be locked against student modification or deletion.
- BR-04: Only authorized administrators shall approve or reject requests.
- BR-05: Administrator remarks shall be required when recording a decision.
- BR-06: Deletion shall require user confirmation.

## 7. System Constraints

- The application uses PHP and a relational database.
- Users require a web browser to access the system.
- System access is restricted according to assigned user roles.
- The SCM baseline is managed through GitHub.

## 8. Source Documentation

This SRS consolidates the requirements documented in:

- ITERATION_1.md
- ITERATION_2.md
- ITERATION_3.md

The non-functional requirement identifiers and SCM document version are introduced for configuration management purposes.

## 9. Baseline Approval

This document is proposed for inclusion in the Requirement Baseline (v1.0.0-req). Formal baseline approval shall be recorded following team review.
