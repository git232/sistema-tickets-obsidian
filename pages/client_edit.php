<?php
require_once '../includes/init.php';
Auth::requireAdmin();

$pagina_activa = 'clients';
$titulo = 'Editar Cliente';

$id = (int)($_GET['id'] ?? 0);
$cliente = Client::getById($id);

if (!$cliente) {
    Auth::setError('Cliente no encontrado.');
    header('Location: clients.php');
    exit;
}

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
            Client::update($id, $data);
            Auth::setSuccess('Cliente actualizado exitosamente.');
            header('Location: clients.php');
            exit;
        } catch (PDOException $e) {
            Auth::setError('Error al actualizar: ' . $e->getMessage());
        }
    } else {
        Auth::setError(implode('<br>', $errors));
    }

    $cliente = array_merge($cliente, $data);
}

require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<?= Auth::flashMessages() ?>

<h4 class="mb-4"><i class="bi bi-pencil"></i> Editar Cliente</h4>

<div class="card">
    <div class="card-body">
        <form method="POST" action="">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($cliente['nombre']) ?>" required maxlength="150">
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($cliente['email']) ?>" required maxlength="100">
                </div>
                <div class="col-md-6">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" value="<?= htmlspecialchars($cliente['telefono'] ?? '') ?>" maxlength="20">
                </div>
                <div class="col-md-6">
                    <label for="empresa" class="form-label">Empresa</label>
                    <input type="text" class="form-control" id="empresa" name="empresa" value="<?= htmlspecialchars($cliente['empresa'] ?? '') ?>" maxlength="150">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar Cambios</button>
                <a href="clients.php" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
