-- MAL Database Schema
-- Create Database
CREATE DATABASE IF NOT EXISTS mal_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mal_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    username VARCHAR(100) UNIQUE NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Clients Table
CREATE TABLE IF NOT EXISTS clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NULL,
    phone VARCHAR(50) NULL,
    address TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Brands Table
CREATE TABLE IF NOT EXISTS brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Office Types Table
CREATE TABLE IF NOT EXISTS office_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Technicians Table
CREATE TABLE IF NOT EXISTS technicians (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NULL,
    phone VARCHAR(50) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Models Table
CREATE TABLE IF NOT EXISTS models (
    id INT AUTO_INCREMENT PRIMARY KEY,
    brand_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Laptops Table
CREATE TABLE IF NOT EXISTS laptops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    input_date DATE NOT NULL,
    client_id INT NOT NULL,
    brand_id INT NOT NULL,
    model_id INT NOT NULL,
    serial_number VARCHAR(255) NOT NULL,
    email VARCHAR(255) NULL,
    password VARCHAR(255) NULL,
    pin VARCHAR(50) NULL,
    email_verification VARCHAR(255) NULL,
    windows_license VARCHAR(255) NOT NULL,
    windows_license_type ENUM('Home', 'Pro', 'Education', 'Enterprise') NOT NULL,
    office_license VARCHAR(255) NOT NULL,
    office_type_id INT NOT NULL,
    technician_id INT NOT NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    FOREIGN KEY (brand_id) REFERENCES brands(id) ON DELETE CASCADE,
    FOREIGN KEY (model_id) REFERENCES models(id) ON DELETE CASCADE,
    FOREIGN KEY (office_type_id) REFERENCES office_types(id) ON DELETE CASCADE,
    FOREIGN KEY (technician_id) REFERENCES technicians(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Default Data
-- Users (password: password)
INSERT INTO users (name, username, email, password, role) VALUES
('Admin', 'admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('User', 'user', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Clients
INSERT INTO clients (name, email, phone, address) VALUES
('PT. Teknologi Maju', 'info@tekmaju.com', '081234567890', 'Jakarta'),
('CV. Digital Solutions', 'contact@digitalsol.com', '081234567891', 'Bandung'),
('UD. Sentosa', 'info@sentosa.com', '081234567892', 'Surabaya'),
('PT. Global Indah', 'info@globalindah.com', '081234567893', 'Medan'),
('Toko Abadi', 'info@abadi.com', '081234567894', 'Semarang');

-- Brands
INSERT INTO brands (name) VALUES
('ASUS'), ('Lenovo'), ('HP'), ('Dell'), ('Acer'), ('MSI'), ('Apple'), ('Toshiba');

-- Office Types
INSERT INTO office_types (name) VALUES
('Office 2019'), ('Office 2021'), ('Office 365'), ('Office Home & Student'), 
('Office Home & Business'), ('Office Professional'), ('Office Standard');

-- Technicians
INSERT INTO technicians (name, email, phone) VALUES
('Ahmad Rizki', 'ahmad@mal.com', '081234567890'),
('Budi Santoso', 'budi@mal.com', '081234567891'),
('Citra Dewi', 'citra@mal.com', '081234567892'),
('Doni Pratama', 'doni@mal.com', '081234567893');

-- Models
INSERT INTO models (brand_id, name) VALUES
(1, 'VivoBook 14'), (1, 'VivoBook 15'), (1, 'ZenBook 14'), (1, 'ROG Strix'), (1, 'TUF Gaming'),
(2, 'IdeaPad 3'), (2, 'IdeaPad 5'), (2, 'ThinkPad E14'), (2, 'ThinkPad X1'), (2, 'Legion 5'),
(3, 'Pavilion 14'), (3, 'Pavilion 15'), (3, 'Envy 13'), (3, 'Spectre x360'), (3, 'Omen 15'),
(4, 'Inspiron 14'), (4, 'Inspiron 15'), (4, 'XPS 13'), (4, 'XPS 15'), (4, 'G15 Gaming'),
(5, 'Aspire 3'), (5, 'Aspire 5'), (5, 'Swift 3'), (5, 'Predator Helios'), (5, 'Nitro 5'),
(6, 'Modern 14'), (6, 'Modern 15'), (6, 'Prestige 14'), (6, 'GF63 Thin'), (6, 'Katana GF66'),
(7, 'MacBook Air M1'), (7, 'MacBook Air M2'), (7, 'MacBook Pro 13'), (7, 'MacBook Pro 14'), (7, 'MacBook Pro 16'),
(8, 'Satellite Pro'), (8, 'Tecra A50'), (8, 'Portege X30'), (8, 'Dynabook Satellite'), (8, 'Dynabook Tecra');
