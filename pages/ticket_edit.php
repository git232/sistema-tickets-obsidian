<?php
require_once '../includes/init.php';
Auth::requireAdmin();

$pagina_activa = 'tickets';
$titulo = 'Editar Ticket';

$id = (int)($_GET['id'] ?? 0);
$ticket = Ticket::getById($id);

if (!$ticket) {
    Auth::setError('Ticket no encontrado.');
    header('Location: tickets.php');
    exit;
}

$clientes = Client::getAll();
$tecnicos = User::getAllTechnicians();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'titulo' => trim($_POST['titulo'] ?? ''),
        'descripcion' => trim($_POST['descripcion'] ?? ''),
        'prioridad' => $_POST['prioridad'] ?? 'media',
        'cliente_id' => $_POST['cliente_id'] ?? '',
        'tecnico_id' => $_POST['tecnico_id'] ?? '',
        'estado' => $_POST['estado'] ?? 'abierto',
        'observacion' => trim($_POST['observacion'] ?? ''),
        'usuario_id' => Auth::userId(),
    ];

    $errors = Ticket::validateCreateData($data);

    if (empty($errors)) {
        try {
            Ticket::update($id, $data);
            Auth::setSuccess('Ticket #' . $id . ' actualizado exitosamente.');
            header('Location: ticket_view.php?id=' . $id);
            exit;
        } catch (PDOException $e) {
            Auth::setError('Error al actualizar: ' . $e->getMessage());
        }
    } else {
        Auth::setError(implode('<br>', $errors));
    }

    $ticket = array_merge($ticket, $data);
}

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<?= Auth::flashMessages() ?>

<h4 class="mb-4"><i class="bi bi-pencil"></i> Editar Ticket #<?= $id ?></h4>

<div class="card">
    <div class="card-body">
        <form method="POST" action="">
            <div class="row g-3">
                <div class="col-12">
                    <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="titulo" name="titulo" value="<?= htmlspecialchars($ticket['titulo']) ?>" required maxlength="200">
                </div>
                <div class="col-12">
                    <label for="descripcion" class="form-label">Descripción <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required><?= htmlspecialchars($ticket['descripcion']) ?></textarea>
                </div>
                <div class="col-md-4">
                    <label for="cliente_id" class="form-label">Cliente <span class="text-danger">*</span></label>
                    <select class="form-select" id="cliente_id" name="cliente_id" required>
                        <option value="">Seleccionar...</option>
                        <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $ticket['cliente_id'] == $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nombre']) ?><?= $c['empresa'] ? ' (' . htmlspecialchars($c['empresa']) . ')' : '' ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="prioridad" class="form-label">Prioridad</label>
                    <select class="form-select" id="prioridad" name="prioridad">
                        <?php foreach (PRIORIDADES_TICKET as $p): ?>
                        <option value="<?= $p ?>" <?= $ticket['prioridad'] === $p ? 'selected' : '' ?>><?= ucfirst($p) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="tecnico_id" class="form-label">Asignar Técnico</label>
                    <select class="form-select" id="tecnico_id" name="tecnico_id">
                        <option value="">Sin asignar...</option>
                        <?php foreach ($tecnicos as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= $ticket['tecnico_id'] == $t['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['nombre']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="estado" class="form-label">Estado</label>
                    <select class="form-select" id="estado" name="estado">
                        <?php foreach (ESTADOS_TICKET as $e): ?>
                        <option value="<?= $e ?>" <?= $ticket['estado'] === $e ? 'selected' : '' ?>>
                            <?= match($e) { 'abierto' => 'Abierto', 'en_proceso' => 'En Proceso', 'cerrado' => 'Cerrado' } ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-8">
                    <label for="observacion" class="form-label">Observación</label>
                    <input type="text" class="form-control" id="observacion" name="observacion" placeholder="Motivo del cambio..." value="<?= htmlspecialchars($_POST['observacion'] ?? '') ?>">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar Cambios</button>
                <a href="ticket_view.php?id=<?= $id ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
