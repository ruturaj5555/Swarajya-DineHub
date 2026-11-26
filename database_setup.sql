-- ============================================
--  Swarajya Hotel Management - Database Setup
--  Run this in phpMyAdmin or MySQL CLI
-- ============================================

-- Step 1: Create the database
CREATE DATABASE IF NOT EXISTS hotel_swarajya;
USE hotel_swarajya;

-- Step 2: Create reservations table
CREATE TABLE IF NOT EXISTS reservations (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    email       VARCHAR(100)  NOT NULL,
    phone       VARCHAR(15)   NOT NULL,
    num_people  INT           NOT NULL,
    date        DATE          NOT NULL,
    time        TIME          NOT NULL,
    comments    TEXT,
    newsletter  VARCHAR(5)    DEFAULT 'no',
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);

-- Step 3: Create admin table
CREATE TABLE IF NOT EXISTS admin (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    username  VARCHAR(50)  NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL   -- stores bcrypt hashed password
);

-- Step 4: Insert default admin account
--   Username : admin
--   Password : admin123
--   (password is bcrypt hashed — do NOT store plain text)
INSERT INTO admin (username, password)
VALUES ('admin', '$2y$10$Y5b1GZuHCFEHYL1T.0VVVuFSp3JJx5FcGx3OdFVMkMl9FRAeDIqIO');

-- ============================================
--  Done! Your database is ready.
--  Default login: admin / admin123
-- ============================================
