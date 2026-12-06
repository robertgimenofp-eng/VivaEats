<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-2">
    <div class="container-fluid px-lg-5">
        <a class="navbar-brand d-flex align-items-center" href="index.php?controller=home&amp;action=index" aria-label="Ir al inicio">
            <img src="public/img/logovivaeats.svg" alt="VivaEats" class="nav-logo">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Abrir navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link viva-nav-link fw-semibold px-3"
                        href="index.php?controller=producto&amp;action=index">Productos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link viva-nav-link fw-semibold px-3"
                        href="index.php?controller=carrito&amp;action=index">Carrito</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3 viva-nav-actions">
                <a href="index.php?controller=producto&amp;action=index"
                    class="btn btn-pide-ahora px-4 fw-bold text-white text-uppercase">
                    Pide ahora
                </a>

                <?php if (isset($_SESSION['usuario'])): ?>
                    <div class="dropdown">
                        <a class="nav-user-link" href="#" id="userDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menú de usuario">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 p-3">
                            <li class="mb-2">
                                <span class="text-secondary fw-bold small">
                                    Hola, <?= htmlspecialchars($_SESSION['usuario']['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </li>

                            <?php if (($_SESSION['usuario']['rol'] ?? '') === 'admin'): ?>
                                <li>
                                    <a class="dropdown-item px-0" href="index.php?controller=admin&amp;action=index">
                                        Panel admin
                                    </a>
                                </li>
                            <?php endif; ?>

                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger d-flex align-items-center px-0"
                                    href="index.php?controller=auth&amp;action=logout">
                                    Cerrar sesión
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a class="nav-user-link" href="index.php?controller=auth&amp;action=login"
                        aria-label="Iniciar sesión">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>