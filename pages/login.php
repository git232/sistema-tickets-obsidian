<?php
require_once '../includes/init.php';

if (Auth::isAuthenticated()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Todos los campos son obligatorios.';
    } elseif (!Auth::login($username, $password)) {
        $error = 'Usuario o contraseña incorrectos.';
    } else {
        Auth::setSuccess('Bienvenido ' . $_SESSION['usuario_nombre']);
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sistema de Tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">
    <div class="card login-card shadow">
        <div class="card-body">
            <div class="text-center mb-4">
                <div class="login-logo mb-2">
                    <i class="bi bi-ticket-perforated"></i>
                </div>
                <h4 class="fw-bold">Sistema de Tickets</h4>
                <p class="text-muted">Ingresa tus credenciales</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="username" class="form-label">Usuario</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="username" name="username" required autofocus>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                </button>
            </form>

            <hr class="my-4">
            <div class="text-center text-muted small">
                <p class="mb-1"><strong>Usuarios de prueba:</strong></p>
                <p class="mb-0">admin / admin123 (Administrador)</p>
                <p class="mb-0">tecnico1 / tecnico123 (Técnico)</p>
            </div>
        </div>
    </div>
</body>
</html>
