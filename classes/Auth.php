<?php
require_once __DIR__ . '/Database.php';

class Auth
{
    public static function login(string $username, string $password): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT id, username, password, nombre, perfil FROM users WHERE username = :username AND activo = 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['usuario_id'] = (int)$user['id'];
            $_SESSION['usuario_username'] = $user['username'];
            $_SESSION['usuario_nombre'] = $user['nombre'];
            $_SESSION['usuario_perfil'] = $user['perfil'];
            session_regenerate_id(true);
            return true;
        }

        return false;
    }

    public static function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    public static function isAuthenticated(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['usuario_id']);
    }

    public static function isAdmin(): bool
    {
        return self::isAuthenticated() && $_SESSION['usuario_perfil'] === 'admin';
    }

    public static function isTechnician(): bool
    {
        return self::isAuthenticated() && $_SESSION['usuario_perfil'] === 'tecnico';
    }

    public static function requireAuth(): void
    {
        if (!self::isAuthenticated()) {
            header('Location: login.php');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireAuth();
        if (!self::isAdmin()) {
            self::setError('No tienes permisos para realizar esta acción.');
            header('Location: dashboard.php');
            exit;
        }
    }

    public static function userId(): ?int
    {
        return self::isAuthenticated() ? (int)$_SESSION['usuario_id'] : null;
    }

    public static function user(): ?array
    {
        if (!self::isAuthenticated()) return null;
        return [
            'id' => $_SESSION['usuario_id'],
            'username' => $_SESSION['usuario_username'],
            'nombre' => $_SESSION['usuario_nombre'],
            'perfil' => $_SESSION['usuario_perfil'],
        ];
    }

    public static function setSuccess(string $message): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['success'] = $message;
    }

    public static function setError(string $message): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['error'] = $message;
    }

    public static function flashMessages(): string
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $html = '';
        if (isset($_SESSION['success'])) {
            $html .= '<div class="alert alert-success alert-dismissible fade show" role="alert">'
                . htmlspecialchars($_SESSION['success'])
                . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            unset($_SESSION['success']);
        }
        if (isset($_SESSION['error'])) {
            $html .= '<div class="alert alert-danger alert-dismissible fade show" role="alert">'
                . htmlspecialchars($_SESSION['error'])
                . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            unset($_SESSION['error']);
        }
        return $html;
    }
}
