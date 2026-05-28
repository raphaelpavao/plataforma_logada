CREATE DATABASE IF NOT EXISTS platform_base
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE platform_base;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL DEFAULT NULL,
    UNIQUE KEY uq_users_email (email),
    KEY idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (name, email, password, role)
VALUES (
    'Administrador',
    'admin@teste.com',
    '$2y$10$oz8bxc5lG6ZNyDBpu65zwerk.7YiEj2h/Iq7VeYZGGQCI4TSq06Zi',
    'admin'
)
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    role = VALUES(role),
    deleted_at = NULL;
