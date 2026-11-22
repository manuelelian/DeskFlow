<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - DeskFlow</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome para íconos -->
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

    <!-- Contenido Principal -->
    <div class="container pb-5">

        <!-- Migas de pan / Botón Volver -->
        <div class="mb-3">
            <a href="/DeskFlow/admin" class="text-decoration-none text-secondary small fw-medium">
                <i class="fa-solid fa-arrow-left me-1"></i> Volver al Panel de Control
            </a>
        </div>

        <!-- Encabezado y Botón Nuevo Agente -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h2 class="fw-bold text-dark mb-0">Gestión de Usuarios</h2>
                <p class="text-muted small mb-0">Administrá clientes, agentes de soporte y permisos del sistema</p>
            </div>
            <button type="button" class="btn btn-primary fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCrearAgente">
                <i class="fa-solid fa-user-plus me-2"></i>Nuevo Agente
            </button>
        </div>

        <!-- Alerta de Resultado (Error / Éxito desde el servidor) -->
        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['tipo']) ?> alert-dismissible fade show shadow-sm border-0 rounded-3 mb-3 d-flex align-items-center" role="alert">
                <i class="fa-solid <?= $flash['tipo'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?> me-2 fs-5"></i>
                <div class="small fw-medium"><?= htmlspecialchars($flash['mensaje']) ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Barra de Filtros y Ordenamiento -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <div class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                            <input type="text" id="filtroTexto" class="form-control bg-light border-start-0" placeholder="Buscar por nombre, email o #ID...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select id="filtroRol" class="form-select form-select-sm bg-light">
                            <option value="">Todos los roles</option>
                            <option value="1">Clientes</option>
                            <option value="2">Agentes</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="filtroEstado" class="form-select form-select-sm bg-light">
                            <option value="">Todos los estados</option>
                            <option value="Activo">Activos</option>
                            <option value="Inactivo">Inactivos</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-arrow-up-wide-short me-1"></i>Ordenar:</span>
                            <select id="ordenarPor" class="form-select form-select-sm bg-light">
                                <option value="id_asc">ID (Menor a Mayor)</option>
                                <option value="id_desc">ID (Mayor a Menor)</option>
                                <option value="nombre_asc">Nombre (A - Z)</option>
                                <option value="nombre_desc">Nombre (Z - A)</option>
                                <option value="fecha_desc">Registro más reciente</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de Usuarios -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tablaUsuarios">
                        <thead class="table-light">
                            <tr>
                                <th class="text-secondary small fw-bold"># ID</th>
                                <th class="text-secondary small fw-bold">Nombre Completo</th>
                                <th class="text-secondary small fw-bold">Email</th>
                                <th class="text-secondary small fw-bold">Rol</th>
                                <th class="text-secondary small fw-bold">Estado</th>
                                <th class="text-secondary small fw-bold">Fecha Registro</th>
                                <th class="text-end text-secondary small fw-bold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($usuarios)): ?>
                                <?php foreach ($usuarios as $u): ?>
                                    <?php 
                                        $estaActivo = empty($u->fecha_eliminacion); 
                                        $estadoStr  = $estaActivo ? 'Activo' : 'Inactivo';
                                        $nombreComp = trim($u->nombre . ' ' . $u->apellido);
                                    ?>
                                    <tr class="fila-item <?= !$estaActivo ? 'table-light text-muted' : '' ?>"
                                        data-id="<?= (int)$u->id ?>"
                                        data-nombre="<?= htmlspecialchars(strtolower($nombreComp)) ?>"
                                        data-texto="<?= htmlspecialchars(strtolower('#' . $u->id . ' ' . $nombreComp . ' ' . $u->email)) ?>"
                                        data-rol="<?= (int)$u->id_rol ?>"
                                        data-estado="<?= $estadoStr ?>"
                                        data-fecha="<?= !empty($u->fecha_registro) ? strtotime($u->fecha_registro) : 0 ?>">
                                        
                                        <td class="fw-bold text-muted">#<?= htmlspecialchars($u->id) ?></td>
                                        <td class="fw-semibold <?= $estaActivo ? 'text-dark' : 'text-decoration-line-through text-muted' ?>">
                                            <?= htmlspecialchars($nombreComp) ?>
                                        </td>
                                        <td class="text-secondary small"><?= htmlspecialchars($u->email) ?></td>
                                        <td>
                                            <?php if ($u->id_rol == 1): ?>
                                                <span class="badge bg-secondary">Cliente</span>
                                            <?php elseif ($u->id_rol == 2): ?>
                                                <span class="badge bg-info text-dark">Agente</span>
                                            <?php elseif ($u->id_rol == 3): ?>
                                                <span class="badge bg-primary">Administrador</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($estaActivo): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success">Activo</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">Inactivo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-muted small">
                                            <?= !empty($u->fecha_registro) ? date('d/m/Y', strtotime($u->fecha_registro)) : '-' ?>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <!-- Botón Editar -->
                                            <button type="button" class="btn btn-sm btn-outline-primary me-1" 
                                                    onclick="cargarDatosEdicion(<?= $u->id ?>, '<?= htmlspecialchars($u->nombre, ENT_QUOTES) ?>', '<?= htmlspecialchars($u->apellido, ENT_QUOTES) ?>', '<?= htmlspecialchars($u->email, ENT_QUOTES) ?>', <?= $u->id_rol ?>)">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>

                                            <!-- Botón Dinámico: Desactivar o Reactivar -->
                                            <?php if ($u->id != $_SESSION['USER']['id_usuario']): ?>
                                                <?php if ($estaActivo): ?>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                                            onclick="confirmarDesactivar(<?= $u->id ?>, '<?= htmlspecialchars($nombreComp, ENT_QUOTES) ?>')"
                                                            title="Desactivar usuario">
                                                        <i class="fa-solid fa-user-slash"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <button type="button" class="btn btn-sm btn-outline-success" 
                                                            onclick="confirmarReactivar(<?= $u->id ?>, '<?= htmlspecialchars($nombreComp, ENT_QUOTES) ?>')"
                                                            title="Reactivar usuario">
                                                        <i class="fa-solid fa-rotate-left"></i>
                                                    </button>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No hay usuarios registrados.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- MODAL 1: CREAR NUEVO AGENTE -->
    <div class="modal fade" id="modalCrearAgente" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-primary"><i class="fa-solid fa-user-shield me-2"></i>Dar de Alta Nuevo Agente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formCrearAgente" action="/DeskFlow/admin/crearAgente" method="POST" novalidate>
                    <div class="modal-body">
                        <!-- Cartel de alerta dinámico dentro del modal -->
                        <div id="alertaCrearAgente" class="alert alert-danger d-none align-items-center py-2 px-3 small rounded-3 mb-3" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2"></i>
                            <span id="alertaCrearAgenteTexto"></span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">NOMBRE</label>
                                <input type="text" name="nombre" id="agente_nombre" class="form-control bg-light" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">APELLIDO</label>
                                <input type="text" name="apellido" id="agente_apellido" class="form-control bg-light" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-secondary">CORREO ELECTRÓNICO</label>
                                <input type="email" name="email" id="agente_email" class="form-control bg-light" placeholder="agente@deskflow.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-secondary">CONTRASEÑA INICIAL</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="pass_nuevo_agente" class="form-control bg-light" minlength="8" required>
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('pass_nuevo_agente', this)">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text text-muted" style="font-size: 0.75rem;">
                                    Mínimo 8 caracteres, 1 mayúscula, 1 número y 1 carácter especial.
                                </div>
                            </div>

                            <!-- Feedback Dinámico de Contraseña -->
                            <div class="col-12" id="agente-password-feedback" style="display: none;">
                                <div class="progress mb-2" style="height: 6px;">
                                    <div id="agente-strength-bar" class="progress-bar" role="progressbar" style="width: 0%;"></div>
                                </div>
                                <div class="text-start" style="font-size: 12px;">
                                    <span class="fw-bold">Requisitos de seguridad:</span>
                                    <ul class="mb-0 mt-1 list-unstyled text-muted">
                                        <li id="ag-req-length"><i class="fa-solid fa-circle-xmark text-danger me-1"></i> Mínimo 8 caracteres</li>
                                        <li id="ag-req-upper"><i class="fa-solid fa-circle-xmark text-danger me-1"></i> 1 letra mayúscula</li>
                                        <li id="ag-req-number"><i class="fa-solid fa-circle-xmark text-danger me-1"></i> 1 número</li>
                                        <li id="ag-req-special"><i class="fa-solid fa-circle-xmark text-danger me-1"></i> 1 carácter especial</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary fw-semibold">Crear Agente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 2: EDITAR USUARIO -->
    <div class="modal fade" id="modalEditarUsuario" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-primary"><i class="fa-solid fa-user-pen me-2"></i>Editar Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/DeskFlow/admin/editarUsuario" method="POST">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">NOMBRE</label>
                                <input type="text" name="nombre" id="edit_nombre" class="form-control bg-light" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">APELLIDO</label>
                                <input type="text" name="apellido" id="edit_apellido" class="form-control bg-light" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-secondary">CORREO ELECTRÓNICO</label>
                                <input type="email" name="email" id="edit_email" class="form-control bg-light" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-secondary">ROL DEL SISTEMA</label>
                                <select name="id_rol" id="edit_rol" class="form-select bg-light" required>
                                    <option value="1">Cliente</option>
                                    <option value="2">Agente</option>
                                    <option value="3">Administrador</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary fw-semibold">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 3: CONFIRMAR DESACTIVACIÓN (BORRADO LÓGICO) -->
    <div class="modal fade" id="modalDesactivarUsuario" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow rounded-4 text-center p-3">
                <div class="modal-body">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fa-solid fa-triangle-exclamation fa-2x"></i>
                    </div>
                    <h5 class="fw-bold mb-2">¿Desactivar cuenta?</h5>
                    <p class="text-muted small mb-4">
                        El usuario <strong id="nombre_desactivar"></strong> ya no podrá iniciar sesión en el sistema (Borrado Lógico).
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Cancelar</button>
                        <a href="#" id="btnConfirmarDesactivar" class="btn btn-danger px-3 fw-semibold">Desactivar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 4: CONFIRMAR REACTIVACIÓN -->
    <div class="modal fade" id="modalReactivarUsuario" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow rounded-4 text-center p-3">
                <div class="modal-body">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fa-solid fa-rotate-left fa-2x"></i>
                    </div>
                    <h5 class="fw-bold mb-2">¿Reactivar usuario?</h5>
                    <p class="text-muted small mb-4">
                        El usuario <strong id="nombre_reactivar"></strong> recuperará el acceso al sistema inmediatamente.
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Cancelar</button>
                        <a href="#" id="btnConfirmarReactivar" class="btn btn-success px-3 fw-semibold">Reactivar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS y Funciones -->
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

        function cargarDatosEdicion(id, nombre, apellido, email, rol) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nombre').value = nombre;
            document.getElementById('edit_apellido').value = apellido;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_rol').value = rol;
            
            var modal = new bootstrap.Modal(document.getElementById('modalEditarUsuario'));
            modal.show();
        }

        function confirmarDesactivar(id, nombreCompleto) {
            document.getElementById('nombre_desactivar').textContent = nombreCompleto;
            document.getElementById('btnConfirmarDesactivar').href = '/DeskFlow/admin/eliminarUsuario/' + id;
            
            var modal = new bootstrap.Modal(document.getElementById('modalDesactivarUsuario'));
            modal.show();
        }

        function confirmarReactivar(id, nombreCompleto) {
            document.getElementById('nombre_reactivar').textContent = nombreCompleto;
            document.getElementById('btnConfirmarReactivar').href = '/DeskFlow/admin/reactivarUsuario/' + id;
            
            var modal = new bootstrap.Modal(document.getElementById('modalReactivarUsuario'));
            modal.show();
        }

        document.addEventListener("DOMContentLoaded", function() {
            // 1. Lógica de Filtrado y Ordenamiento en vivo
            const inputTexto = document.getElementById('filtroTexto');
            const selectRol = document.getElementById('filtroRol');
            const selectEstado = document.getElementById('filtroEstado');
            const selectOrden = document.getElementById('ordenarPor');
            const tbody = document.querySelector('#tablaUsuarios tbody');

            if (tbody) {
                function filtrarYOrdenar() {
                    const texto = inputTexto.value.toLowerCase().trim();
                    const rol = selectRol.value;
                    const estado = selectEstado.value;
                    const orden = selectOrden.value;
                    const filas = Array.from(tbody.querySelectorAll('.fila-item'));

                    filas.forEach(f => {
                        const okTexto = f.dataset.texto.includes(texto);
                        const okRol = (rol === '' || f.dataset.rol === rol);
                        const okEstado = (estado === '' || f.dataset.estado === estado);
                        f.style.display = (okTexto && okRol && okEstado) ? '' : 'none';
                    });

                    filas.sort((a, b) => {
                        if (orden === 'id_asc')      return Number(a.dataset.id) - Number(b.dataset.id);
                        if (orden === 'id_desc')     return Number(b.dataset.id) - Number(a.dataset.id);
                        if (orden === 'nombre_asc')  return a.dataset.nombre.localeCompare(b.dataset.nombre);
                        if (orden === 'nombre_desc') return b.dataset.nombre.localeCompare(a.dataset.nombre);
                        if (orden === 'fecha_desc')  return Number(b.dataset.fecha) - Number(a.dataset.fecha);
                        return 0;
                    });

                    filas.forEach(f => tbody.appendChild(f));
                }

                inputTexto.addEventListener('input', filtrarYOrdenar);
                selectRol.addEventListener('change', filtrarYOrdenar);
                selectEstado.addEventListener('change', filtrarYOrdenar);
                selectOrden.addEventListener('change', filtrarYOrdenar);
            }

            // 2. Validación visual de seguridad de contraseña en Modal Nuevo Agente
            const passAgente = document.getElementById('pass_nuevo_agente');
            const feedbackAg = document.getElementById('agente-password-feedback');
            const barAg      = document.getElementById('agente-strength-bar');
            const reqLen     = document.getElementById('ag-req-length');
            const reqUpp     = document.getElementById('ag-req-upper');
            const reqNum     = document.getElementById('ag-req-number');
            const reqSpc     = document.getElementById('ag-req-special');

            if (passAgente) {
                passAgente.addEventListener('input', function() {
                    const val = this.value;
                    feedbackAg.style.display = val.length > 0 ? 'block' : 'none';

                    let score = 0;
                    const ok = '<i class="fa-solid fa-circle-check text-success me-1"></i>';
                    const no = '<i class="fa-solid fa-circle-xmark text-danger me-1"></i>';

                    if (val.length >= 8) { score++; reqLen.innerHTML = ok + '<span class="text-muted text-decoration-line-through">Mínimo 8 caracteres</span>'; }
                    else { reqLen.innerHTML = no + 'Mínimo 8 caracteres'; }

                    if (/[A-Z]/.test(val)) { score++; reqUpp.innerHTML = ok + '<span class="text-muted text-decoration-line-through">1 letra mayúscula</span>'; }
                    else { reqUpp.innerHTML = no + '1 letra mayúscula'; }

                    if (/[0-9]/.test(val)) { score++; reqNum.innerHTML = ok + '<span class="text-muted text-decoration-line-through">1 número</span>'; }
                    else { reqNum.innerHTML = no + '1 número'; }

                    if (/[\W_]/.test(val)) { score++; reqSpc.innerHTML = ok + '<span class="text-muted text-decoration-line-through">1 carácter especial</span>'; }
                    else { reqSpc.innerHTML = no + '1 carácter especial'; }

                    barAg.style.width = ((score / 4) * 100) + '%';
                    if (score <= 1) barAg.className = 'progress-bar bg-danger';
                    else if (score <= 3) barAg.className = 'progress-bar bg-warning';
                    else barAg.className = 'progress-bar bg-success';
                });
            }

            // 3. Validación con carteles de alerta dentro del Modal Nuevo Agente
            const formAgente = document.getElementById('formCrearAgente');
            const alertaBox  = document.getElementById('alertaCrearAgente');
            const alertaTxt  = document.getElementById('alertaCrearAgenteTexto');

            if (formAgente) {
                formAgente.addEventListener('submit', function(e) {
                    const inpNombre   = document.getElementById('agente_nombre');
                    const inpApellido = document.getElementById('agente_apellido');
                    const inpEmail    = document.getElementById('agente_email');
                    const inpPass     = document.getElementById('pass_nuevo_agente');

                    [inpNombre, inpApellido, inpEmail, inpPass].forEach(el => el.classList.remove('is-invalid'));

                    const nombre     = inpNombre.value.trim();
                    const apellido   = inpApellido.value.trim();
                    const email      = inpEmail.value.trim();
                    const pass       = inpPass.value;
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

                    let errorMsg = '';
                    let campoError = null;

                    if (!nombre) {
                        errorMsg = 'El campo Nombre está incompleto.';
                        campoError = inpNombre;
                    } else if (!apellido) {
                        errorMsg = 'El campo Apellido está incompleto.';
                        campoError = inpApellido;
                    } else if (!email) {
                        errorMsg = 'El campo Correo Electrónico está incompleto.';
                        campoError = inpEmail;
                    } else if (!emailRegex.test(email)) {
                        errorMsg = 'El formato del correo electrónico no es válido (ej: nombre@dominio.com).';
                        campoError = inpEmail;
                    } else if (pass.length < 8 || !/[A-Z]/.test(pass) || !/[0-9]/.test(pass) || !/[\W_]/.test(pass)) {
                        errorMsg = 'La contraseña debe tener mínimo 8 caracteres, 1 mayúscula, 1 número y 1 carácter especial.';
                        campoError = inpPass;
                    }

                    if (errorMsg) {
                        e.preventDefault();
                        alertaTxt.textContent = errorMsg;
                        alertaBox.classList.remove('d-none');
                        alertaBox.classList.add('d-flex');
                        if (campoError) {
                            campoError.classList.add('is-invalid');
                            campoError.focus();
                        }
                    } else {
                        alertaBox.classList.add('d-none');
                        alertaBox.classList.remove('d-flex');
                    }
                });
            }
        });
    </script>
</body>
</html>