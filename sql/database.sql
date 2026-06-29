-- Создание базы данных
CREATE DATABASE IF NOT EXISTS cinemate;
USE cinemate;

-- Таблица пользователей
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    avatar VARCHAR(255) DEFAULT 'default.png',
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица жанров
CREATE TABLE genres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) UNIQUE NOT NULL,
    description TEXT
);

-- Таблица фильмов
CREATE TABLE movies (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    year INT,
    rating DECIMAL(3,1) DEFAULT 0,
    description TEXT,
    poster VARCHAR(255),
    director VARCHAR(100),
    actors TEXT,
    duration INT,
    genre_id INT,
    imdb_id VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (genre_id) REFERENCES genres(id) ON DELETE SET NULL
);

-- Таблица рецензий
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    movie_id INT NOT NULL,
    rating DECIMAL(3,1) CHECK (rating >= 0 AND rating <= 10),
    review_text TEXT,
    likes INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
);

-- Таблица списков просмотра
CREATE TABLE watchlist (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    movie_id INT NOT NULL,
    status ENUM('plan_to_watch', 'watching', 'watched') DEFAULT 'plan_to_watch',
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
);

-- Вставка данных
INSERT INTO genres (name, description) VALUES
('Боевик', 'Фильмы с активными сценами'),
('Драма', 'Эмоциональные и глубокие истории'),
('Фантастика', 'Научная фантастика и космос'),
('Комедия', 'Юмористические фильмы'),
('Криминал', 'Преступные истории'),
('Фэнтези', 'Волшебные миры'),
('Триллер', 'Напряжённые сюжеты'),
('Вестерн', 'Ковбойские истории');

-- Администратор (пароль: admin123)
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@cinemate.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Администратор', 'admin');

-- Представления
CREATE VIEW v_movies_with_genres AS
SELECT m.*, g.name AS genre_name 
FROM movies m 
LEFT JOIN genres g ON m.genre_id = g.id;

CREATE VIEW v_reviews_with_users AS
SELECT r.*, u.username, u.full_name, m.title AS movie_title 
FROM reviews r
JOIN users u ON r.user_id = u.id
JOIN movies m ON r.movie_id = m.id;

CREATE VIEW v_movie_stats AS
SELECT 
    m.id, m.title, m.rating,
    COUNT(r.id) AS reviews_count,
    ROUND(AVG(r.rating), 1) AS avg_rating
FROM movies m
LEFT JOIN reviews r ON m.id = r.movie_id
GROUP BY m.id;

CREATE VIEW v_user_activity AS
SELECT 
    u.id, u.username, u.full_name,
    COUNT(r.id) AS reviews_count,
    ROUND(AVG(r.rating), 1) AS avg_rating
FROM users u
LEFT JOIN reviews r ON u.id = r.user_id
GROUP BY u.id;

CREATE VIEW v_recent_reviews AS
SELECT 
    r.id, r.rating, r.review_text, r.created_at,
    u.username, u.full_name,
    m.title AS movie_title, m.poster
FROM reviews r
JOIN users u ON r.user_id = u.id
JOIN movies m ON r.movie_id = m.id
ORDER BY r.created_at DESC
LIMIT 10;