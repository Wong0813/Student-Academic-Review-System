# Configuration Item Register

## Student Academic Review System (SARS)

**Configuration Item ID:** CI-023
**SCM Document Version:** 1.0.0
**Document Status:** Proposed - Pending Approval

## 1. Purpose

This Configuration Item Register identifies, classifies and tracks software configuration items throughout the software development lifecycle of the Student Academic Review System.

Each configuration item is assigned a unique identifier, file name, category and version number to support traceability and configuration control.

## 2. Configuration Item Register

| CI ID | File Path | Category | SCM Version |
|---|---|---|---|
| CI-001 | docs/ITERATION_1.md | Development Documentation | 1.0.0 |
| CI-002 | docs/ITERATION_2.md | Development Documentation | 1.0.0 |
| CI-003 | docs/ITERATION_3.md | Development Documentation | 1.0.0 |
| CI-004 | docs/TEAM_DISTRIBUTION.md | Project Documentation | 1.0.0 |
| CI-005 | docs/TEST_CASES.md | Test Documentation | 1.0.0 |
| CI-006 | admin/dashboard.php | Source Code | 1.0.0 |
| CI-007 | admin/request_detail.php | Source Code | 1.0.0 |
| CI-008 | admin/review_requests.php | Source Code | 1.0.0 |
| CI-009 | student/dashboard.php | Source Code | 1.0.0 |
| CI-010 | student/delete_request.php | Source Code | 1.0.0 |
| CI-011 | student/submit_request.php | Source Code | 1.0.0 |
| CI-012 | student/update_request.php | Source Code | 1.0.0 |
| CI-013 | student/view_requests.php | Source Code | 1.0.0 |
| CI-014 | config/auth.php | Configuration and Authentication | 1.0.0 |
| CI-015 | config/db.php | Database Configuration | 1.0.0 |
| CI-016 | database/schema.sql | Database Script | 1.0.0 |
| CI-017 | tests/system_test.php | Test Script | 1.0.0 |
| CI-018 | docs/SRS.md | Requirements Documentation | 1.0.0 |
| CI-019 | docs/SDD.md | Design Documentation | 1.0.0 |
| CI-020 | docs/ARCHITECTURE.md | Architecture Diagram | 1.0.0 |
| CI-021 | docs/ERD.md | Database Design Diagram | 1.0.0 |
| CI-022 | docs/USE_CASE.md | Use Case Diagram | 1.0.0 |
| CI-023 | docs/CI_REGISTER.md | SCM Documentation | 1.0.0 |
| CI-024 | docs/QA_RESULTS.md | Quality Assurance Documentation | 1.0.0 |
| CI-025 | docs/RELEASE_NOTES.md | Release Documentation | 1.0.0 |
| CI-026 | config/scm_config.json | SCM Configuration File | 1.0.0 |

Note: All 26 registered configuration items are available in the project repository. The assigned SCM versions represent the initial configuration registration, not the historical development versions of the project. Formal configuration approval remains pending.

## 3. Naming Convention

| Configuration Item | Naming Convention | Example |
|---|---|---|
| CI Identifier | CI-NNN | CI-001 |
| Documentation | UPPERCASE_WITH_UNDERSCORES.md | TEST_CASES.md |
| Source Code | lowercase_with_underscores.php | submit_request.php |
| Database Script | lowercase.sql | schema.sql |
| Configuration File | lowercase_with_underscores.json | scm_config.json |
| Test Script | lowercase_with_underscores.php | system_test.php |
| Baseline Tag | vMAJOR.MINOR.PATCH-type | v1.0.0-req |

## 4. Versioning Convention

The project adopts a three-part SCM versioning convention:

MAJOR.MINOR.PATCH

- MAJOR: Significant changes affecting system compatibility or architecture.
- MINOR: New features or functional improvements.
- PATCH: Bug fixes and minor corrections.

Examples:

- 1.0.0: Initial registered configuration version.
- 1.0.1: Minor correction or bug fix.
- 1.1.0: Additional functionality.
- 2.0.0: Major system modification.

Git commit hashes are used to identify exact file revisions.

## 5. Three-Tier Configuration Library

| Library | GitHub Branch | Purpose |
|---|---|---|
| Dynamic Library | feature/login and other feature branches | Development and experimentation |
| Controlled Library | develop | Integration, review and quality assurance |
| Static Library | main and approved release tags | Storage of approved and frozen configurations |

The main branch is intended to be protected through pull request reviews and approval requirements. Enforcement is subject to repository administrator configuration.

## 6. Proposed Baseline Identification

| Baseline | Git Tag | Configuration Items |
|---|---|---|
| Requirements Baseline | v1.0.0-req | CI-018 |
| Design Baseline | v1.0.0-des | CI-019, CI-020, CI-021, CI-022 |
| Product Baseline | v1.0.0-prod | Source code, configuration files, database scripts, test documentation, QA results and release notes |

All baselines require formal review and approval before being officially established.

## 7. Configuration Control

All changes to approved configuration items shall follow the formal configuration change control process.

Changes must be documented, reviewed, approved, implemented and verified before inclusion in an updated baseline.

GitHub shall be used to maintain version history, traceability and configuration integrity.
