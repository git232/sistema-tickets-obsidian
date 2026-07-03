<?php
require_once __DIR__ . '/Database.php';

class Client
{
    public static function getAll(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM clientes WHERE activo = 1 ORDER BY nombre");
        return $stmt->fetchAll();
    }

    public static function getById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = :id AND activo = 1");
        $stmt->execute([':id' => $id]);
        $client = $stmt->fetch();
        return $client ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO clientes (nombre, email, telefono, empresa)
                               VALUES (:nombre, :email, :telefono, :empresa)");
        $stmt->execute([
            ':nombre' => trim($data['nombre']),
            ':email' => trim($data['email']),
            ':telefono' => !empty($data['telefono']) ? trim($data['telefono']) : null,
            ':empresa' => !empty($data['empresa']) ? trim($data['empresa']) : null,
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE clientes SET nombre = :nombre, email = :email,
                                telefono = :telefono, empresa = :empresa WHERE id = :id");
        $stmt->execute([
            ':nombre' => trim($data['nombre']),
            ':email' => trim($data['email']),
            ':telefono' => !empty($data['telefono']) ? trim($data['telefono']) : null,
            ':empresa' => !empty($data['empresa']) ? trim($data['empresa']) : null,
            ':id' => $id,
        ]);
        return true;
    }

    public static function getAllWithTicketCount(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("
            SELECT c.*, (SELECT COUNT(*) FROM tickets WHERE cliente_id = c.id) AS total_tickets
            FROM clientes c
            WHERE c.activo = 1
            ORDER BY c.nombre
        ");
        return $stmt->fetchAll();
    }

    public static function validateData(array $data): array
    {
        $errors = [];
        if (empty(trim($data['nombre'] ?? ''))) $errors[] = 'El nombre es obligatorio.';
        if (empty(trim($data['email'] ?? ''))) {
            $errors[] = 'El email es obligatorio.';
        } elseif (!filter_var(trim($data['email']), FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'El email no tiene un formato válido.';
        }
        return $errors;
    }
}
