-- Database Setup Script for Rental Vehicle Management System
-- Run this script in phpMyAdmin or MySQL command line

-- Create database
CREATE DATABASE IF NOT EXISTS rental_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE rental_db;

-- Table: vehicles
CREATE TABLE IF NOT EXISTS vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_name VARCHAR(100) NOT NULL,
    vehicle_type ENUM('Car', 'SUV', 'Van', 'Motorcycle', 'Truck') NOT NULL,
    brand VARCHAR(50) NOT NULL,
    model VARCHAR(50) NOT NULL,
    year YEAR NOT NULL,
    price_per_day DECIMAL(10, 2) NOT NULL,
    availability ENUM('Available', 'Rented', 'Maintenance') DEFAULT 'Available',
    description TEXT,
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_availability (availability),
    INDEX idx_vehicle_type (vehicle_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: employees
CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    position VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    hire_date DATE NOT NULL,
    salary DECIMAL(10, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: users (for authentication)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    student_id VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'employee', 'customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_student_id (student_id),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: rentals
CREATE TABLE IF NOT EXISTS rentals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    vehicle_id INT NOT NULL,
    rental_date DATE NOT NULL,
    return_date DATE NOT NULL,
    total_cost DECIMAL(10, 2) NOT NULL,
    status ENUM('Active', 'Completed', 'Cancelled') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_user_id (user_id),
    INDEX idx_vehicle_id (vehicle_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data for vehicles
INSERT INTO vehicles (vehicle_name, vehicle_type, brand, model, year, price_per_day, availability, description) VALUES
('Toyota Camry 2023', 'Car', 'Toyota', 'Camry', 2023, 45.00, 'Available', 'Comfortable sedan with excellent fuel efficiency'),
('Honda CR-V 2024', 'SUV', 'Honda', 'CR-V', 2024, 65.00, 'Available', 'Spacious SUV perfect for family trips'),
('Ford Transit Van', 'Van', 'Ford', 'Transit', 2022, 85.00, 'Available', 'Large cargo van for moving and deliveries'),
('Harley Davidson Street', 'Motorcycle', 'Harley Davidson', 'Street 750', 2023, 35.00, 'Available', 'Classic motorcycle for adventure enthusiasts'),
('Tesla Model 3', 'Car', 'Tesla', 'Model 3', 2024, 95.00, 'Available', 'Electric vehicle with autopilot features');

-- Sample data for employees
INSERT INTO employees (name, email, position, phone, hire_date, salary) VALUES
('John Smith', 'john.smith@rental.com', 'Manager', '555-0101', '2020-01-15', 55000.00),
('Sarah Johnson', 'sarah.j@rental.com', 'Customer Service', '555-0102', '2021-03-20', 38000.00),
('Michael Brown', 'mike.brown@rental.com', 'Mechanic', '555-0103', '2019-07-10', 42000.00),
('Emily Davis', 'emily.d@rental.com', 'Sales Representative', '555-0104', '2022-02-01', 40000.00);

-- Create default admin user (password: admin123 - hashed)
INSERT INTO users (full_name, student_id, email, password, role) VALUES
('Admin User', 'ADMIN001', 'admin@rental.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Note: The password hash above is for 'admin123'. Change it after first login!