-- ========================================================================
-- UNIVERSITY STUDENT INFORMATION AND ACADEMIC MANAGEMENT SYSTEM
-- Bachelor of Computer Applications (BCA) - Course Project 2026
-- Database Schema & Seed Data
-- ========================================================================

CREATE DATABASE IF NOT EXISTS `student_mgmt_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `student_mgmt_db`;

-- --------------------------------------------------------
-- Table structure for table `users` (Module 1: Authentication)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(20) DEFAULT 'admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed default administrator account (Password: admin123)
INSERT INTO `users` (`id`, `username`, `full_name`, `email`, `password`, `role`) VALUES
(1, 'admin', 'System Administrator', 'admin@university.edu', '$2y$10$w3qYxWj65/NqNqI65qf9eO4yK4h1y4rSj0tI2tP8DqGZ1J.t67wqu', 'admin');

-- --------------------------------------------------------
-- Table structure for table `students` (Module 2: CRUD Management)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `reg_no` VARCHAR(30) NOT NULL UNIQUE,
  `name` VARCHAR(100) NOT NULL,
  `course` VARCHAR(50) NOT NULL,
  `semester` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `contact_no` VARCHAR(15) NOT NULL,
  `gender` VARCHAR(10) DEFAULT 'Male',
  `dob` DATE NULL,
  `cgpa` DECIMAL(3,2) DEFAULT 0.00,
  `address` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed sample university student records
INSERT INTO `students` (`id`, `reg_no`, `name`, `course`, `semester`, `email`, `contact_no`, `gender`, `dob`, `cgpa`, `address`) VALUES
(1, 'BCA2026001', 'Aarav Sharma', 'BCA', 'Semester 5', 'aarav.sharma@university.edu', '9876543210', 'Male', '2004-03-15', 8.75, '124 Academic Enclave, Block A'),
(2, 'BCA2026002', 'Priya Patel', 'BCA', 'Semester 5', 'priya.patel@university.edu', '9812345678', 'Female', '2004-07-22', 9.20, '45 Green Park Avenue, North Campus'),
(3, 'BCA2026003', 'Rohan Verma', 'BCA', 'Semester 3', 'rohan.verma@university.edu', '9723456789', 'Male', '2005-01-10', 7.80, '88 University Heights, Flat 3B'),
(4, 'BCA2026004', 'Ananya Iyer', 'BCA', 'Semester 1', 'ananya.iyer@university.edu', '9634567890', 'Female', '2006-09-05', 8.95, '12 Temple View Lane, South Wing'),
(5, 'BCA2026005', 'Vikram Singh', 'BCA', 'Semester 6', 'vikram.singh@university.edu', '9545678901', 'Male', '2003-11-30', 8.40, '67 Cyber City Road, Sector 4');
