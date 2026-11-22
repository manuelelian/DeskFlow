<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervisión Global de Tickets - DeskFlow</title>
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

    <?php
        $pesoPrioridad = ['Baja' => 1, 'Media' => 2, 'Alta' => 3, 'Critica' => 4];
        $totalActivos = 0;
        $totalEliminados = 0;
        if (!empty($tickets)) {
            foreach ($tickets as $tk) {
                if (!empty($tk->fecha_eliminacion)) $totalEliminados++;
                else $totalActivos++;
            }
        }
    ?>

    <!-- Contenido Principal -->
    <div class="container pb-5">

        <!-- Migas de pan / Botón Volver -->
        <div class="mb-3">
            <a href="/DeskFlow/admin" class="text-decoration-none text-secondary small fw-medium">
                <i class="fa-solid fa-arrow-left me-1"></i> Volver al Panel de Control
            </a>
        </div>

        <!-- Alerta de Ticket Restaurado -->
        <?php if (isset($_GET['accion']) && $_GET['accion'] === 'restaurado'): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4 d-flex align-items-center" role="alert">
                <i class="fa-solid fa-rotate-left me-2 fs-5"></i>
                <div><strong>¡Ticket restaurado!</strong> El ticket volvió a estar activo y visible en el sistema.</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Encabezado -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h2 class="fw-bold text-dark mb-0">Supervisión Global de Tickets</h2>
                <p class="text-muted small mb-0">Monitoreá todos los reclamos del sistema, gestioná asignaciones y auditá tickets eliminados</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary px-3 py-2">
                    <i class="fa-solid fa-list-check me-1"></i> Activos: <?= $totalActivos ?>
                </span>
                <?php if ($totalEliminados > 0): ?>
                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 py-2">
                        <i class="fa-solid fa-trash-can me-1"></i> Eliminados: <?= $totalEliminados ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Barra de Filtros y Ordenamiento -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <div class="row g-2 align-items-center">
                    <div class="col-md-3">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                            <input type="text" id="filtroTexto" class="form-control bg-light border-start-0" placeholder="Buscar #ID, asunto, cliente...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select id="filtroEstado" class="form-select form-select-sm bg-light">
                            <option value="">Todos los estados</option>
                            <option value="Abierto">Abierto</option>
                            <option value="En Proceso">En Proceso</option>
                            <option value="Cerrado">Cerrado</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="filtroPrioridad" class="form-select form-select-sm bg-light">
                            <option value="">Todas las prioridades</option>
                            <option value="Critica">Crítica</option>
                            <option value="Alta">Alta</option>
                            <option value="Media">Media</option>
                            <option value="Baja">Baja</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="filtroVisibilidad" class="form-select form-select-sm bg-light">
                            <option value="activo" selected>Solo activos</option>
                            <option value="eliminado">Solo eliminados</option>
                            <option value="todos">Todos (incl. eliminados)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-arrow-up-wide-short"></i></span>
                            <select id="ordenarPor" class="form-select form-select-sm bg-light">
                                <option value="fecha_desc">Más recientes</option>
                                <option value="fecha_asc">Más antiguos</option>
                                <option value="prio_desc">Mayor prioridad</option>
                                <option value="prio_asc">Menor prioridad</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla Global de Tickets -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tablaTicketsAdmin">
                        <thead class="table-light">
                            <tr>
                                <th class="text-secondary small fw-bold"># ID</th>
                                <th class="text-secondary small fw-bold">Asunto / Categoría</th>
                                <th class="text-secondary small fw-bold">Cliente</th>
                                <th class="text-secondary small fw-bold">Agente Asignado</th>
                                <th class="text-secondary small fw-bold">Prioridad</th>
                                <th class="text-secondary small fw-bold">Estado</th>
                                <th class="text-secondary small fw-bold">Fecha</th>
                                <th class="text-end text-secondary small fw-bold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($tickets)): ?>
                                <?php foreach ($tickets as $t): ?>
                                    <?php
                                        $esEliminado   = !empty($t->fecha_eliminacion);
                                        $textoBusqueda = '#' . $t->id . ' ' . $t->titulo . ' ' . $t->categoria_nombre . ' ' . $t->cliente_nombre . ' ' . $t->cliente_apellido . ' ' . ($t->agente_nombre ?? '') . ' ' . ($t->agente_apellido ?? '');
                                    ?>
                                    <tr class="fila-item <?= $esEliminado ? 'table-danger bg-opacity-10' : '' ?>"
                                        data-texto="<?= htmlspecialchars(strtolower($textoBusqueda)) ?>"
                                        data-estado="<?= htmlspecialchars($t->estado) ?>"
                                        data-prioridad="<?= htmlspecialchars($t->prioridad) ?>"
                                        data-visibilidad="<?= $esEliminado ? 'eliminado' : 'activo' ?>"
                                        data-peso="<?= $pesoPrioridad[$t->prioridad] ?? 0 ?>"
                                        data-fecha="<?= strtotime($t->fecha_creacion) ?>">
                                        
                                        <td class="fw-bold text-muted">#<?= htmlspecialchars($t->id) ?></td>
                                        <td>
                                            <div class="fw-semibold <?= $esEliminado ? 'text-decoration-line-through text-muted' : 'text-dark' ?>">
                                                <?= htmlspecialchars($t->titulo) ?>
                                            </div>
                                            <div class="mt-1 d-flex gap-1 flex-wrap">
                                                <span class="badge bg-light text-secondary border">
                                                    <i class="fa-solid fa-tag me-1"></i><?= htmlspecialchars($t->categoria_nombre) ?>
                                                </span>
                                                <?php if ($esEliminado): ?>
                                                    <span class="badge bg-danger">
                                                        <i class="fa-solid fa-ban me-1"></i>Eliminado
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="small">
                                            <i class="fa-regular fa-user text-muted me-1"></i>
                                            <?= htmlspecialchars($t->cliente_nombre . ' ' . $t->cliente_apellido) ?>
                                        </td>
                                        <td class="small">
                                            <?php if (!empty($t->id_agente)): ?>
                                                <span class="text-dark fw-medium">
                                                    <i class="fa-solid fa-headset text-info me-1"></i>
                                                    <?= htmlspecialchars($t->agente_nombre . ' ' . $t->agente_apellido) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted fst-italic">Sin asignar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($t->prioridad === 'Baja'): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success">Baja</span>
                                            <?php elseif ($t->prioridad === 'Media'): ?>
                                                <span class="badge bg-info bg-opacity-10 text-info border border-info">Media</span>
                                            <?php elseif ($t->prioridad === 'Alta'): ?>
                                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">Alta</span>
                                            <?php elseif ($t->prioridad === 'Critica'): ?>
                                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Crítica</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($t->estado === 'Abierto'): ?>
                                                <span class="badge bg-success">Abierto</span>
                                            <?php elseif ($t->estado === 'En Proceso'): ?>
                                                <span class="badge bg-primary">En Proceso</span>
                                            <?php elseif ($t->estado === 'Cerrado'): ?>
                                                <span class="badge bg-secondary">Cerrado</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-muted small">
                                            <?= !empty($t->fecha_creacion) ? date('d/m/Y H:i', strtotime($t->fecha_creacion)) : '-' ?>
                                        </td>
                                        <!-- Acciones alineadas -->
                                        <td class="text-end text-nowrap">
                                            <div class="d-inline-flex align-items-center gap-1">
                                                <a href="/DeskFlow/admin/verTicket/<?= $t->id ?>" class="btn btn-sm btn-outline-primary" title="Ver Detalle y Gestionar">
                                                    <i class="fa-solid fa-eye me-1"></i><?= $esEliminado ? 'Auditar' : 'Ver / Moderar' ?>
                                                </a>

                                                <?php if (!$esEliminado): ?>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                                            onclick="confirmarDesactivarTicket(<?= $t->id ?>, '<?= htmlspecialchars($t->titulo, ENT_QUOTES) ?>')" title="Eliminar / Borrado lógico">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <button type="button" class="btn btn-sm btn-outline-success" 
                                                            onclick="confirmarRestaurarTicket(<?= $t->id ?>, '<?= htmlspecialchars($t->titulo, ENT_QUOTES) ?>')" title="Restaurar ticket eliminado">
                                                        <i class="fa-solid fa-rotate-left"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-inbox fa-2x mb-2 d-block opacity-50"></i>
                                        No hay tickets registrados en el sistema.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- MODAL 1: CONFIRMAR BORRADO LÓGICO DE TICKET -->
    <div class="modal fade" id="modalDesactivarTicket" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow rounded-4 text-center p-3">
                <div class="modal-body">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fa-solid fa-triangle-exclamation fa-2x"></i>
                    </div>
                    <h5 class="fw-bold mb-2">¿Eliminar Ticket?</h5>
                    <p class="text-muted small mb-4">
                        El ticket <strong id="titulo_ticket_desactivar"></strong> será ocultado para clientes y agentes (Borrado Lógico).
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Cancelar</button>
                        <a href="#" id="btnConfirmarDesactivarTicket" class="btn btn-danger px-3 fw-semibold">Eliminar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 2: CONFIRMAR RESTAURACIÓN DE TICKET -->
    <div class="modal fade" id="modalRestaurarTicket" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow rounded-4 text-center p-3">
                <div class="modal-body">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fa-solid fa-rotate-left fa-2x"></i>
                    </div>
                    <h5 class="fw-bold mb-2">¿Restaurar Ticket?</h5>
                    <p class="text-muted small mb-4">
                        El ticket <strong id="titulo_ticket_restaurar"></strong> volverá a estar activo y visible para el cliente y los agentes.
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Cancelar</button>
                        <a href="#" id="btnConfirmarRestaurarTicket" class="btn btn-success px-3 fw-semibold">Restaurar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS y Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmarDesactivarTicket(id, titulo) {
            document.getElementById('titulo_ticket_desactivar').textContent = '#' + id + ' (' + titulo + ')';
            document.getElementById('btnConfirmarDesactivarTicket').href = '/DeskFlow/admin/eliminarTicket/' + id;
            var modal = new bootstrap.Modal(document.getElementById('modalDesactivarTicket'));
            modal.show();
        }

        function confirmarRestaurarTicket(id, titulo) {
            document.getElementById('titulo_ticket_restaurar').textContent = '#' + id + ' (' + titulo + ')';
            document.getElementById('btnConfirmarRestaurarTicket').href = '/DeskFlow/admin/restaurarTicket/' + id;
            var modal = new bootstrap.Modal(document.getElementById('modalRestaurarTicket'));
            modal.show();
        }

        // Lógica de Filtrado (incluyendo Visibilidad: Activos / Eliminados / Todos) y Ordenamiento
        document.addEventListener("DOMContentLoaded", function() {
            const inputTexto  = document.getElementById('filtroTexto');
            const selectEstado = document.getElementById('filtroEstado');
            const selectPrio   = document.getElementById('filtroPrioridad');
            const selectVis    = document.getElementById('filtroVisibilidad');
            const selectOrden  = document.getElementById('ordenarPor');
            const tbody        = document.querySelector('#tablaTicketsAdmin tbody');

            if (tbody) {
                function filtrarYOrdenar() {
                    const texto  = inputTexto.value.toLowerCase().trim();
                    const estado = selectEstado.value;
                    const prio   = selectPrio.value;
                    const vis    = selectVis.value;
                    const orden  = selectOrden.value;
                    const filas  = Array.from(tbody.querySelectorAll('.fila-item'));

                    filas.forEach(f => {
                        const okTexto  = f.dataset.texto.includes(texto);
                        const okEstado = (estado === '' || f.dataset.estado === estado);
                        const okPrio   = (prio === '' || f.dataset.prioridad === prio);
                        const okVis    = (vis === 'todos' || f.dataset.visibilidad === vis);
                        f.style.display = (okTexto && okEstado && okPrio && okVis) ? '' : 'none';
                    });

                    filas.sort((a, b) => {
                        if (orden === 'fecha_desc') return Number(b.dataset.fecha) - Number(a.dataset.fecha);
                        if (orden === 'fecha_asc')  return Number(a.dataset.fecha) - Number(b.dataset.fecha);
                        if (orden === 'prio_desc')  return Number(b.dataset.peso) - Number(a.dataset.peso);
                        if (orden === 'prio_asc')   return Number(a.dataset.peso) - Number(b.dataset.peso);
                        return 0;
                    });

                    filas.forEach(f => tbody.appendChild(f));
                }

                inputTexto.addEventListener('input', filtrarYOrdenar);
                selectEstado.addEventListener('change', filtrarYOrdenar);
                selectPrio.addEventListener('change', filtrarYOrdenar);
                selectVis.addEventListener('change', filtrarYOrdenar);
                selectOrden.addEventListener('change', filtrarYOrdenar);

                // Aplicamos el filtro inicial ("Solo activos" seleccionado por defecto)
                filtrarYOrdenar();
            }
        });
    </script>
</body>
</html>