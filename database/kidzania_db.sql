-- KidZania e-Ticketing System
-- First-time schema for MySQL 8.0.16+ or MariaDB 10.4+.
-- CREATE TABLE IF NOT EXISTS makes re-importing non-destructive.

CREATE DATABASE IF NOT EXISTS kidzania_eticketing
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE kidzania_eticketing;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    username VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    role ENUM('customer') NOT NULL DEFAULT 'customer',
    regdate DATE NOT NULL DEFAULT (CURRENT_DATE),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    booking_code VARCHAR(30) NOT NULL UNIQUE,
    booking_date DATE NOT NULL,
    ticket_category VARCHAR(80) NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    quantity INT UNSIGNED NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_bookings_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT chk_booking_quantity CHECK (quantity BETWEEN 1 AND 20),
    INDEX idx_bookings_user_id (user_id),
    INDEX idx_bookings_booking_date (booking_date)
) ENGINE=InnoDB;
