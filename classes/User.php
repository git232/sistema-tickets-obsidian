<?php
require_once __DIR__ . '/Database.php';

class User
{
    public static function getAllTechnicians(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT id, nombre FROM users WHERE perfil = 'tecnico' AND activo = 1 ORDER BY nombre");
        return $stmt->fetchAll();
    }

    public static function getById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT id, username, nombre, email, perfil FROM users WHERE id = :id AND activo = 1");
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }
}
