<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Categorías - DeskFlow</title>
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

        <!-- Encabezado y Botón Nueva Categoría -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h2 class="fw-bold text-dark mb-0">Gestión de Categorías</h2>
                <p class="text-muted small mb-0">Definí y clasificá los tipos de incidentes disponibles para los tickets</p>
            </div>
            <button type="button" class="btn btn-primary fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCrearCategoria">
                <i class="fa-solid fa-folder-plus me-2"></i>Nueva Categoría
            </button>
        </div>

        <!-- Barra de Filtros y Ordenamiento -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <div class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                            <input type="text" id="filtroTexto" class="form-control bg-light border-start-0" placeholder="Buscar por nombre o descripción...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select id="filtroEstado" class="form-select form-select-sm bg-light">
                            <option value="">Todos los estados</option>
                            <option value="Activa">Activas</option>
                            <option value="Inactiva">Inactivas</option>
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
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de Categorías -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tablaCategorias">
                        <thead class="table-light">
                            <tr>
                                <th class="text-secondary small fw-bold"># ID</th>
                                <th class="text-secondary small fw-bold">Nombre de Categoría</th>
                                <th class="text-secondary small fw-bold">Descripción</th>
                                <th class="text-secondary small fw-bold">Estado</th>
                                <th class="text-secondary small fw-bold">Fecha Creación</th>
                                <th class="text-end text-secondary small fw-bold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($categorias)): ?>
                                <?php foreach ($categorias as $c): ?>
                                    <?php 
                                        $estaActiva = (empty($c->fecha_eliminacion) && ($c->estado ?? 'Activa') === 'Activa'); 
                                        $estadoStr  = $estaActiva ? 'Activa' : 'Inactiva';
                                    ?>
                                    <tr class="fila-item <?= !$estaActiva ? 'table-light text-muted' : '' ?>"
                                        data-id="<?= (int)$c->id ?>"
                                        data-nombre="<?= htmlspecialchars(strtolower($c->nombre)) ?>"
                                        data-texto="<?= htmlspecialchars(strtolower('#' . $c->id . ' ' . $c->nombre . ' ' . ($c->descripcion ?? ''))) ?>"
                                        data-estado="<?= $estadoStr ?>">
                                        
                                        <td class="fw-bold text-muted">#<?= htmlspecialchars($c->id) ?></td>
                                        <td class="fw-semibold <?= $estaActiva ? 'text-dark' : 'text-decoration-line-through text-muted' ?>">
                                            <i class="fa-solid fa-tag <?= $estaActiva ? 'text-primary' : 'text-secondary' ?> me-2 opacity-75"></i><?= htmlspecialchars($c->nombre) ?>
                                        </td>
                                        <td class="text-secondary small">
                                            <?= !empty($c->descripcion) ? htmlspecialchars($c->descripcion) : '<span class="fst-italic text-muted">Sin descripción</span>' ?>
                                        </td>
                                        <td>
                                            <?php if ($estaActiva): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success">Activa</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">Inactiva</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-muted small">
                                            <?= !empty($c->fecha_creacion) ? date('d/m/Y', strtotime($c->fecha_creacion)) : '-' ?>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <!-- Botón Editar -->
                                            <button type="button" class="btn btn-sm btn-outline-primary me-1" 
                                                    onclick="cargarEdicionCategoria(<?= $c->id ?>, '<?= htmlspecialchars($c->nombre, ENT_QUOTES) ?>', '<?= htmlspecialchars($c->descripcion ?? '', ENT_QUOTES) ?>')">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>

                                            <!-- Botón Dinámico: Desactivar o Reactivar -->
                                            <?php if ($estaActiva): ?>
                                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                                        onclick="confirmarDesactivarCategoria(<?= $c->id ?>, '<?= htmlspecialchars($c->nombre, ENT_QUOTES) ?>')"
                                                        title="Desactivar categoría">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-sm btn-outline-success" 
                                                        onclick="confirmarReactivarCategoria(<?= $c->id ?>, '<?= htmlspecialchars($c->nombre, ENT_QUOTES) ?>')"
                                                        title="Reactivar categoría">
                                                    <i class="fa-solid fa-rotate-left"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No hay categorías registradas en el sistema.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- MODAL 1: CREAR NUEVA CATEGORÍA -->
    <div class="modal fade" id="modalCrearCategoria" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-primary"><i class="fa-solid fa-folder-plus me-2"></i>Nueva Categoría</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/DeskFlow/admin/crearCategoria" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">NOMBRE DE LA CATEGORÍA</label>
                            <input type="text" name="nombre" class="form-control bg-light" placeholder="Ej: Problemas de Red" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-secondary">DESCRIPCIÓN</label>
                            <textarea name="descripcion" class="form-control bg-light" rows="3" placeholder="Breve detalle de qué reclamos abarca..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary fw-semibold">Guardar Categoría</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 2: EDITAR CATEGORÍA -->
    <div class="modal fade" id="modalEditarCategoria" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-primary"><i class="fa-solid fa-pen-to-square me-2"></i>Editar Categoría</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/DeskFlow/admin/editarCategoria" method="POST">
                    <input type="hidden" name="id" id="edit_cat_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">NOMBRE DE LA CATEGORÍA</label>
                            <input type="text" name="nombre" id="edit_cat_nombre" class="form-control bg-light" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-secondary">DESCRIPCIÓN</label>
                            <textarea name="descripcion" id="edit_cat_descripcion" class="form-control bg-light" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary fw-semibold">Actualizar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 3: CONFIRMAR DESACTIVACIÓN (BORRADO LÓGICO) -->
    <div class="modal fade" id="modalDesactivarCategoria" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow rounded-4 text-center p-3">
                <div class="modal-body">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fa-solid fa-triangle-exclamation fa-2x"></i>
                    </div>
                    <h5 class="fw-bold mb-2">¿Desactivar categoría?</h5>
                    <p class="text-muted small mb-4">
                        La categoría <strong id="nombre_cat_desactivar"></strong> ya no aparecerá al crear nuevos tickets (Borrado Lógico).
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Cancelar</button>
                        <a href="#" id="btnConfirmarDesactivarCat" class="btn btn-danger px-3 fw-semibold">Desactivar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 4: CONFIRMAR REACTIVACIÓN -->
    <div class="modal fade" id="modalReactivarCategoria" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow rounded-4 text-center p-3">
                <div class="modal-body">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fa-solid fa-rotate-left fa-2x"></i>
                    </div>
                    <h5 class="fw-bold mb-2">¿Reactivar categoría?</h5>
                    <p class="text-muted small mb-4">
                        La categoría <strong id="nombre_cat_reactivar"></strong> volverá a estar disponible para los clientes al crear tickets.
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Cancelar</button>
                        <a href="#" id="btnConfirmarReactivarCat" class="btn btn-success px-3 fw-semibold">Reactivar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS y Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function cargarEdicionCategoria(id, nombre, descripcion) {
            document.getElementById('edit_cat_id').value = id;
            document.getElementById('edit_cat_nombre').value = nombre;
            document.getElementById('edit_cat_descripcion').value = descripcion;
            
            var modal = new bootstrap.Modal(document.getElementById('modalEditarCategoria'));
            modal.show();
        }

        function confirmarDesactivarCategoria(id, nombre) {
            document.getElementById('nombre_cat_desactivar').textContent = nombre;
            document.getElementById('btnConfirmarDesactivarCat').href = '/DeskFlow/admin/eliminarCategoria/' + id;
            
            var modal = new bootstrap.Modal(document.getElementById('modalDesactivarCategoria'));
            modal.show();
        }

        function confirmarReactivarCategoria(id, nombre) {
            document.getElementById('nombre_cat_reactivar').textContent = nombre;
            document.getElementById('btnConfirmarReactivarCat').href = '/DeskFlow/admin/reactivarCategoria/' + id;
            
            var modal = new bootstrap.Modal(document.getElementById('modalReactivarCategoria'));
            modal.show();
        }

        // Lógica de Filtrado y Ordenamiento en vivo
        document.addEventListener("DOMContentLoaded", function() {
            const inputTexto = document.getElementById('filtroTexto');
            const selectEstado = document.getElementById('filtroEstado');
            const selectOrden = document.getElementById('ordenarPor');
            const tbody = document.querySelector('#tablaCategorias tbody');

            if (tbody) {
                function filtrarYOrdenar() {
                    const texto = inputTexto.value.toLowerCase().trim();
                    const estado = selectEstado.value;
                    const orden = selectOrden.value;
                    const filas = Array.from(tbody.querySelectorAll('.fila-item'));

                    filas.forEach(f => {
                        const okTexto = f.dataset.texto.includes(texto);
                        const okEstado = (estado === '' || f.dataset.estado === estado);
                        f.style.display = (okTexto && okEstado) ? '' : 'none';
                    });

                    filas.sort((a, b) => {
                        if (orden === 'id_asc')      return Number(a.dataset.id) - Number(b.dataset.id);
                        if (orden === 'id_desc')     return Number(b.dataset.id) - Number(a.dataset.id);
                        if (orden === 'nombre_asc')  return a.dataset.nombre.localeCompare(b.dataset.nombre);
                        if (orden === 'nombre_desc') return b.dataset.nombre.localeCompare(a.dataset.nombre);
                        return 0;
                    });

                    filas.forEach(f => tbody.appendChild(f));
                }

                inputTexto.addEventListener('input', filtrarYOrdenar);
                selectEstado.addEventListener('change', filtrarYOrdenar);
                selectOrden.addEventListener('change', filtrarYOrdenar);
            }
        });
    </script>
</body>
</html>