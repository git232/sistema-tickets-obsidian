<?php
require_once '../includes/init.php';
Auth::requireAuth();

$pagina_activa = 'tickets';
$titulo = 'Tickets';

$filters = [];
if (!empty($_GET['busqueda']))   $filters['busqueda'] = trim($_GET['busqueda']);
if (!empty($_GET['estado']))     $filters['estado'] = $_GET['estado'];
if (!empty($_GET['prioridad']))  $filters['prioridad'] = $_GET['prioridad'];

if (Auth::isTechnician()) {
    $filters['tecnico_id'] = Auth::userId();
}

$tickets = Ticket::getAll($filters);
$esAdmin = Auth::isAdmin();

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<?= Auth::flashMessages() ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-ticket"></i> Tickets</h4>
    <?php if (Auth::isAdmin()): ?>
    <a href="ticket_create.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo Ticket</a>
    <?php endif; ?>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small">Buscar por título</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="busqueda" value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>" placeholder="Buscar ticket...">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Estado</label>
                <select name="estado" class="form-select">
                    <option value="">Todos</option>
                    <option value="abierto" <?= ($_GET['estado'] ?? '') === 'abierto' ? 'selected' : '' ?>>Abierto</option>
                    <option value="en_proceso" <?= ($_GET['estado'] ?? '') === 'en_proceso' ? 'selected' : '' ?>>En Proceso</option>
                    <option value="cerrado" <?= ($_GET['estado'] ?? '') === 'cerrado' ? 'selected' : '' ?>>Cerrado</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Prioridad</label>
                <select name="prioridad" class="form-select">
                    <option value="">Todas</option>
                    <option value="baja" <?= ($_GET['prioridad'] ?? '') === 'baja' ? 'selected' : '' ?>>Baja</option>
                    <option value="media" <?= ($_GET['prioridad'] ?? '') === 'media' ? 'selected' : '' ?>>Media</option>
                    <option value="alta" <?= ($_GET['prioridad'] ?? '') === 'alta' ? 'selected' : '' ?>>Alta</option>
                    <option value="urgente" <?= ($_GET['prioridad'] ?? '') === 'urgente' ? 'selected' : '' ?>>Urgente</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Filtrar</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Título</th>
                        <th>Cliente</th>
                        <th>Técnico</th>
                        <th>Prioridad</th>
                        <th>Estado</th>
                        <th>Creado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tickets)): ?>
                    <tr><td colspan="8" class="text-center py-4 text-muted">No se encontraron tickets.</td></tr>
                    <?php else: ?>
                    <?php foreach ($tickets as $t): ?>
                    <tr class="<?= Auth::isTechnician() && (int)$t['tecnico_id'] === Auth::userId() && $t['estado'] !== 'cerrado' ? 'table-warning' : '' ?>">
                        <td class="fw-bold">#<?= $t['id'] ?></td>
                        <td><?= htmlspecialchars($t['titulo']) ?></td>
                        <td><?= htmlspecialchars($t['cliente']) ?></td>
                        <td><?= $t['tecnico'] ? htmlspecialchars($t['tecnico']) : '<span class="text-muted">—</span>' ?></td>
                        <td><?= badgePrioridad($t['prioridad']) ?></td>
                        <td><?= badgeEstado($t['estado']) ?></td>
                        <td class="text-muted small"><?= date('d/m/Y', strtotime($t['created_at'])) ?></td>
                        <td>
                            <a href="ticket_view.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Ver">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if ($esAdmin): ?>
                            <a href="ticket_edit.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (Auth::isTechnician()): ?>
<div class="mt-2 text-muted small">
    <span class="badge bg-warning text-dark">Amarillo</span> Tickets asignados a ti pendientes de atención.
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
