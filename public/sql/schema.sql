CREATE DATABASE IF NOT EXISTS mini_portal CHARACTER SET utf8mb4;
USE mini_portal;

CREATE TABLE categories (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE games (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  title       VARCHAR(100) NOT NULL,
  slug        VARCHAR(100) NOT NULL UNIQUE,
  description TEXT,
  thumbnail   VARCHAR(255),
  game_path   VARCHAR(255),   // folder name inside /games/
  views       INT DEFAULT 0,
  likes       INT DEFAULT 0,
  rating      DECIMAL(2,1) DEFAULT 0,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE users (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE,
  password VARCHAR(255),          // password_hash
  is_admin TINYINT(1) DEFAULT 0
);

CREATE TABLE game_likes (
  user_id INT,
  game_id INT,
  PRIMARY KEY (user_id, game_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE
);

CREATE TABLE game_ratings (
  user_id INT,
  game_id INT,
  rating  TINYINT CHECK (rating BETWEEN 1 AND 5),
  PRIMARY KEY (user_id, game_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE
);

INSERT INTO categories (name) VALUES
('Action'),('Puzzle'),('Arcade'),('Sports'),('Kids');

INSERT INTO games (category_id,title,slug,description,thumbnail,game_path)
VALUES
(3,'Snake','snake','Classic snake game','snake.jpg','snake'),
(3,'Breakout','breakout','Break all bricks','breakout.jpg','breakout');