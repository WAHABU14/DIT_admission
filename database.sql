-- DIT Application Portal
-- Import this file in phpMyAdmin (XAMPP) before opening the site.

CREATE DATABASE IF NOT EXISTS dit_applications
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE dit_applications;

CREATE TABLE IF NOT EXISTS applications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    application_number VARCHAR(30) DEFAULT NULL UNIQUE,
    first_name VARCHAR(80) NOT NULL,
    middle_name VARCHAR(80) DEFAULT NULL,
    last_name VARCHAR(80) NOT NULL,
    gender ENUM('Male', 'Female') NOT NULL,
    date_of_birth DATE NOT NULL,
    nationality VARCHAR(80) NOT NULL,
    national_id VARCHAR(50) DEFAULT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    region VARCHAR(80) NOT NULL,
    district VARCHAR(80) NOT NULL,
    postal_address VARCHAR(255) DEFAULT NULL,
    programme VARCHAR(150) NOT NULL,
    entry_level ENUM('Certificate', 'Diploma', 'Degree') NOT NULL,
    study_mode ENUM('Full-time', 'Evening', 'Weekend') NOT NULL,
    previous_school VARCHAR(180) NOT NULL,
    qualification ENUM('CSEE', 'ACSEE', 'Diploma', 'Other') NOT NULL,
    graduation_year SMALLINT UNSIGNED NOT NULL,
    index_number VARCHAR(50) DEFAULT NULL,
    guardian_name VARCHAR(150) NOT NULL,
    guardian_relationship VARCHAR(60) NOT NULL,
    guardian_phone VARCHAR(30) NOT NULL,
    guardian_occupation VARCHAR(100) DEFAULT NULL,
    motivation TEXT DEFAULT NULL,
    photo_path VARCHAR(255) DEFAULT NULL,
    declaration TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('Pending', 'Under Review', 'Accepted', 'Rejected') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_programme (programme),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
