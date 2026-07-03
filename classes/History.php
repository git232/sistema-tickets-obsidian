<?php
require_once __DIR__ . '/Database.php';

class History
{
    public static function add(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO historial_tickets (ticket_id, usuario_id, estado_anterior, estado_nuevo, observacion)
                               VALUES (:ticket_id, :usuario_id, :estado_anterior, :estado_nuevo, :observacion)");
        $stmt->execute([
            ':ticket_id' => (int)$data['ticket_id'],
            ':usuario_id' => (int)$data['usuario_id'],
            ':estado_anterior' => $data['estado_anterior'],
            ':estado_nuevo' => $data['estado_nuevo'],
            ':observacion' => !empty($data['observacion']) ? trim($data['observacion']) : null,
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function getByTicket(int $ticketId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT h.*, u.nombre AS usuario_nombre, u.perfil AS usuario_perfil
            FROM historial_tickets h
            LEFT JOIN users u ON u.id = h.usuario_id
            WHERE h.ticket_id = :ticket_id
            ORDER BY h.created_at DESC
        ");
        $stmt->execute([':ticket_id' => $ticketId]);
        return $stmt->fetchAll();
    }
}
