-- db/schema.sql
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

-- db/seed.sql
USE tasks_app;

-- Usuários de exemplo
INSERT INTO users (name, email, password_hash, created_at) VALUES
('Administrador', 'admin@example.com', '$2y$10$VZsI7B1vB0KkPaO3u8Y3Y.XG6GQ8TgBqk3QwqIYqO5I5U3I1vZ1cK', NOW()),
('Colaborador', 'user@example.com', '$2y$10$VZsI7B1vB0KkPaO3u8Y3Y.XG6GQ8TgBqk3QwqIYqO5I5U3I1vZ1cK', NOW());
-- O hash acima corresponde à senha: 'password123'

-- Tarefas de exemplo
INSERT INTO tasks (title, description, priority, due_date, status, assignee_user_id, created_by_user_id, created_at, updated_at) VALUES
('Configurar ambiente', 'Preparar XAMPP e projeto base.', 'medium', '2025-11-10', 'in_progress', 1, 1, NOW(), NOW()),
('Modelar banco', 'Criar tables de users e tasks.', 'high', '2025-11-08', 'done', 1, 1, NOW(), NOW()),
('Tela de login', 'Formulário e sessão.', 'medium', '2025-11-12', 'in_review', 2, 1, NOW(), NOW()),
('CRUD de tarefas', 'Criar/editar/excluir tarefas.', 'high', '2025-11-15', 'backlog', 2, 1, NOW(), NOW()),
('Kanban básico', 'Colunas e mudança de status.', 'medium', '2025-11-16', 'backlog', NULL, 1, NOW(), NOW()),
('Filtros mínimos', 'Status e responsável.', 'low', '2025-11-18', 'blocked', 2, 1, NOW(), NOW());