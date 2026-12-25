CREATE DATABASE IF NOT EXISTS exam_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE exam_app;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS equipment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inventory_number VARCHAR(50) NOT NULL,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(500) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    author_id INT NOT NULL,
    FOREIGN KEY (author_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- Выполнить отдельно после регистрации exam_admin:
-- UPDATE users SET role = 'admin' WHERE login = 'exam_admin';

-- Если таблица equipment уже создана по прежней версии без стоимости,
-- выполните отдельно только один раз:
-- ALTER TABLE equipment ADD COLUMN price DECIMAL(10,2) NOT NULL DEFAULT 0 AFTER description;
