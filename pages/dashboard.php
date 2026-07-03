<?php
require_once '../includes/init.php';
Auth::requireAuth();

$pagina_activa = 'dashboard';
$titulo = 'Dashboard';

$esAdmin = Auth::isAdmin();
$userId = Auth::userId();

if ($esAdmin) {
    $stats = Ticket::getStats();
    $ultimosTickets = Ticket::getLatest(5);
} else {
    $stats = Ticket::getStatsByTechnician($userId);
    $ultimosTickets = Ticket::getLatestByTechnician($userId, 5);
}

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<?= Auth::flashMessages() ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-speedometer2"></i> Dashboard</h4>
    <span class="text-muted"><?= date('d/m/Y H:i') ?></span>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card card-stat border-start border-danger border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number text-danger"><?= $stats['abierto'] ?? 0 ?></div>
                        <div class="stat-label">Abiertos</div>
                    </div>
                    <i class="bi bi-exclamation-circle stat-icon text-danger"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-stat border-start border-warning border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number text-warning"><?= $stats['en_proceso'] ?? 0 ?></div>
                        <div class="stat-label">En Proceso</div>
                    </div>
                    <i class="bi bi-gear stat-icon text-warning"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-stat border-start border-success border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number text-success"><?= $stats['cerrado'] ?? 0 ?></div>
                        <div class="stat-label">Cerrados</div>
                    </div>
                    <i class="bi bi-check-circle stat-icon text-success"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card card-stat border-start border-info border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number text-info"><?= $stats['total'] ?? 0 ?></div>
                        <div class="stat-label"><?= $esAdmin ? 'Total Tickets' : 'Mis Tickets' ?></div>
                    </div>
                    <i class="bi bi-ticket stat-icon text-info"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history"></i> Últimos Tickets</h6>
        <a href="tickets.php" class="btn btn-sm btn-outline-primary">Ver Todos</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Título</th>
                        <th>Cliente</th>
                        <th>Prioridad</th>
                        <th>Estado</th>
                        <th>Creado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ultimosTickets)): ?>
                    <tr><td colspan="7" class="text-center py-3 text-muted">No hay tickets registrados.</td></tr>
                    <?php else: ?>
                    <?php foreach ($ultimosTickets as $t): ?>
                    <tr>
                        <td class="fw-bold">#<?= $t['id'] ?></td>
                        <td><?= htmlspecialchars($t['titulo']) ?></td>
                        <td><?= htmlspecialchars($t['cliente']) ?></td>
                        <td><?= badgePrioridad($t['prioridad']) ?></td>
                        <td><?= badgeEstado($t['estado']) ?></td>
                        <td class="text-muted small"><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></td>
                        <td><a href="ticket_view.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
