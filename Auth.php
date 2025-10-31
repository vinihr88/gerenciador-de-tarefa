<?php
require_once __DIR__ . '/Database.php';

class Auth {
    public static function initSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function register(string $name, string $email, string $password): array {
        self::initSession();
        $pdo = Database::getConnection();

        $email = trim(strtolower($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'E-mail inválido'];
        }
        if (strlen($password) < 8) {
            return ['success' => false, 'message' => 'Senha deve ter ao menos 8 caracteres'];
        }

        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'E-mail já cadastrado'];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, created_at) VALUES (?, ?, ?, NOW())');
        $stmt->execute([$name, $email, $hash]);
        return ['success' => true, 'message' => 'Cadastro realizado'];
    }

    public static function login(string $email, string $password): array {
        self::initSession();
        $pdo = Database::getConnection();
        $email = trim(strtolower($email));
        $stmt = $pdo->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Credenciais inválidas'];
        }
        $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']];
        return ['success' => true, 'message' => 'Login efetuado'];
    }

    public static function logout() {
        self::initSession();
        $_SESSION = [];
        session_destroy();
    }

    public static function user() {
        self::initSession();
        return $_SESSION['user'] ?? null;
    }

    public static function requireAuth() {
        self::initSession();
        if (!isset($_SESSION['user'])) {
            header('Location: /login.php');
            exit;
        }
    }
}