<?php
require_once '../includes/init.php';
Auth::requireAdmin();

$pagina_activa = 'tickets';
$titulo = 'Nuevo Ticket';

$clientes = Client::getAll();
$tecnicos = User::getAllTechnicians();

$data = [
    'titulo' => '',
    'descripcion' => '',
    'prioridad' => 'media',
    'cliente_id' => '',
    'tecnico_id' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'titulo' => trim($_POST['titulo'] ?? ''),
        'descripcion' => trim($_POST['descripcion'] ?? ''),
        'prioridad' => $_POST['prioridad'] ?? 'media',
        'cliente_id' => $_POST['cliente_id'] ?? '',
        'tecnico_id' => $_POST['tecnico_id'] ?? '',
    ];

    $errors = Ticket::validateCreateData($data);

    if (empty($errors)) {
        try {
            $data['usuario_creo_id'] = Auth::userId();
            $ticketId = Ticket::create($data);

            Auth::setSuccess('Ticket #' . $ticketId . ' creado exitosamente.');
            header('Location: ticket_view.php?id=' . $ticketId);
            exit;
        } catch (PDOException $e) {
            Auth::setError('Error al crear el ticket: ' . $e->getMessage());
        }
    } else {
        Auth::setError(implode('<br>', $errors));
    }
}

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<?= Auth::flashMessages() ?>

<h4 class="mb-4"><i class="bi bi-plus-circle"></i> Nuevo Ticket</h4>

<div class="card">
    <div class="card-body">
        <form method="POST" action="">
            <div class="row g-3">
                <div class="col-12">
                    <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="titulo" name="titulo" value="<?= htmlspecialchars($data['titulo']) ?>" required maxlength="200">
                </div>
                <div class="col-12">
                    <label for="descripcion" class="form-label">Descripción <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required><?= htmlspecialchars($data['descripcion']) ?></textarea>
                </div>
                <div class="col-md-4">
                    <label for="cliente_id" class="form-label">Cliente <span class="text-danger">*</span></label>
                    <select class="form-select" id="cliente_id" name="cliente_id" required>
                        <option value="">Seleccionar cliente...</option>
                        <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $data['cliente_id'] == $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nombre']) ?><?= $c['empresa'] ? ' (' . htmlspecialchars($c['empresa']) . ')' : '' ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="prioridad" class="form-label">Prioridad</label>
                    <select class="form-select" id="prioridad" name="prioridad">
                        <?php foreach (PRIORIDADES_TICKET as $p): ?>
                        <option value="<?= $p ?>" <?= $data['prioridad'] === $p ? 'selected' : '' ?>><?= ucfirst($p) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="tecnico_id" class="form-label">Asignar a Técnico</label>
                    <select class="form-select" id="tecnico_id" name="tecnico_id">
                        <option value="">Sin asignar...</option>
                        <?php foreach ($tecnicos as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= $data['tecnico_id'] == $t['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['nombre']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Crear Ticket</button>
                <a href="tickets.php" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
