# Entity Relationship Diagram (ERD)

## Student Academic Review System (SARS)

**Configuration Item ID:** CI-021  
**SCM Document Version:** 1.0.0  
**Baseline:** Design Baseline (v1.0.0-des)  
**Document Status:** Proposed - Pending Approval

## 1. Database Overview

The Student Academic Review System uses a relational database to manage user accounts and academic review requests. The database consists of two main entities: users and academic_requests.

## 2. Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ ACADEMIC_REQUESTS : submits

    USERS {
        INTEGER id PK
        VARCHAR username UK
        VARCHAR password
        VARCHAR full_name
        VARCHAR role
        VARCHAR matric_no
        VARCHAR email
        DATETIME created_at
    }

    ACADEMIC_REQUESTS {
        INTEGER id PK
        INTEGER user_id FK
        VARCHAR matric_no
        VARCHAR student_name
        VARCHAR subject_code
        VARCHAR subject_name
        VARCHAR semester
        VARCHAR review_category
        TEXT justification
        VARCHAR status
        TEXT admin_remarks
        VARCHAR reviewed_by
        DATETIME reviewed_at
        DATETIME created_at
        DATETIME updated_at
    }
```

## 3. Entity Description

| Entity | Description | Primary Key |
|---|---|---|
| users | Stores user accounts, authentication information and assigned roles. | id |
| academic_requests | Stores academic review submissions, request statuses and administrative decisions. | id |

## 4. Relationship Description

The relationship between users and academic_requests is One-to-Many (1:M).

- One user may submit zero or multiple academic review requests.
- Each academic review request belongs to exactly one user.
- The user_id attribute is a foreign key referencing users.id.
- The foreign key uses ON DELETE CASCADE to maintain referential integrity when enforced by the database.

## 5. Database Constraints

- Each user has a unique username.
- Each entity has a unique primary key.
- Newly submitted requests have a default Pending status.
- Request statuses include Pending, Approved and Rejected.
- Administrator remarks and review information may initially be null.

## 6. Configuration Management

The ERD is maintained as a configuration item under the Design Baseline. Any subsequent changes to the database structure shall be managed through the formal configuration change control process.

## 7. Source Documentation

- database/schema.sql
- docs/SDD.md
- docs/ITERATION_1.md
- docs/ITERATION_2.md
- docs/ITERATION_3.md
