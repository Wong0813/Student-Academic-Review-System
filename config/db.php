<?php
// ========================================================
// Student Academic Review System (SARS)
// Database Connection Configuration
// Supports SQLite (default, zero configuration) and MySQL
// ========================================================

$DB_DRIVER = 'sqlite'; // 'sqlite' or 'mysql'

// MySQL Configurations (if switching to MySQL)
$DB_HOST = 'localhost';
$DB_PORT = '3306';
$DB_NAME = 'student_academic_review';
$DB_USER = 'root';
$DB_PASS = '';

try {
    if ($DB_DRIVER === 'sqlite') {
        $dbPath = __DIR__ . '/../database/database.sqlite';
        $isNewDb = !file_exists($dbPath);
        
        $pdo = new PDO("sqlite:" . $dbPath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        // Auto-initialize SQLite database if new or empty
        if ($isNewDb || filesize($dbPath) === 0) {
            init_sqlite_database($pdo);
        }
    } else {
        // MySQL connection
        $dsn = "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4";
        $pdo = new PDO($dsn, $DB_USER, $DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    die("Database Connection Error: " . htmlspecialchars($e->getMessage()));
}

/**
 * Initialize SQLite database tables and default seed data
 */
function init_sqlite_database(PDO $pdo) {
    // 1. Users Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        role VARCHAR(20) NOT NULL DEFAULT 'student',
        matric_no VARCHAR(20) DEFAULT NULL,
        email VARCHAR(100) DEFAULT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // 2. Academic Requests Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS academic_requests (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        matric_no VARCHAR(20) NOT NULL,
        student_name VARCHAR(100) NOT NULL,
        subject_code VARCHAR(20) NOT NULL,
        subject_name VARCHAR(100) NOT NULL,
        semester VARCHAR(50) NOT NULL,
        review_category VARCHAR(100) NOT NULL,
        justification TEXT NOT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'Pending',
        admin_remarks TEXT DEFAULT NULL,
        reviewed_by VARCHAR(100) DEFAULT NULL,
        reviewed_at DATETIME DEFAULT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    // Check if users exist
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    if ($stmt->fetchColumn() == 0) {
        $adminPass = password_hash('admin123', PASSWORD_BCRYPT);
        $stdPass = password_hash('password123', PASSWORD_BCRYPT);

        $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, role, matric_no, email) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['admin', $adminPass, 'Academic Review Board Admin', 'admin', 'ADM001', 'admin@upsi.edu.my']);
        $stmt->execute(['D20231106337', $stdPass, 'Wong Chun Liang', 'student', 'D20231106337', 'wongchunliang@siswa.upsi.edu.my']);
        $stmt->execute(['D20231106001', $stdPass, 'Nurul Aisyah Binti Razak', 'student', 'D20231106001', 'nurulaisyah@siswa.upsi.edu.my']);
        $stmt->execute(['D20231106002', $stdPass, 'Muhammad Farhan Bin Rosli', 'student', 'D20231106002', 'farhan@siswa.upsi.edu.my']);

        // Insert sample requests
        $reqStmt = $pdo->prepare("INSERT INTO academic_requests 
            (user_id, matric_no, student_name, subject_code, subject_name, semester, review_category, justification, status, admin_remarks, reviewed_by, reviewed_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $reqStmt->execute([
            2, 'D20231106337', 'Wong Chun Liang', 'DES3083', 'Software Engineering Practice', 
            'Semester 1 2026/2027', 'Grade Remarking', 
            'Discrepancy identified between total marks awarded on Assignment 2 rubric and final portal record.', 
            'Pending', null, null, null
        ]);

        $reqStmt->execute([
            2, 'D20231106337', 'Wong Chun Liang', 'MTD3013', 'Database Systems Development', 
            'Semester 2 2025/2026', 'Final Result Appeal', 
            'Requesting recount of final exam Section B marks due to potential missing page during submission.', 
            'Approved', 'Review board verified with subject lecturer. Recount completed and verified.', 
            'Academic Review Board Admin', '2026-11-10 14:30:00'
        ]);

        $reqStmt->execute([
            3, 'D20231106001', 'Nurul Aisyah Binti Razak', 'DES3083', 'Software Engineering Practice', 
            'Semester 1 2026/2027', 'Assignment Re-evaluation', 
            'Submitted corrected documentation within grace period; seeking re-evaluation.', 
            'Rejected', 'Grace period deadline had passed prior to timestamp verification.', 
            'Academic Review Board Admin', '2026-11-12 09:15:00'
        ]);

        $reqStmt->execute([
            4, 'D20231106002', 'Muhammad Farhan Bin Rosli', 'CSC3024', 'Object-Oriented Programming', 
            'Semester 1 2026/2027', 'Exam Attendance Dispute', 
            'Medical certificate was submitted directly to clinic; attendance record marked absent incorrectly.', 
            'Pending', null, null, null
        ]);
    }
}
