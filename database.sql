-- ============================================================
-- Employee Information System - Database Schema
-- Import this file into MySQL/MariaDB (e.g. via phpMyAdmin
-- or:  mysql -u root -p < database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS eis_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eis_db;

-- ------------------------------------------------------------
-- Users (system / admin logins)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Departments
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Employees
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_code VARCHAR(20) NOT NULL UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    gender ENUM('Male','Female','Other') DEFAULT NULL,
    date_of_birth DATE DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    department_id INT DEFAULT NULL,
    designation VARCHAR(100) DEFAULT NULL,
    date_hired DATE DEFAULT NULL,
    salary DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('Active','Inactive','On Leave') NOT NULL DEFAULT 'Active',
    photo VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Seed data: a few departments to get started
-- ------------------------------------------------------------
INSERT INTO departments (name, description) VALUES
('Human Resources', 'Handles recruitment, employee relations and welfare'),
('Information Technology', 'Manages systems, software and IT support'),
('Finance', 'Handles budgeting, payroll and accounting'),
('Marketing', 'Handles branding, promotions and sales support');

-- ------------------------------------------------------------
-- NOTE: No admin user is seeded here because passwords must be
-- hashed with PHP's password_hash(). After importing this file,
-- open create_admin.php in your browser ONCE to create the
-- first admin account, then delete that file.
-- ------------------------------------------------------------
