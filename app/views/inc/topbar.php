<?php

// Detectamos el rol y nombre del usuario desde la sesión activa
$rol_actual    = $_SESSION['USER']['id_rol'] ?? 0;
$nombre_actual = $_SESSION['USER']['name'] ?? 'Usuario';

// Configuramos enlaces, etiquetas e íconos según el rol (RN01)
if ($rol_actual == 1) {
    $url_inicio      = '/DeskFlow/cliente';
    $subtitulo_barra = 'Portal Cliente';
    $saludo_usuario  = '<i class="fa-regular fa-user me-1"></i> Hola, ' . htmlspecialchars($nombre_actual);
} elseif ($rol_actual == 2) {
    $url_inicio      = '/DeskFlow/agente';
    $subtitulo_barra = 'Portal Agente';
    $saludo_usuario  = '<i class="fa-regular fa-user me-1"></i> Agente: ' . htmlspecialchars($nombre_actual);
} elseif ($rol_actual == 3) {
    $url_inicio      = '/DeskFlow/admin';
    $subtitulo_barra = 'Portal Administrador';
    $saludo_usuario  = '<i class="fa-regular fa-user me-1"></i> Admin: ' . htmlspecialchars($nombre_actual);
} else {
    $url_inicio      = '/DeskFlow/home';
    $subtitulo_barra = 'Soporte';
    $saludo_usuario  = '<i class="fa-regular fa-user me-1"></i> ' . htmlspecialchars($nombre_actual);
}
?>
<!-- Navbar Superior Unificada (inc/topbar.php) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $url_inicio ?>">
            <i class="fa-solid fa-headset me-2"></i>DeskFlow <span class="fw-light fs-6">| <?= $subtitulo_barra ?></span>
        </a>
        <div class="d-flex align-items-center">
            <span class="navbar-text text-white me-3">
                <?= $saludo_usuario ?>
            </span>
            <a href="/DeskFlow/account/perfil" class="btn btn-light btn-sm text-primary fw-semibold me-2 shadow-sm">
                <i class="fa-solid fa-user-gear me-1"></i>Mi Perfil
            </a>
            <a href="/DeskFlow/account/salir" class="btn btn-outline-light btn-sm">
                <i class="fa-solid fa-right-from-bracket me-1"></i>Salir
            </a>
        </div>
    </div>
</nav>