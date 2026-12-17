# System Architecture Diagram

## Student Academic Review System (SARS)

**Configuration Item ID:** CI-020  
**SCM Document Version:** 1.0.0  
**Baseline:** Design Baseline (v1.0.0-des)  
**Document Status:** Proposed - Pending Approval

## 1. Architecture Overview

The Student Academic Review System adopts an MVC-oriented lightweight web architecture using PHP and a relational database. The system is logically organized into three layers: Presentation Layer, Application Layer and Data Layer.

## 2. System Architecture Diagram

```mermaid
flowchart TD
    A[Student] --> C[Web Browser]
    B[Administrator] --> C

    subgraph P[Presentation Layer]
        C --> D[Student Interface]
        C --> E[Admin Interface]
    end

    subgraph L[Application Layer]
        D --> F[Authentication and Access Control]
        E --> F
        F --> G[Student Request Management]
        F --> H[Admin Review and Decision]
    end

    subgraph DB[Data Layer]
        G --> I[Database Connection]
        H --> I
        I --> J[(Relational Database)]
    end
```

## 3. Architecture Components

| Layer | Description |
|---|---|
| Presentation Layer | Provides student and administrator web interfaces. |
| Application Layer | Handles authentication, validation, request management and administrative decisions. |
| Data Layer | Manages database connections, user information and academic review records. |

## 4. Configuration Management

The architecture document is maintained in the GitHub repository and is proposed for inclusion in the official Design Baseline. Any subsequent changes shall follow the configuration change control process.

## 5. Source Documentation

This logical architecture is derived from ITERATION_1.md, ITERATION_2.md, ITERATION_3.md and SDD.md.
