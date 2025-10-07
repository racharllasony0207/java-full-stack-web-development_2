-- Database: user_auth
CREATE DATABASE IF NOT EXISTS user_auth
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE user_auth;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Optional test user (password: test123)
INSERT INTO users (username, email, password)
VALUES ('testuser', 'test@example.com', '$2y$10$eImiTXuWVxfM37uY4JANjQe1Xkzv.u0/lX5fJrW9VdV4lzyMz/.Gq'); 
