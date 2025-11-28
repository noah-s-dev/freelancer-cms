-- Freelancer Availability CMS Database Setup
-- This file creates the necessary database and tables for the system

-- Create database
CREATE DATABASE IF NOT EXISTS freelancer_cms;
USE freelancer_cms;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    bio TEXT,
    profile_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Create availability table
CREATE TABLE IF NOT EXISTS availability (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    status ENUM('available', 'busy', 'tentative') DEFAULT 'available',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_date (user_id, date),
    INDEX idx_date (date)
);

-- Create sessions table for session management
CREATE TABLE IF NOT EXISTS user_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_token VARCHAR(255) UNIQUE NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_token (session_token),
    INDEX idx_expires (expires_at)
);

-- Insert sample data for testing (passwords are the same for both users: password)
INSERT INTO users (username, email, password_hash, full_name, bio) VALUES
('admin', 'admin@example.com', '$2y$10$pN3DwsrMRuqYJHcpX.HUl.ZLzns/DNNUMY5B86Jz4OFobsY6Kce6G', 'Admin User', 'Admin User'),
('demo', 'demo@example.com', '$2y$10$pN3DwsrMRuqYJHcpX.HUl.ZLzns/DNNUMY5B86Jz4OFobsY6Kce6G', 'Demo User', 'Demo User');

-- Insert sample availability data
INSERT INTO availability (user_id, date, start_time, end_time, status, notes) VALUES
(1, '2025-01-15', '09:00:00', '12:00:00', 'available', 'Morning availability for new projects'),
(1, '2025-01-15', '14:00:00', '17:00:00', 'available', 'Afternoon slot available'),
(1, '2025-01-16', '10:00:00', '16:00:00', 'busy', 'Working on existing project'),
(2, '2025-01-15', '08:00:00', '11:00:00', 'available', 'Early morning availability'),
(2, '2025-01-16', '13:00:00', '18:00:00', 'tentative', 'Might be available depending on client response');

-- Create indexes for better performance
CREATE INDEX idx_availability_status ON availability(status);
CREATE INDEX idx_users_active ON users(is_active);

