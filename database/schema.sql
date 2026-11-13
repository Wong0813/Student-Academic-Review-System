-- ========================================================
-- Student Academic Review System (SARS)
-- Database Schema (Compatible with MySQL and SQLite)
-- Course: DES3083 Systems Analysis and Design / Software Engineering
-- ========================================================

-- 1. Users Table (Member 1 - Authentication & RBAC)
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'student', -- 'student' or 'admin'
    matric_no VARCHAR(20) DEFAULT NULL,
    email VARCHAR(100) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 2. Academic Review Requests Table (Members 2, 3, 4, 5, 6)
CREATE TABLE IF NOT EXISTS academic_requests (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    matric_no VARCHAR(20) NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(20) NOT NULL,
    subject_name VARCHAR(100) NOT NULL,
    semester VARCHAR(50) NOT NULL,
    review_category VARCHAR(100) NOT NULL,
    justification TEXT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending', -- 'Pending', 'Approved', 'Rejected'
    admin_remarks TEXT DEFAULT NULL,
    reviewed_by VARCHAR(100) DEFAULT NULL,
    reviewed_at DATETIME DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ========================================================
-- Initial Seed Data for Testing & Demonstration
-- ========================================================

-- Default Passwords:
-- Admin: admin123
-- Students: password123
-- (Supports both bcrypt hash and plain fallback)

INSERT INTO users (username, password, full_name, role, matric_no, email) VALUES
('admin', '$2y$10$w091d3yEaFqK99sQ46l1I.cK6zZkGZJ9KxJ5.e05sW4G81qT3h.e2', 'Academic Review Board Admin', 'admin', 'ADM001', 'admin@upsi.edu.my'),
('D20231106337', '$2y$10$8u1M89iO6m.q5s1.2yT5beR8kO75YqP5/5r8nI2q57Vp7.4t2Q6.y', 'Wong Chun Liang', 'student', 'D20231106337', 'wongchunliang@siswa.upsi.edu.my'),
('D20231106001', '$2y$10$8u1M89iO6m.q5s1.2yT5beR8kO75YqP5/5r8nI2q57Vp7.4t2Q6.y', 'Nurul Aisyah Binti Razak', 'student', 'D20231106001', 'nurulaisyah@siswa.upsi.edu.my'),
('D20231106002', '$2y$10$8u1M89iO6m.q5s1.2yT5beR8kO75YqP5/5r8nI2q57Vp7.4t2Q6.y', 'Muhammad Farhan Bin Rosli', 'student', 'D20231106002', 'farhan@siswa.upsi.edu.my');

-- Initial review requests
INSERT INTO academic_requests (user_id, matric_no, student_name, subject_code, subject_name, semester, review_category, justification, status, admin_remarks, reviewed_by, reviewed_at) VALUES
(2, 'D20231106337', 'Wong Chun Liang', 'DES3083', 'Software Engineering Practice', 'Semester 1 2026/2027', 'Grade Remarking', 'Discrepancy identified between total marks awarded on Assignment 2 rubric and final portal record.', 'Pending', NULL, NULL, NULL),
(2, 'D20231106337', 'Wong Chun Liang', 'MTD3013', 'Database Systems Development', 'Semester 2 2025/2026', 'Final Result Appeal', 'Requesting recount of final exam Section B marks due to potential missing page during submission.', 'Approved', 'Review board verified with subject lecturer. Recount completed and verified.', 'Academic Review Board Admin', '2026-11-10 14:30:00'),
(3, 'D20231106001', 'Nurul Aisyah Binti Razak', 'DES3083', 'Software Engineering Practice', 'Semester 1 2026/2027', 'Assignment Re-evaluation', 'Submitted corrected documentation within grace period; seeking re-evaluation.', 'Rejected', 'Grace period deadline had passed prior to timestamp verification.', 'Academic Review Board Admin', '2026-11-12 09:15:00'),
(4, 'D20231106002', 'Muhammad Farhan Bin Rosli', 'CSC3024', 'Object-Oriented Programming', 'Semester 1 2026/2027', 'Exam Attendance Dispute', 'Medical certificate was submitted directly to clinic; attendance record marked absent incorrectly.', 'Pending', NULL, NULL, NULL);
