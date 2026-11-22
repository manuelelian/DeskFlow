<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Tickets - DeskFlow</title>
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
        .nav-pills .nav-link {
            color: #64748b;
            font-weight: 600;
        }
        .nav-pills .nav-link.active {
            background-color: #0d6efd;
            color: #fff;
        }
    </style>
</head>
<body>

    <!-- Navbar Superior Unificada -->
    <?php include __DIR__ . '/../inc/topbar.php'; ?>

    <?php
        // Separamos los tickets del cliente en Activos vs. Cerrados (Historial)
        $tickets_activos  = [];
        $tickets_cerrados = [];

        if (!empty($mis_tickets)) {
            foreach ($mis_tickets as $t) {
                if ($t->estado === 'Cerrado') {
                    $tickets_cerrados[] = $t;
                } else {
                    $tickets_activos[] = $t;
                }
            }
        }

        // Mapa numérico de prioridades para poder ordenar por urgencia
        $pesoPrioridad = ['Baja' => 1, 'Media' => 2, 'Alta' => 3, 'Critica' => 4];
    ?>

    <!-- Contenido Principal -->
    <div class="container pb-5">
        
        <!-- Encabezado y Botón de Acción Principal -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h2 class="fw-bold text-dark mb-0">Mis Solicitudes de Soporte</h2>
                <p class="text-muted small mb-0">Consultá el estado de tus reclamos activos o revisá tu historial de casos cerrados</p>
            </div>
            <a href="/DeskFlow/cliente/crear" class="btn btn-primary fw-semibold shadow-sm px-4 py-2">
                <i class="fa-solid fa-plus me-2"></i>Nuevo Ticket
            </a>
        </div>

        <!-- Pestañas: Activos vs. Historial Cerrados -->
        <ul class="nav nav-pills mb-3 gap-2" id="clienteTicketsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill px-4" id="activos-tab" data-bs-toggle="pill" data-bs-target="#pane-activos" type="button" role="tab">
                    <i class="fa-solid fa-spinner me-2"></i>Tickets Activos
                    <span class="badge bg-white text-primary ms-1"><?= count($tickets_activos) ?></span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4" id="cerrados-tab" data-bs-toggle="pill" data-bs-target="#pane-cerrados" type="button" role="tab">
                    <i class="fa-solid fa-box-archive me-2"></i>Historial de Cerrados
                    <span class="badge bg-secondary bg-opacity-25 text-dark ms-1"><?= count($tickets_cerrados) ?></span>
                </button>
            </li>
        </ul>

        <!-- Barra de Filtros y Ordenamiento -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <div class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                            <input type="text" id="filtroTexto" class="form-control bg-light border-start-0" placeholder="Buscar por #ID o asunto...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select id="filtroPrioridad" class="form-select form-select-sm bg-light">
                            <option value="">Todas las prioridades</option>
                            <option value="Critica">Prioridad: Crítica</option>
                            <option value="Alta">Prioridad: Alta</option>
                            <option value="Media">Prioridad: Media</option>
                            <option value="Baja">Prioridad: Baja</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-arrow-up-wide-short me-1"></i>Ordenar:</span>
                            <select id="ordenarPor" class="form-select form-select-sm bg-light">
                                <option value="fecha_desc">Más recientes primero</option>
                                <option value="fecha_asc">Más antiguos primero</option>
                                <option value="prio_desc">Mayor prioridad primero</option>
                                <option value="prio_asc">Menor prioridad primero</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contenido de las Pestañas -->
        <div class="tab-content" id="clienteTicketsContent">
            
            <!-- PESTAÑA 1: TICKETS ACTIVOS -->
            <div class="tab-pane fade show active" id="pane-activos" role="tabpanel">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <?php if (!empty($tickets_activos)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 tabla-filtrable">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col" class="text-secondary small fw-bold"># ID</th>
                                            <th scope="col" class="text-secondary small fw-bold">Asunto / Título</th>
                                            <th scope="col" class="text-secondary small fw-bold">Prioridad</th>
                                            <th scope="col" class="text-secondary small fw-bold">Estado</th>
                                            <th scope="col" class="text-secondary small fw-bold">Fecha de Creación</th>
                                            <th scope="col" class="text-end text-secondary small fw-bold">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($tickets_activos as $ticket): ?>
                                            <tr class="fila-ticket"
                                                data-texto="<?= htmlspecialchars(strtolower('#' . $ticket->id . ' ' . $ticket->titulo)) ?>"
                                                data-prioridad="<?= htmlspecialchars($ticket->prioridad) ?>"
                                                data-peso="<?= $pesoPrioridad[$ticket->prioridad] ?? 0 ?>"
                                                data-fecha="<?= strtotime($ticket->fecha_creacion) ?>">
                                                <td class="fw-bold text-muted">#<?= htmlspecialchars($ticket->id) ?></td>
                                                <td class="fw-semibold text-dark"><?= htmlspecialchars($ticket->titulo) ?></td>
                                                <td>
                                                    <?php
                                                        $badgePrioridad = 'bg-secondary';
                                                        if ($ticket->prioridad === 'Baja') $badgePrioridad = 'bg-info text-dark';
                                                        elseif ($ticket->prioridad === 'Media') $badgePrioridad = 'bg-primary';
                                                        elseif ($ticket->prioridad === 'Alta') $badgePrioridad = 'bg-warning text-dark';
                                                        elseif ($ticket->prioridad === 'Critica') $badgePrioridad = 'bg-danger';
                                                    ?>
                                                    <span class="badge <?= $badgePrioridad ?> rounded-pill px-3">
                                                        <?= htmlspecialchars($ticket->prioridad) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php
                                                        $badgeEstado = ($ticket->estado === 'Abierto') ? 'bg-success' : 'bg-warning text-dark';
                                                    ?>
                                                    <span class="badge <?= $badgeEstado ?> rounded-pill px-3">
                                                        <?= htmlspecialchars($ticket->estado) ?>
                                                    </span>
                                                </td>
                                                <td class="text-muted small">
                                                    <?= date('d/m/Y H:i', strtotime($ticket->fecha_creacion)) ?>
                                                </td>
                                                <td class="text-end">
                                                    <a href="/DeskFlow/cliente/ver/<?= $ticket->id ?>" class="btn btn-sm btn-outline-primary fw-medium">
                                                        <i class="fa-regular fa-comments me-1"></i>Ver Hilo
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <i class="fa-solid fa-ticket text-muted" style="font-size: 3.5rem; opacity: 0.4;"></i>
                                </div>
                                <h5 class="fw-bold text-secondary">No tenés solicitudes activas en este momento</h5>
                                <p class="text-muted small mb-4">Si tenés algún inconveniente técnico o consulta, podés abrir un ticket nuevo.</p>
                                <a href="/DeskFlow/cliente/crear" class="btn btn-outline-primary px-4">
                                    Crear mi primer ticket
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- PESTAÑA 2: HISTORIAL DE TICKETS CERRADOS -->
            <div class="tab-pane fade" id="pane-cerrados" role="tabpanel">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <?php if (!empty($tickets_cerrados)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 tabla-filtrable">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col" class="text-secondary small fw-bold"># ID</th>
                                            <th scope="col" class="text-secondary small fw-bold">Asunto / Título</th>
                                            <th scope="col" class="text-secondary small fw-bold">Prioridad</th>
                                            <th scope="col" class="text-secondary small fw-bold">Estado</th>
                                            <th scope="col" class="text-secondary small fw-bold">Fecha de Creación</th>
                                            <th scope="col" class="text-end text-secondary small fw-bold">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($tickets_cerrados as $ticket): ?>
                                            <tr class="fila-ticket"
                                                data-texto="<?= htmlspecialchars(strtolower('#' . $ticket->id . ' ' . $ticket->titulo)) ?>"
                                                data-prioridad="<?= htmlspecialchars($ticket->prioridad) ?>"
                                                data-peso="<?= $pesoPrioridad[$ticket->prioridad] ?? 0 ?>"
                                                data-fecha="<?= strtotime($ticket->fecha_creacion) ?>">
                                                <td class="fw-bold text-muted">#<?= htmlspecialchars($ticket->id) ?></td>
                                                <td class="fw-semibold text-secondary"><?= htmlspecialchars($ticket->titulo) ?></td>
                                                <td>
                                                    <?php
                                                        $badgePrioridad = 'bg-secondary';
                                                        if ($ticket->prioridad === 'Baja') $badgePrioridad = 'bg-info text-dark';
                                                        elseif ($ticket->prioridad === 'Media') $badgePrioridad = 'bg-primary';
                                                        elseif ($ticket->prioridad === 'Alta') $badgePrioridad = 'bg-warning text-dark';
                                                        elseif ($ticket->prioridad === 'Critica') $badgePrioridad = 'bg-danger';
                                                    ?>
                                                    <span class="badge <?= $badgePrioridad ?> rounded-pill px-3">
                                                        <?= htmlspecialchars($ticket->prioridad) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary rounded-pill px-3">
                                                        <i class="fa-solid fa-lock me-1"></i>Cerrado
                                                    </span>
                                                </td>
                                                <td class="text-muted small">
                                                    <?= date('d/m/Y H:i', strtotime($ticket->fecha_creacion)) ?>
                                                </td>
                                                <td class="text-end">
                                                    <a href="/DeskFlow/cliente/ver/<?= $ticket->id ?>" class="btn btn-sm btn-outline-secondary fw-medium">
                                                        <i class="fa-solid fa-clock-rotate-left me-1"></i>Ver Historial
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fa-solid fa-box-archive text-muted mb-3" style="font-size: 3rem; opacity: 0.4;"></i>
                                <h6 class="fw-bold text-secondary">Todavía no tenés tickets cerrados</h6>
                                <p class="text-muted small mb-0">Aquí quedarán archivados tus casos una vez que sean resueltos.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Lógica de Filtrado y Ordenamiento en tiempo real para ambas pestañas
        const inputTexto = document.getElementById('filtroTexto');
        const selectPrioridad = document.getElementById('filtroPrioridad');
        const selectOrden = document.getElementById('ordenarPor');

        function aplicarFiltrosYOrden() {
            const texto = inputTexto.value.toLowerCase().trim();
            const prioridad = selectPrioridad.value;
            const orden = selectOrden.value;

            document.querySelectorAll('.tabla-filtrable tbody').forEach(tbody => {
                const filas = Array.from(tbody.querySelectorAll('.fila-ticket'));

                // 1. Filtrar visibilidad
                filas.forEach(fila => {
                    const coincideTexto = fila.dataset.texto.includes(texto);
                    const coincidePrioridad = (prioridad === '' || fila.dataset.prioridad === prioridad);
                    fila.style.display = (coincideTexto && coincidePrioridad) ? '' : 'none';
                });

                // 2. Ordenar filas
                filas.sort((a, b) => {
                    if (orden === 'fecha_desc') return Number(b.dataset.fecha) - Number(a.dataset.fecha);
                    if (orden === 'fecha_asc')  return Number(a.dataset.fecha) - Number(b.dataset.fecha);
                    if (orden === 'prio_desc')  return Number(b.dataset.peso) - Number(a.dataset.peso);
                    if (orden === 'prio_asc')   return Number(a.dataset.peso) - Number(b.dataset.peso);
                    return 0;
                });

                filas.forEach(fila => tbody.appendChild(fila));
            });
        }

        inputTexto.addEventListener('input', aplicarFiltrosYOrden);
        selectPrioridad.addEventListener('change', aplicarFiltrosYOrden);
        selectOrden.addEventListener('change', aplicarFiltrosYOrden);
    </script>
</body>
</html>