-- =====================================================================
--  Employee Management System - database setup script
--  Database : employee_management
--  Tables   : admins, departments, employees
--
--  HOW TO USE
--  1. Open phpMyAdmin (http://localhost/phpmyadmin).
--  2. Click "Import", choose this file and press "Go".
--  Or, from a terminal:  mysql -u root < employee_management.sql
--
--  WARNING: running this file again erases the data in these three tables.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS employee_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE employee_management;

-- Drop the tables (child table first) so the script can be run again.
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS employees;
DROP TABLE IF EXISTS departments;
DROP TABLE IF EXISTS admins;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- Table 1: admins - login accounts for administrators
-- ---------------------------------------------------------------------
CREATE TABLE admins (
    id              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    username        VARCHAR(50)   NOT NULL,
    password_hash   VARCHAR(255)  NOT NULL,   -- bcrypt hash, never the plain password
    full_name       VARCHAR(100)  NOT NULL,   -- name of the administrator
    created_at      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_admins_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table 2: departments - department master data
-- ---------------------------------------------------------------------
CREATE TABLE departments (
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name        VARCHAR(100)  NOT NULL,
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_departments_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Table 3: employees - one row per employee
-- ---------------------------------------------------------------------
CREATE TABLE employees (
    id              INT UNSIGNED                NOT NULL AUTO_INCREMENT,
    name            VARCHAR(100)                NOT NULL,
    email           VARCHAR(150)                NOT NULL,
    mobile          CHAR(10)                    NOT NULL,
    department_id   INT UNSIGNED                NOT NULL,
    designation     VARCHAR(100)                NOT NULL,
    salary          DECIMAL(12,2)               NOT NULL,
    joining_date    DATE                        NOT NULL,
    status          ENUM('Active','Inactive')   NOT NULL DEFAULT 'Active',
    created_at      TIMESTAMP                   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP                   NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_employees_email (email),
    KEY idx_employees_department (department_id),
    KEY idx_employees_status (status),
    CONSTRAINT fk_employees_department
        FOREIGN KEY (department_id) REFERENCES departments (id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Sample data
-- change, add or remove any of the rows below.
-- ---------------------------------------------------------------------
INSERT INTO departments (name) VALUES
    ('Engineering'),
    ('Human Resources'),
    ('Finance'),
    ('Sales'),
    ('Marketing'),
    ('Operations');

-- Test administrator (local demo only)
--   Username : admin
--   Password : Admin@123
--   change this password after the first login (see README.md).
INSERT INTO admins (username, password_hash, full_name) VALUES
    ('admin', '$2y$10$qg.XcfcSFH2H5xA/4d4c/uFm28eMQtF0UXfdz4XmkyoMXa8dhWSNm', 'System Administrator');

-- Sample employees (fictional data)
INSERT INTO employees (name, email, mobile, department_id, designation, salary, joining_date, status) VALUES
    ('Aarav Sharma', 'aarav.sharma@example.com', '9876500001', 1, 'Software Engineer',  65000.00, '2023-04-10', 'Active'),
    ('Priya Nair',   'priya.nair@example.com',   '9876500002', 2, 'HR Executive',       45000.00, '2022-08-01', 'Active'),
    ('Rohan Mehta',  'rohan.mehta@example.com',  '9876500003', 3, 'Accountant',         52000.00, '2021-11-15', 'Inactive'),
    ('Sneha Iyer',   'sneha.iyer@example.com',   '9876500004', 1, 'QA Engineer',        58000.00, '2024-01-22', 'Active'),
    ('Karan Verma',  'karan.verma@example.com',  '9876500005', 4, 'Sales Associate',    40000.00, '2024-06-03', 'Active');
