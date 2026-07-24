CREATE DATABASE IF NOT EXISTS uji_junior_programmer
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE uji_junior_programmer;

CREATE TABLE IF NOT EXISTS students (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    phone VARCHAR(25) NOT NULL,
    address VARCHAR(255) NOT NULL,
    education VARCHAR(80) NOT NULL,
    programming_language VARCHAR(80) NOT NULL,
    status ENUM('registered', 'tested', 'passed', 'failed') NOT NULL DEFAULT 'registered',
    score TINYINT UNSIGNED NULL,
    test_date DATE NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

INSERT INTO students (name, email, phone, address, education, programming_language, status, score, test_date, created_at, updated_at) VALUES
('Budi Santoso', 'budi@example.test', '081234567890', 'Jakarta Selatan', 'SMK RPL', 'PHP Laravel', 'passed', 88, '2026-07-24', NOW(), NOW()),
('Siti Aminah', 'siti@example.test', '082112223333', 'Depok', 'D3 Teknik Informatika', 'JavaScript', 'registered', NULL, '2026-07-25', NOW(), NOW());
