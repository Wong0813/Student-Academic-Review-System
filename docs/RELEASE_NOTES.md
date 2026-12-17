# Release Notes

## Student Academic Review System (SARS)

**Configuration Item ID:** CI-025
**SCM Release Version:** 1.0.0
**Development Version:** 3.0
**Proposed Baseline Tag:** v1.0.0-prod
**Release Status:** Pending Approval

## 1. Release Overview

The Student Academic Review System is a web-based application designed to facilitate academic review requests between students and administrators.

This proposed release consolidates the functionality developed throughout three development iterations and establishes the initial product configuration for Software Configuration Management.

## 2. System Features

### Iteration 1 - Core Functionality

- User authentication and logout.
- Role-based access control.
- Academic review request submission.
- Viewing personal academic review requests.
- Initial database implementation.

### Iteration 2 - Request Management

- Updating pending academic review requests.
- Deleting pending academic review requests.
- Request ownership validation.
- Request status filtering.
- User interface improvements.

### Iteration 3 - Administrative Functionality

- Administrator dashboard.
- Academic review request management.
- Request searching and filtering.
- Request approval and rejection.
- Administrator remarks and feedback.
- Review status updates.
- Protection against modification of processed requests.

## 3. Technology Stack

| Component | Technology |
|---|---|
| Frontend | HTML, CSS and JavaScript |
| Backend | PHP |
| Database | Relational Database |
| Version Control | Git |
| Repository Management | GitHub |

## 4. Release Components

The proposed product release includes:

- Software Requirements Specification.
- Software Design Document.
- System Architecture Diagram.
- Entity Relationship Diagram.
- Use Case Diagram.
- Application source code.
- Configuration files.
- Database schema.
- Test cases and test scripts.
- Quality Assurance Results.
- Configuration Item Register.
- Release Notes.

## 5. Quality Assurance Status

The existing iteration documentation reports successful testing of the implemented system functions.

Detailed documented testing results are available in docs/QA_RESULTS.md.

Independent test execution and final release verification are subject to project team review.

## 6. Known Limitations

- The supplied database schema uses SQLite-specific AUTOINCREMENT syntax. MySQL compatibility requires further verification.
- Final release readiness remains subject to formal review and approval.
- No independent comprehensive defect assessment was conducted during preparation of these release notes.

## 7. Configuration Management

The proposed product baseline shall be identified using the Git tag v1.0.0-prod after formal approval.

The approved product configuration shall be maintained in the Static Library through the main branch and its associated release tag.

Any subsequent modifications shall follow the formal configuration change control process.

## 8. Release Approval

| Approval Item | Status |
|---|---|
| Configuration Identification | Pending Final Review |
| Requirements Baseline | Pending Approval |
| Design Baseline | Pending Approval |
| Quality Assurance Verification | Pending Review |
| Product Baseline | Pending Approval |

## 9. Source Documentation

- docs/ITERATION_1.md
- docs/ITERATION_2.md
- docs/ITERATION_3.md
- docs/SRS.md
- docs/SDD.md
- docs/CI_REGISTER.md
- docs/QA_RESULTS.md
