<?php
require_once '../includes/init.php';
Auth::requireAuth();

$pagina_activa = 'tickets';
$titulo = 'Ver Ticket';

$id = (int)($_GET['id'] ?? 0);
$ticket = Ticket::getById($id);

if (!$ticket) {
    Auth::setError('Ticket no encontrado.');
    header('Location: tickets.php');
    exit;
}

$historial = History::getByTicket($id);
$esAdmin = Auth::isAdmin();
$esTecnicoAsignado = Auth::isTechnician() && (int)$ticket['tecnico_id'] === Auth::userId();
$puedeModificar = $esAdmin || ($esTecnicoAsignado && $ticket['estado'] !== 'cerrado');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambio_estado'])) {
    $nuevoEstado = $_POST['estado'] ?? '';
    $observacion = trim($_POST['observacion'] ?? '');

    if (!$puedeModificar) {
        Auth::setError('No tienes permisos para modificar este ticket.');
    } elseif ($ticket['estado'] === 'cerrado') {
        Auth::setError('No se puede modificar un ticket cerrado.');
    } else {
        $error = Ticket::validateStatusChange($ticket['estado'], $nuevoEstado, Auth::user()['perfil']);
        if ($error) {
            Auth::setError($error);
        } else {
            try {
                Ticket::changeStatus($id, $nuevoEstado, Auth::userId(), $observacion);
                Auth::setSuccess('Estado del ticket #' . $id . ' actualizado a "' . match($nuevoEstado) { 'abierto' => 'Abierto', 'en_proceso' => 'En Proceso', 'cerrado' => 'Cerrado' } . '".');
                header('Location: ticket_view.php?id=' . $id);
                exit;
            } catch (PDOException $e) {
                Auth::setError('Error al cambiar estado: ' . $e->getMessage());
            }
        }
    }
    $ticket = Ticket::getById($id);
    $historial = History::getByTicket($id);
}

$tecnicos = $esAdmin ? User::getAllTechnicians() : [];

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<?= Auth::flashMessages() ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-ticket"></i> Ticket #<?= $id ?></h4>
    <div>
        <?php if ($esAdmin): ?>
        <a href="ticket_edit.php?id=<?= $id ?>" class="btn btn-primary"><i class="bi bi-pencil"></i> Editar</a>
        <?php endif; ?>
        <a href="tickets.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($ticket['titulo']) ?></h5>
                <p class="card-text" style="white-space: pre-wrap;"><?= htmlspecialchars($ticket['descripcion']) ?></p>
            </div>
        </div>

        <?php if ($puedeModificar && $ticket['estado'] !== 'cerrado'): ?>
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="bi bi-arrow-left-right"></i> Cambiar Estado</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="" class="row g-2 align-items-end">
                    <input type="hidden" name="cambio_estado" value="1">
                    <div class="col-auto">
                        <label class="form-label small">Nuevo estado</label>
                        <select name="estado" class="form-select form-select-sm">
                            <?php foreach (ESTADOS_TICKET as $e): ?>
                            <?php if ($e !== $ticket['estado']): ?>
                            <option value="<?= $e ?>"><?= match($e) { 'abierto' => 'Abierto', 'en_proceso' => 'En Proceso', 'cerrado' => 'Cerrado' } ?></option>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-auto flex-grow-1">
                        <label class="form-label small">Observación</label>
                        <input type="text" name="observacion" class="form-control form-control-sm" placeholder="Opcional..." maxlength="255">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-check-lg"></i> Cambiar</button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($esAdmin && $ticket['estado'] !== 'cerrado'): ?>
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="bi bi-person-plus"></i> Asignar Técnico</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="ticket_edit.php?id=<?= $id ?>" class="row g-2 align-items-end">
                    <input type="hidden" name="titulo" value="<?= htmlspecialchars($ticket['titulo']) ?>">
                    <input type="hidden" name="descripcion" value="<?= htmlspecialchars($ticket['descripcion']) ?>">
                    <input type="hidden" name="cliente_id" value="<?= $ticket['cliente_id'] ?>">
                    <input type="hidden" name="prioridad" value="<?= $ticket['prioridad'] ?>">
                    <input type="hidden" name="estado" value="<?= $ticket['estado'] ?>">
                    <div class="col-auto">
                        <label class="form-label small">Técnico</label>
                        <select name="tecnico_id" class="form-select form-select-sm">
                            <option value="">Sin asignar...</option>
                            <?php foreach ($tecnicos as $t): ?>
                            <option value="<?= $t['id'] ?>" <?= (int)$ticket['tecnico_id'] === (int)$t['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($t['nombre']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-auto flex-grow-1">
                        <label class="form-label small">Observación</label>
                        <input type="text" name="observacion" class="form-control form-control-sm" placeholder="Opcional..." maxlength="255">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-check-lg"></i> Asignar</button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history"></i> Historial de Cambios</h6>
                <span class="badge bg-secondary"><?= count($historial) ?> registro<?= count($historial) !== 1 ? 's' : '' ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($historial)): ?>
                <p class="text-muted text-center py-3 mb-0">Sin historial registrado.</p>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($historial as $h): ?>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong><?= htmlspecialchars($h['usuario_nombre']) ?></strong>
                                <?php if ($h['estado_anterior']): ?>
                                cambió de <?= badgeEstado($h['estado_anterior']) ?> a <?= badgeEstado($h['estado_nuevo']) ?>
                                <?php else: ?>
                                creó el ticket (<?= badgeEstado($h['estado_nuevo']) ?>)
                                <?php endif; ?>
                                <?php if ($h['observacion']): ?>
                                <br><small class="text-muted"><i class="bi bi-chat-quote"></i> <?= htmlspecialchars($h['observacion']) ?></small>
                                <?php endif; ?>
                            </div>
                            <small class="text-muted text-nowrap ms-2"><?= date('d/m/Y H:i', strtotime($h['created_at'])) ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0 fw-bold"><i class="bi bi-info-circle"></i> Detalles</h6></div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td class="text-muted">Estado</td>
                        <td><?= badgeEstado($ticket['estado']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Prioridad</td>
                        <td><?= badgePrioridad($ticket['prioridad']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Cliente</td>
                        <td><strong><?= htmlspecialchars($ticket['cliente']) ?></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Email Cliente</td>
                        <td><?= htmlspecialchars($ticket['cliente_email']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Teléfono</td>
                        <td><?= htmlspecialchars($ticket['cliente_telefono'] ?: '—') ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Técnico</td>
                        <td><?= $ticket['tecnico_nombre'] ? htmlspecialchars($ticket['tecnico_nombre']) : '<span class="text-muted">Sin asignar</span>' ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Creado por</td>
                        <td><?= htmlspecialchars($ticket['creador']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Creado</td>
                        <td><?= date('d/m/Y H:i', strtotime($ticket['created_at'])) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Actualizado</td>
                        <td><?= date('d/m/Y H:i', strtotime($ticket['updated_at'])) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
