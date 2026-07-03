<?php
require_once '../includes/init.php';
Auth::requireAdmin();

$pagina_activa = 'clients';
$titulo = 'Nuevo Cliente';

$data = ['nombre' => '', 'email' => '', 'telefono' => '', 'empresa' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nombre' => trim($_POST['nombre'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'telefono' => trim($_POST['telefono'] ?? ''),
        'empresa' => trim($_POST['empresa'] ?? ''),
    ];

    $errors = Client::validateData($data);

    if (empty($errors)) {
        try {
            Client::create($data);
            Auth::setSuccess('Cliente "' . htmlspecialchars($data['nombre']) . '" creado exitosamente.');
            header('Location: clients.php');
            exit;
        } catch (PDOException $e) {
            Auth::setError('Error al crear cliente: ' . $e->getMessage());
        }
    } else {
        Auth::setError(implode('<br>', $errors));
    }
}

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<?= Auth::flashMessages() ?>

<h4 class="mb-4"><i class="bi bi-person-plus"></i> Nuevo Cliente</h4>

<div class="card">
    <div class="card-body">
        <form method="POST" action="">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($data['nombre']) ?>" required maxlength="150">
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required maxlength="100">
                </div>
                <div class="col-md-6">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" value="<?= htmlspecialchars($data['telefono']) ?>" maxlength="20">
                </div>
                <div class="col-md-6">
                    <label for="empresa" class="form-label">Empresa</label>
                    <input type="text" class="form-control" id="empresa" name="empresa" value="<?= htmlspecialchars($data['empresa']) ?>" maxlength="150">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar Cliente</button>
                <a href="clients.php" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
