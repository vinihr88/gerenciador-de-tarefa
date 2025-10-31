<?php
require_once __DIR__ . '/Database.php';

class TaskRepository {
    private $pdo;
    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function create(array $data) {
        $stmt = $this->pdo->prepare('INSERT INTO tasks (title, description, priority, due_date, status, assignee_user_id, created_by_user_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())');
        $stmt->execute([
            $data['title'],
            $data['description'] ?? '',
            $data['priority'] ?? 'medium',
            $data['due_date'] ?? null,
            $data['status'] ?? 'backlog',
            $data['assignee_user_id'] ?? null,
            $data['created_by_user_id']
        ]);
        return $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data) {
        $stmt = $this->pdo->prepare('UPDATE tasks SET title = ?, description = ?, priority = ?, due_date = ?, status = ?, assignee_user_id = ?, updated_at = NOW() WHERE id = ?');
        $stmt->execute([
            $data['title'],
            $data['description'] ?? '',
            $data['priority'] ?? 'medium',
            $data['due_date'] ?? null,
            $data['status'] ?? 'backlog',
            $data['assignee_user_id'] ?? null,
            $id
        ]);
    }

    public function delete(int $id) {
        $stmt = $this->pdo->prepare('DELETE FROM tasks WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function getById(int $id) {
        $stmt = $this->pdo->prepare('SELECT t.*, u.name AS assignee_name FROM tasks t LEFT JOIN users u ON u.id = t.assignee_user_id WHERE t.id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function list(array $filters = []) {
        $sql = 'SELECT t.*, u.name AS assignee_name FROM tasks t LEFT JOIN users u ON u.id = t.assignee_user_id WHERE 1=1';
        $params = [];
        if (!empty($filters['status'])) { $sql .= ' AND t.status = ?'; $params[] = $filters['status']; }
        if (!empty($filters['priority'])) { $sql .= ' AND t.priority = ?'; $params[] = $filters['priority']; }
        if (!empty($filters['assignee_user_id'])) { $sql .= ' AND t.assignee_user_id = ?'; $params[] = $filters['assignee_user_id']; }
        if (!empty($filters['query'])) { $sql .= ' AND (t.title LIKE ? OR t.description LIKE ?)'; $params[] = '%' . $filters['query'] . '%'; $params[] = '%' . $filters['query'] . '%'; }
        $sql .= ' ORDER BY t.due_date IS NULL, t.due_date ASC, t.updated_at DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function listByStatus(string $status) {
        $stmt = $this->pdo->prepare('SELECT t.*, u.name AS assignee_name FROM tasks t LEFT JOIN users u ON u.id = t.assignee_user_id WHERE status = ? ORDER BY updated_at DESC');
        $stmt->execute([$status]);
        return $stmt->fetchAll();
    }
}