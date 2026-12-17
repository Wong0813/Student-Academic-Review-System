# UML Use Case Diagram

## Student Academic Review System (SARS)

**Configuration Item ID:** CI-022
**SCM Document Version:** 1.0.0
**Baseline:** Design Baseline (v1.0.0-des)
**Document Status:** Proposed - Pending Approval

## 1. Use Case Overview

The Student Academic Review System supports two main actors: Student and Administrator. Each actor interacts with the system according to their assigned roles and access permissions.

## 2. Use Case Diagram

```mermaid
flowchart LR
    S[Student]
    A[Administrator]

    subgraph SARS[Student Academic Review System]
        UC1([Login])
        UC2([Submit Request])
        UC3([View Own Requests])
        UC4([Update Pending Request])
        UC5([Delete Pending Request])
        UC6([View Admin Dashboard])
        UC7([Review Requests])
        UC8([Approve or Reject Request])
        UC9([Logout])
    end

    S --- UC1
    S --- UC2
    S --- UC3
    S --- UC4
    S --- UC5
    S --- UC9

    A --- UC1
    A --- UC6
    A --- UC7
    A --- UC8
    A --- UC9
```

## 3. Actor Description

| Actor | Description |
|---|---|
| Student | Submits, views, updates and deletes eligible academic review requests. |
| Administrator | Reviews academic requests, makes decisions and provides feedback. |

## 4. Use Case Description

| Use Case ID | Use Case | Actor |
|---|---|---|
| UC-01 | Login | Student, Administrator |
| UC-02 | Submit Request | Student |
| UC-03 | View Own Requests | Student |
| UC-04 | Update Pending Request | Student |
| UC-05 | Delete Pending Request | Student |
| UC-06 | View Admin Dashboard | Administrator |
| UC-07 | Review Requests | Administrator |
| UC-08 | Approve or Reject Request | Administrator |
| UC-09 | Logout | Student, Administrator |

## 5. Business Rules

- Users must be authenticated before accessing protected functions.
- Students can only access their own requests.
- Students can only update or delete requests with Pending status.
- Only administrators can approve or reject requests.
- Administrator remarks are required when processing requests.
- Processed requests cannot be modified or deleted by students.

## 6. Configuration Management

This document is maintained as a configuration item proposed for inclusion in the Design Baseline. Subsequent modifications shall follow the formal configuration change control process.

## 7. Source Documentation

- docs/SRS.md
- docs/SDD.md
- docs/ITERATION_1.md
- docs/ITERATION_2.md
- docs/ITERATION_3.md
