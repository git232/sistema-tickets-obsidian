<?php
require_once '../includes/init.php';
Auth::requireAdmin();

$pagina_activa = 'clients';
$titulo = 'Clientes';

$clientes = Client::getAllWithTicketCount();

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<?= Auth::flashMessages() ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-people"></i> Clientes</h4>
    <a href="client_create.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo Cliente</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Empresa</th>
                        <th>Tickets</th>
                        <th>Registro</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($clientes)): ?>
                    <tr><td colspan="8" class="text-center py-4 text-muted">No hay clientes registrados.</td></tr>
                    <?php else: ?>
                    <?php foreach ($clientes as $c): ?>
                    <tr>
                        <td class="fw-bold"><?= $c['id'] ?></td>
                        <td><?= htmlspecialchars($c['nombre']) ?></td>
                        <td><?= htmlspecialchars($c['email']) ?></td>
                        <td><?= htmlspecialchars($c['telefono'] ?: '—') ?></td>
                        <td><?= htmlspecialchars($c['empresa'] ?: '—') ?></td>
                        <td><span class="badge bg-info"><?= $c['total_tickets'] ?></span></td>
                        <td class="text-muted small"><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
                        <td>
                            <a href="client_edit.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
