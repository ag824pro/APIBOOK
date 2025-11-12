CREATE DATABASE IF NOT EXISTS api_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE api_db;

CREATE TABLE IF NOT EXISTS api_keys (
    id INT AUTO_INCREMENT PRIMARY KEY,
    api_key VARCHAR(64) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_api_key (api_key),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    year INT NOT NULL,
    genre VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_author (author),
    INDEX idx_year (year),
    INDEX idx_genre (genre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO api_keys (api_key, user_id, is_active) VALUES
('test_api_key_1234567890123456789012345678901234567890123456789012345678901234', 1, 1),
('demo_api_key_1234567890123456789012345678901234567890123456789012345678901234', 2, 1);

INSERT INTO books (title, author, year, genre) VALUES
('Война и мир', 'Лев Толстой', 1869, 'Роман'),
('Преступление и наказание', 'Федор Достоевский', 1866, 'Роман'),
('Мастер и Маргарита', 'Михаил Булгаков', 1967, 'Фантастика'),
('1984', 'Джордж Оруэлл', 1949, 'Антиутопия'),
('Гарри Поттер и философский камень', 'Джоан Роулинг', 1997, 'Фэнтези');

