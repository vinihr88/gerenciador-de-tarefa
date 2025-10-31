-- Crie o banco e tabelas para o app
CREATE DATABASE IF NOT EXISTS tasks_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tasks_app;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT NULL,
  priority ENUM('low','medium','high') NOT NULL DEFAULT 'medium',
  due_date DATE NULL,
  status ENUM('backlog','in_progress','in_review','in_test','blocked','done') NOT NULL DEFAULT 'backlog',
  assignee_user_id INT NULL,
  created_by_user_id INT NOT NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  CONSTRAINT fk_assignee FOREIGN KEY (assignee_user_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_creator FOREIGN KEY (created_by_user_id) REFERENCES users(id) ON DELETE CASCADE
);