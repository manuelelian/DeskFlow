<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - DeskFlow</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background-color: #f8fafc;
            color: #1e293b;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
    </style>
</head>
<body>

    <!-- Navbar Superior Unificada -->
    <?php include __DIR__ . '/../inc/topbar.php'; ?>

    <div class="container pb-5">

        <!-- Botón Volver -->
        <div class="mb-3">
            <a href="<?= htmlspecialchars($url_volver) ?>" class="text-decoration-none text-secondary small fw-medium">
                <i class="fa-solid fa-arrow-left me-1"></i> Volver a mi panel
            </a>
        </div>

        <div class="mb-4">
            <h2 class="fw-bold text-dark mb-0">Mi Perfil</h2>
            <p class="text-muted small mb-0">Administrá tus datos personales, tu contraseña y la configuración de tu cuenta</p>
        </div>

        <div class="row g-4">
            <!-- COLUMNA IZQUIERDA: DATOS PERSONALES Y EMAIL -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-dark mb-3">
                            <i class="fa-solid fa-user-pen text-primary me-2"></i>Datos Personales
                        </h5>

                        <?php if (!empty($error_datos)): ?>
                            <div class="alert alert-danger py-2 small rounded-3">
                                <i class="fa-solid fa-circle-exclamation me-1"></i><?= htmlspecialchars($error_datos) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($exito_datos)): ?>
                            <div class="alert alert-success py-2 small rounded-3">
                                <i class="fa-solid fa-circle-check me-1"></i><?= htmlspecialchars($exito_datos) ?>
                            </div>
                        <?php endif; ?>

                        <form action="/DeskFlow/account/perfil" method="POST">
                            <input type="hidden" name="accion" value="actualizar_datos">

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">NOMBRE</label>
                                <input type="text" name="nombre" class="form-control bg-light" value="<?= htmlspecialchars($usuario->nombre ?? '') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">APELLIDO</label>
                                <input type="text" name="apellido" class="form-control bg-light" value="<?= htmlspecialchars($usuario->apellido ?? '') ?>" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-secondary">CORREO ELECTRÓNICO</label>
                                <input type="email" name="email" class="form-control bg-light" value="<?= htmlspecialchars($usuario->email ?? '') ?>" required>
                                <div class="form-text small">Usarás este correo para iniciar sesión y recuperar tu contraseña.</div>
                            </div>

                            <button type="submit" class="btn btn-primary fw-semibold px-4">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Guardar Cambios
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- COLUMNA DERECHA: CAMBIAR CONTRASEÑA -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-dark mb-3">
                            <i class="fa-solid fa-lock text-primary me-2"></i>Seguridad y Contraseña
                        </h5>

                        <?php if (!empty($error_password)): ?>
                            <div class="alert alert-danger py-2 small rounded-3">
                                <i class="fa-solid fa-circle-exclamation me-1"></i><?= htmlspecialchars($error_password) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($exito_password)): ?>
                            <div class="alert alert-success py-2 small rounded-3">
                                <i class="fa-solid fa-circle-check me-1"></i><?= htmlspecialchars($exito_password) ?>
                            </div>
                        <?php endif; ?>

                        <form action="/DeskFlow/account/perfil" method="POST">
                            <input type="hidden" name="accion" value="cambiar_password">

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">CONTRASEÑA ACTUAL</label>
                                <div class="input-group">
                                    <input type="password" name="password_actual" id="pass_actual" class="form-control bg-light" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('pass_actual', this)">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-secondary">NUEVA CONTRASEÑA</label>
                                <div class="input-group">
                                    <input type="password" name="password_nueva" id="pass_nueva" class="form-control bg-light" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('pass_nueva', this)">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text" style="font-size: 0.75rem;">Mínimo 8 caracteres, 1 mayúscula, 1 número y 1 símbolo.</div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-secondary">CONFIRMAR NUEVA CONTRASEÑA</label>
                                <div class="input-group">
                                    <input type="password" name="password_confirm" id="pass_confirm" class="form-control bg-light" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('pass_confirm', this)">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-dark fw-semibold px-4">
                                <i class="fa-solid fa-key me-2"></i>Actualizar Contraseña
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ZONA DE PELIGRO: ELIMINAR CUENTA -->
            <div class="col-12">
                <div class="card border border-danger border-opacity-25 shadow-sm rounded-4">
                    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <h5 class="fw-bold text-danger mb-1">
                                <i class="fa-solid fa-triangle-exclamation me-2"></i>Zona de Peligro
                            </h5>
                            <p class="text-muted small mb-0">
                                Si eliminás tu cuenta, se cerrará tu sesión inmediatamente y no podrás volver a ingresar hasta que un Administrador la reactive.
                            </p>
                            <?php if (!empty($error_eliminar)): ?>
                                <div class="alert alert-danger py-2 small rounded-3 mt-2 mb-0">
                                    <i class="fa-solid fa-circle-exclamation me-1"></i><?= htmlspecialchars($error_eliminar) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn btn-outline-danger fw-semibold px-4" data-bs-toggle="modal" data-bs-target="#modalEliminarCuenta">
                            <i class="fa-solid fa-user-xmark me-2"></i>Eliminar mi cuenta
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- MODAL DE DOBLE CONFIRMACIÓN PARA ELIMINAR CUENTA -->
    <div class="modal fade" id="modalEliminarCuenta" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="/DeskFlow/account/perfil" method="POST" onsubmit="return confirm('ÚLTIMA ADVERTENCIA: ¿Estás completamente seguro de que querés dar de baja tu cuenta?');">
                    <input type="hidden" name="accion" value="eliminar_cuenta">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold text-danger">
                            <i class="fa-solid fa-triangle-exclamation me-2"></i>¿Dar de baja tu cuenta?
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        <div class="alert alert-warning small rounded-3 mb-3">
                            <strong>Atención:</strong> Perderás el acceso al portal inmediatamente. Para reactivar tu cuenta en el futuro, deberás solicitarlo a un Administrador.
                        </div>
                        <label class="form-label small fw-bold text-secondary">INGRESÁ TU CONTRASEÑA PARA CONFIRMAR</label>
                        <div class="input-group">
                            <input type="password" name="password_eliminar" id="pass_eliminar" class="form-control bg-light" placeholder="Tu contraseña actual" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('pass_eliminar', this)">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light fw-medium" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger fw-semibold px-4">
                            <i class="fa-solid fa-trash-can me-1"></i>Sí, eliminar mi cuenta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>