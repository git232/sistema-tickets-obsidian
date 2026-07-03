<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/History.php';

class Ticket
{
    public static function getAll(array $filters = []): array
    {
        $pdo = Database::getConnection();
        $sql = "SELECT t.id, t.titulo, t.estado, t.prioridad, t.created_at, t.updated_at,
                       c.nombre AS cliente, u.nombre AS creador, tec.nombre AS tecnico,
                       t.cliente_id, t.tecnico_id, t.usuario_creo_id
                FROM tickets t
                LEFT JOIN clientes c ON c.id = t.cliente_id
                LEFT JOIN users u ON u.id = t.usuario_creo_id
                LEFT JOIN users tec ON tec.id = t.tecnico_id
                WHERE 1=1";

        $params = [];

        if (!empty($filters['busqueda'])) {
            $sql .= " AND t.titulo LIKE :busqueda";
            $params[':busqueda'] = "%{$filters['busqueda']}%";
        }
        if (!empty($filters['estado'])) {
            $sql .= " AND t.estado = :estado";
            $params[':estado'] = $filters['estado'];
        }
        if (!empty($filters['prioridad'])) {
            $sql .= " AND t.prioridad = :prioridad";
            $params[':prioridad'] = $filters['prioridad'];
        }
        if (!empty($filters['tecnico_id'])) {
            $sql .= " AND t.tecnico_id = :tecnico_id";
            $params[':tecnico_id'] = $filters['tecnico_id'];
        }

        $sql .= " ORDER BY t.created_at DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT t.*, c.nombre AS cliente, c.email AS cliente_email,
                   c.telefono AS cliente_telefono, u.nombre AS creador,
                   tec.nombre AS tecnico_nombre
            FROM tickets t
            LEFT JOIN clientes c ON c.id = t.cliente_id
            LEFT JOIN users u ON u.id = t.usuario_creo_id
            LEFT JOIN users tec ON tec.id = t.tecnico_id
            WHERE t.id = :id
        ");
        $stmt->execute([':id' => $id]);
        $ticket = $stmt->fetch();
        return $ticket ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO tickets (titulo, descripcion, estado, prioridad, cliente_id, tecnico_id, usuario_creo_id)
                               VALUES (:titulo, :descripcion, 'abierto', :prioridad, :cliente_id, :tecnico_id, :usuario_creo_id)");
        $stmt->execute([
            ':titulo' => trim($data['titulo']),
            ':descripcion' => trim($data['descripcion']),
            ':prioridad' => $data['prioridad'] ?? 'media',
            ':cliente_id' => (int)$data['cliente_id'],
            ':tecnico_id' => !empty($data['tecnico_id']) ? (int)$data['tecnico_id'] : null,
            ':usuario_creo_id' => (int)$data['usuario_creo_id'],
        ]);

        $ticketId = (int)$pdo->lastInsertId();

        History::add([
            'ticket_id' => $ticketId,
            'usuario_id' => (int)$data['usuario_creo_id'],
            'estado_anterior' => null,
            'estado_nuevo' => 'abierto',
            'observacion' => 'Ticket creado' . (!empty($data['tecnico_id']) ? ' y asignado a técnico' : ''),
        ]);

        return $ticketId;
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::getConnection();
        $current = self::getById($id);
        if (!$current) return false;

        $stmt = $pdo->prepare("UPDATE tickets SET titulo = :titulo, descripcion = :descripcion,
                                prioridad = :prioridad, cliente_id = :cliente_id,
                                tecnico_id = :tecnico_id, estado = :estado
                                WHERE id = :id");
        $stmt->execute([
            ':titulo' => trim($data['titulo']),
            ':descripcion' => trim($data['descripcion']),
            ':prioridad' => $data['prioridad'],
            ':cliente_id' => (int)$data['cliente_id'],
            ':tecnico_id' => !empty($data['tecnico_id']) ? (int)$data['tecnico_id'] : null,
            ':estado' => $data['estado'],
            ':id' => $id,
        ]);

        $observacion = trim($data['observacion'] ?? '');

        if ($data['estado'] !== $current['estado']) {
            History::add([
                'ticket_id' => $id,
                'usuario_id' => (int)$data['usuario_id'],
                'estado_anterior' => $current['estado'],
                'estado_nuevo' => $data['estado'],
                'observacion' => $observacion ?: 'Cambio de estado desde edición',
            ]);
        } elseif ((int)$data['tecnico_id'] !== (int)$current['tecnico_id']) {
            History::add([
                'ticket_id' => $id,
                'usuario_id' => (int)$data['usuario_id'],
                'estado_anterior' => $current['estado'],
                'estado_nuevo' => $data['estado'],
                'observacion' => $observacion ?: 'Reasignación de técnico',
            ]);
        } elseif ($observacion) {
            History::add([
                'ticket_id' => $id,
                'usuario_id' => (int)$data['usuario_id'],
                'estado_anterior' => $current['estado'],
                'estado_nuevo' => $data['estado'],
                'observacion' => $observacion,
            ]);
        }

        return true;
    }

    public static function changeStatus(int $id, string $newStatus, int $userId, ?string $observation = null): bool
    {
        $current = self::getById($id);
        if (!$current) return false;
        if (!in_array($newStatus, ESTADOS_TICKET)) return false;

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE tickets SET estado = :estado WHERE id = :id");
        $stmt->execute([':estado' => $newStatus, ':id' => $id]);

        History::add([
            'ticket_id' => $id,
            'usuario_id' => $userId,
            'estado_anterior' => $current['estado'],
            'estado_nuevo' => $newStatus,
            'observacion' => $observation ?: null,
        ]);

        return true;
    }

    public static function getStats(): array
    {
        $pdo = Database::getConnection();
        $stats = [];
        foreach (ESTADOS_TICKET as $estado) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE estado = :estado");
            $stmt->execute([':estado' => $estado]);
            $stats[$estado] = (int)$stmt->fetchColumn();
        }
        $stmt = $pdo->query("SELECT COUNT(*) FROM tickets");
        $stats['total'] = (int)$stmt->fetchColumn();
        return $stats;
    }

    public static function getStatsByTechnician(int $userId): array
    {
        $pdo = Database::getConnection();
        $stats = [];
        foreach (ESTADOS_TICKET as $estado) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE estado = :estado AND tecnico_id = :user_id");
            $stmt->execute([':estado' => $estado, ':user_id' => $userId]);
            $stats[$estado] = (int)$stmt->fetchColumn();
        }
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE tecnico_id = :user_id");
        $stmt->execute([':user_id' => $userId]);
        $stats['total'] = (int)$stmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE tecnico_id = :user_id AND estado != 'cerrado'");
        $stmt->execute([':user_id' => $userId]);
        $stats['pendientes'] = (int)$stmt->fetchColumn();

        return $stats;
    }

    public static function getLatest(int $limit = 5): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT t.id, t.titulo, t.estado, t.prioridad, t.created_at,
                   c.nombre AS cliente, u.nombre AS creador
            FROM tickets t
            LEFT JOIN clientes c ON c.id = t.cliente_id
            LEFT JOIN users u ON u.id = t.usuario_creo_id
            ORDER BY t.created_at DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getLatestByTechnician(int $userId, int $limit = 5): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT t.id, t.titulo, t.estado, t.prioridad, t.created_at,
                   c.nombre AS cliente, u.nombre AS creador
            FROM tickets t
            LEFT JOIN clientes c ON c.id = t.cliente_id
            LEFT JOIN users u ON u.id = t.usuario_creo_id
            WHERE t.tecnico_id = :user_id
            ORDER BY t.created_at DESC
            LIMIT :limit
        ");
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function validateStatusChange(string $currentStatus, string $newStatus, string $perfil): ?string
    {
        if ($currentStatus === $newStatus) {
            return 'El estado nuevo debe ser diferente al actual.';
        }
        if (!in_array($newStatus, ESTADOS_TICKET)) {
            return 'Estado no válido.';
        }
        return null;
    }

    public static function validateCreateData(array $data): array
    {
        $errors = [];
        if (empty(trim($data['titulo'] ?? ''))) $errors[] = 'El título es obligatorio.';
        elseif (strlen(trim($data['titulo'])) > 200) $errors[] = 'El título no puede exceder 200 caracteres.';

        if (empty(trim($data['descripcion'] ?? ''))) $errors[] = 'La descripción es obligatoria.';

        if (empty($data['cliente_id'])) $errors[] = 'Debe seleccionar un cliente.';

        if (!empty($data['prioridad']) && !in_array($data['prioridad'], PRIORIDADES_TICKET)) {
            $errors[] = 'Prioridad no válida.';
        }

        return $errors;
    }
}
