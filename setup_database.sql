-- Quick Setup Database for P.P. Savani University
-- Fixed version - Run this file to create all tables

CREATE DATABASE IF NOT EXISTS student_portal;
USE student_portal;

-- Drop existing tables if any
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS qr_attendance_logs;
DROP TABLE IF EXISTS qr_attendance_sessions;
DROP TABLE IF EXISTS announcements;
DROP TABLE IF EXISTS attendance;
DROP TABLE IF EXISTS leaves;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL,
    profile_photo VARCHAR(300) DEFAULT NULL,
    parent_name VARCHAR(100) DEFAULT NULL,
    parent_email VARCHAR(100) DEFAULT NULL,
    parent_phone VARCHAR(20) DEFAULT NULL,
    parent_password VARCHAR(100) DEFAULT NULL,
    otp VARCHAR(6) DEFAULT NULL,
    otp_expiry DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Subjects Table
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(20) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Attendance Table
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject_id INT DEFAULT NULL,
    date DATE NOT NULL,
    status VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Leaves Table
CREATE TABLE leaves (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    from_date DATE NOT NULL,
    to_date DATE NOT NULL,
    reason TEXT NOT NULL,
    status VARCHAR(20) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Announcements Table
CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    category VARCHAR(50) DEFAULT 'General',
    priority VARCHAR(20) DEFAULT 'Medium',
    target_audience VARCHAR(20) DEFAULT 'All',
    is_active TINYINT(1) DEFAULT 1,
    expires_at DATETIME DEFAULT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- QR Attendance Sessions
CREATE TABLE qr_attendance_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_id INT NOT NULL,
    session_date DATE NOT NULL,
    qr_code VARCHAR(100) NOT NULL UNIQUE,
    start_time DATETIME NOT NULL,
    end_time DATETIME NOT NULL,
    location VARCHAR(100) DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- QR Attendance Logs
CREATE TABLE qr_attendance_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id INT NOT NULL,
    user_id INT NOT NULL,
    scanned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent TEXT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Sample Admin
INSERT INTO users (name, username, email, password, role) VALUES
('Admin User', 'admin', 'admin@ppsavani.ac.in', 'admin123', 'staff');

-- Insert Sample Student with Parent
INSERT INTO users (name, username, email, password, role, parent_name, parent_email, parent_phone, parent_password) VALUES
('John Doe', 'john', 'john@student.com', 'student123', 'student', 'Jane Doe', 'jane@parent.com', '+91 9876543210', 'parent123');

-- Insert Sample Subjects
INSERT INTO subjects (subject_name, subject_code) VALUES
('Mathematics', 'MATH101'),
('Physics', 'PHY101'),
('Chemistry', 'CHEM101'),
('Computer Science', 'CS101'),
('English', 'ENG101');

-- Insert Sample Announcement
INSERT INTO announcements (title, content, category, priority, target_audience, created_by) VALUES
('Welcome to P.P. Savani University', 'Welcome to the new academic year 2024-25! We wish all students success in their studies.', 'General', 'High', 'All', 1);

-- Success Message
SELECT 'Database setup completed successfully! You can now login.' AS Message;
