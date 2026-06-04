-- ============================================
-- Online Library Management System
-- Database Setup File
-- Run this file in phpMyAdmin or MySQL CLI
-- ============================================

-- Step 1: Create and select the database
CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

-- ============================================
-- Table 1: admin
-- Stores admin login credentials
-- ============================================
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin credentials: admin / admin123
INSERT INTO admin (username, password) VALUES ('admin', 'admin123');

-- ============================================
-- Table 2: books
-- Stores all book records
-- ============================================
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(100) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    available INT NOT NULL DEFAULT 1,
    added_on DATE DEFAULT (CURRENT_DATE),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample book data
INSERT INTO books (title, author, category, quantity, available) VALUES
('Introduction to Algorithms', 'Thomas H. Cormen', 'Computer Science', 3, 3),
('Clean Code', 'Robert C. Martin', 'Programming', 2, 2),
('The Great Gatsby', 'F. Scott Fitzgerald', 'Fiction', 4, 4),
('Physics Vol. 1', 'H.C. Verma', 'Science', 5, 5),
('Database Systems', 'Ramez Elmasri', 'Computer Science', 2, 2),
('Wings of Fire', 'A.P.J. Abdul Kalam', 'Biography', 3, 3);

-- ============================================
-- Table 3: students
-- Stores registered student details
-- ============================================
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(15),
    registered_on DATE DEFAULT (CURRENT_DATE),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample student data
INSERT INTO students (student_id, name, email, phone) VALUES
('STU001', 'Rahul Sharma', 'rahul@example.com', '9876543210'),
('STU002', 'Priya Singh', 'priya@example.com', '9876543211'),
('STU003', 'Amit Kumar', 'amit@example.com', '9876543212');

-- ============================================
-- Table 4: issued_books
-- Tracks which books are issued to which student
-- ============================================
CREATE TABLE IF NOT EXISTS issued_books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    student_id INT NOT NULL,
    issue_date DATE NOT NULL,
    return_date DATE DEFAULT NULL,
    status ENUM('issued', 'returned') DEFAULT 'issued',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);
