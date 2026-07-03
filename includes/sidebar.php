    <div class="sidebar d-none d-md-block">
        <div class="sidebar-header">
            <span class="fw-bold">Menú</span>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link sidebar-link <?= $pagina_activa === 'dashboard' ? 'active' : '' ?>" href="dashboard.php">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link sidebar-link <?= str_starts_with($pagina_activa, 'ticket') ? 'active' : '' ?>" href="tickets.php">
                    <i class="bi bi-ticket"></i> Tickets
                </a>
            </li>
            <?php if (Auth::isAdmin()): ?>
            <li class="nav-item">
                <a class="nav-link sidebar-link <?= str_starts_with($pagina_activa, 'client') ? 'active' : '' ?>" href="clients.php">
                    <i class="bi bi-people"></i> Clientes
                </a>
            </li>
            <?php endif; ?>
            <li class="nav-item mt-3">
                <a class="nav-link sidebar-link text-danger" href="logout.php">
                    <i class="bi bi-box-arrow-right"></i> Salir
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">
