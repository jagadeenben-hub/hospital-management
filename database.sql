-- ============================================================================
-- AURA HEALTHCARE - ENTERPRISE HOSPITAL MANAGEMENT SYSTEM DATABASE SCHEMA
-- Final Year Engineering Project Submission (MySQL 8.0 / MariaDB)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `hospital_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `hospital_db`;

-- ----------------------------------------------------------------------------
-- 1. Table Structure: USERS & AUTHENTICATION
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `role` ENUM('Admin', 'Doctor', 'Nurse', 'Receptionist', 'Patient') NOT NULL DEFAULT 'Admin',
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample Users
INSERT INTO `users` (`username`, `password`, `full_name`, `email`, `role`) VALUES
('admin', '$2y$10$abcdefghijklmnopqrstuv', 'Dr. Priya Sharma', 'admin@aurahealth.com', 'Admin'),
('dr_rajesh', '$2y$10$abcdefghijklmnopqrstuv', 'Dr. Rajesh Kumar', 'rajesh@aurahealth.com', 'Doctor'),
('dr_ananya', '$2y$10$abcdefghijklmnopqrstuv', 'Dr. Ananya Roy', 'ananya@aurahealth.com', 'Doctor');

-- ----------------------------------------------------------------------------
-- 2. Table Structure: DEPARTMENTS
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `departments` (
  `dept_id` INT AUTO_INCREMENT PRIMARY KEY,
  `dept_name` VARCHAR(100) NOT NULL,
  `head_doctor` VARCHAR(100),
  `total_beds` INT DEFAULT 30,
  `occupied_beds` INT DEFAULT 0,
  `status` VARCHAR(20) DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `departments` (`dept_name`, `head_doctor`, `total_beds`, `occupied_beds`) VALUES
('Cardiology', 'Dr. Rajesh Kumar', 40, 32),
('Neurology', 'Dr. Ananya Roy', 25, 22),
('ICU & Emergency', 'Dr. S. Nambiar', 20, 18),
('Orthopedics', 'Dr. Vikram Seth', 35, 25),
('Pediatrics', 'Dr. Priya Sharma', 30, 14);

-- ----------------------------------------------------------------------------
-- 3. Table Structure: DOCTORS
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `doctors` (
  `doctor_id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `specialty` VARCHAR(100) NOT NULL,
  `qualification` VARCHAR(100) NOT NULL,
  `experience_years` INT NOT NULL,
  `phone` VARCHAR(20),
  `email` VARCHAR(100),
  `available_time` VARCHAR(100),
  `consultation_fee` DECIMAL(10,2) DEFAULT 500.00,
  `rating` DECIMAL(3,2) DEFAULT 4.90,
  `image_path` VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `doctors` (`full_name`, `specialty`, `qualification`, `experience_years`, `phone`, `email`, `available_time`, `consultation_fee`, `image_path`) VALUES
('Dr. Rajesh Kumar', 'Cardiology', 'MD, DM (Cardiology)', 18, '+91 98765 11111', 'rajesh@aurahealth.com', '09:00 AM - 02:00 PM', 800.00, 'assets/images/doctor_male.jpg'),
('Dr. Ananya Roy', 'Neurology', 'MD, MCh (Neurosurgery)', 14, '+91 98765 22222', 'ananya@aurahealth.com', '11:00 AM - 04:00 PM', 1000.00, 'assets/images/doctor_female.jpg'),
('Dr. Vikram Seth', 'Orthopedics', 'MS (Ortho), Fellow Arthroplasty', 12, '+91 98765 33333', 'vikram@aurahealth.com', '02:00 PM - 08:00 PM', 700.00, 'assets/images/doctor_male.jpg');

-- ----------------------------------------------------------------------------
-- 4. Table Structure: PATIENTS
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `patients` (
  `patient_id` VARCHAR(20) PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `age` INT NOT NULL,
  `gender` ENUM('Male', 'Female', 'Other') NOT NULL,
  `blood_group` VARCHAR(10) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `address` TEXT,
  `diagnosis` VARCHAR(255),
  `assigned_doctor_id` INT,
  `status` ENUM('In-Patient', 'Out-Patient', 'Emergency', 'Discharged') DEFAULT 'In-Patient',
  `admission_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`assigned_doctor_id`) REFERENCES `doctors`(`doctor_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `patients` (`patient_id`, `full_name`, `age`, `gender`, `blood_group`, `phone`, `diagnosis`, `assigned_doctor_id`, `status`) VALUES
('PAT-9821', 'Suresh Kumar', 45, 'Male', 'O+', '+91 98765 43210', 'Acute Angina / Coronary Disease', 1, 'Emergency'),
('PAT-9820', 'Anita Patel', 32, 'Female', 'B+', '+91 91234 56789', 'Chronic Migraine & Neuralgia', 2, 'In-Patient'),
('PAT-9819', 'Vikram Rao', 28, 'Male', 'A-', '+91 99887 76655', 'Right Knee Ligament Fracture', 3, 'Discharged');

-- ----------------------------------------------------------------------------
-- 5. Table Structure: APPOINTMENTS
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `appointments` (
  `appointment_id` INT AUTO_INCREMENT PRIMARY KEY,
  `patient_name` VARCHAR(100) NOT NULL,
  `doctor_id` INT NOT NULL,
  `department` VARCHAR(100) NOT NULL,
  `appointment_date` DATE NOT NULL,
  `appointment_time` TIME NOT NULL,
  `type` ENUM('In-Person', 'Video Call') DEFAULT 'In-Person',
  `status` ENUM('Scheduled', 'Completed', 'Cancelled') DEFAULT 'Scheduled',
  FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`doctor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `appointments` (`patient_name`, `doctor_id`, `department`, `appointment_date`, `appointment_time`, `type`, `status`) VALUES
('Karthik Raja', 1, 'Cardiology', CURRENT_DATE(), '10:30:00', 'In-Person', 'Scheduled'),
('Divya Bharathi', 2, 'Neurology', CURRENT_DATE(), '11:15:00', 'Video Call', 'Scheduled'),
('Subramaniam N', 3, 'Orthopedics', CURRENT_DATE(), '09:00:00', 'In-Person', 'Completed');

-- ----------------------------------------------------------------------------
-- 6. Table Structure: PATIENT VITALS & TELEMETRY
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `patient_vitals` (
  `vital_id` INT AUTO_INCREMENT PRIMARY KEY,
  `patient_id` VARCHAR(20) NOT NULL,
  `heart_rate_bpm` INT NOT NULL,
  `blood_pressure` VARCHAR(20) NOT NULL,
  `spo2_percent` INT NOT NULL,
  `temperature_f` DECIMAL(4,1) NOT NULL,
  `recorded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`patient_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `patient_vitals` (`patient_id`, `heart_rate_bpm`, `blood_pressure`, `spo2_percent`, `temperature_f`) VALUES
('PAT-9821', 98, '138/92', 96, 98.6),
('PAT-9820', 74, '120/80', 99, 98.4);
