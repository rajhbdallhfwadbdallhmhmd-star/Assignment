CREATE DATABASE IF NOT EXISTS abdullah_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE abdullah_store;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','enduser') NOT NULL DEFAULT 'enduser',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin: username admin, password Admin@123
INSERT IGNORE INTO users (username, password_hash, role)
VALUES ('admin', '$2y$12$AUvcsbFMVNUOSa4eZUf8Y.qyQDWVUPiwONPdmu67ZSEvB20LmE0Mm', 'admin');
