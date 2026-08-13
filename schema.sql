-- Drilla Kenya database schema
-- Run this once in phpMyAdmin / MySQL to set up the database

CREATE DATABASE IF NOT EXISTS drilla_kenya;
USE drilla_kenya;

CREATE TABLE IF NOT EXISTS signups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    style_preference VARCHAR(50),
    is_artist VARCHAR(3) DEFAULT 'no',
    sms_alerts TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);