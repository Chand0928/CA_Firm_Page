CREATE DATABASE IF NOT EXISTS ca_firm_db;
USE ca_firm_db;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    city VARCHAR(100) NOT NULL,
    service VARCHAR(100) NOT NULL,
    message TEXT,
    status ENUM('New', 'Contacted', 'Closed') DEFAULT 'New',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert a default admin user
-- Email: admin@example.com
-- Password: password123
INSERT INTO admins (name, email, password) VALUES ('Super Admin', 'admin@example.com', '$2y$10$tZ2.9/5G5n.u0R/e1L1/MOKg8zW9sHYTjFpS1f2R5HkE1r5W/B7u6') ON DUPLICATE KEY UPDATE name=name;
