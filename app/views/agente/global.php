<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bandeja Global - DeskFlow</title>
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
        .nav-tabs .nav-link {
            color: #64748b;
            font-weight: 500;
        }
        .nav-tabs .nav-link.active {
            color: #0d6efd;
            font-weight: 600;
            border-bottom: 3px solid #0d6efd;
        }
    </style>
</head>
<body>

    <!-- Navbar Superior Unificada -->
    <?php include __DIR__ . '/../inc/topbar.php'; ?>

    <?php $pesoPrioridad = ['Baja' => 1, 'Media' => 2, 'Alta' => 3, 'Critica' => 4]; ?>

    <!-- Contenido Principal -->
    <div class="container pb-5">

        <!-- Pestañas de Navegación del Agente -->
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link active" href="/DeskFlow/agente/global">
                    <i class="fa-solid fa-earth-americas me-2"></i>Bandeja Global (Sin Asignar)
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/DeskFlow/agente/personal">
                    <i class="fa-solid fa-inbox me-2"></i>Mi Bandeja Personal
                </a>
            </li>
        </ul>

        <!-- Encabezado -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="fw-bold text-dark mb-0">Tickets Pendientes de Asignación</h2>
                <p class="text-muted small mb-0">Tomá un ticket de la lista para asignártelo y comenzar a trabajar (pasa a estado "En Proceso")</p>
            </div>
        </div>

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
                                <option value="fecha_asc">Más antiguos primero</option>
                                <option value="fecha_desc">Más recientes primero</option>
                                <option value="prio_desc">Mayor prioridad primero</option>
                                <option value="prio_asc">Menor prioridad primero</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta con la Tabla de Tickets -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                
                <?php if (!empty($tickets_globales)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tablaGlobal">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="text-secondary small fw-bold"># ID</th>
                                    <th scope="col" class="text-secondary small fw-bold">Asunto / Título</th>
                                    <th scope="col" class="text-secondary small fw-bold">Prioridad</th>
                                    <th scope="col" class="text-secondary small fw-bold">Estado</th>
                                    <th scope="col" class="text-secondary small fw-bold">Fecha de Creación</th>
                                    <th scope="col" class="text-end text-secondary small fw-bold">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tickets_globales as $ticket): ?>
                                    <tr class="fila-item"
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
                                            <span class="badge bg-success rounded-pill px-3">
                                                <?= htmlspecialchars($ticket->estado) ?>
                                            </span>
                                        </td>
                                        <td class="text-muted small">
                                            <?= date('d/m/Y H:i', strtotime($ticket->fecha_creacion)) ?>
                                        </td>
                                        <td class="text-end">
                                            <a href="/DeskFlow/agente/tomar/<?= $ticket->id ?>" class="btn btn-sm btn-success fw-semibold shadow-sm px-3">
                                                <i class="fa-solid fa-hand-holding-hand me-1"></i>Tomar Ticket
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <!-- Estado vacío -->
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="fa-solid fa-check-double text-success" style="font-size: 3.5rem; opacity: 0.5;"></i>
                        </div>
                        <h5 class="fw-bold text-secondary">¡Bandeja Global al día!</h5>
                        <p class="text-muted small mb-0">No hay tickets pendientes de asignación en este momento.</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>

    </div>

    <!-- MODAL DE ÉXITO (Ticket Tomado) -->
    <div class="modal fade" id="modalTicketTomado" tabindex="-1" aria-labelledby="modalTicketTomadoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-body text-center p-4">
                    <div class="mb-3 text-success">
                        <i class="fa-solid fa-circle-check" style="font-size: 3.5rem;"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-2" id="modalTicketTomadoLabel">¡Ticket Asignado con Éxito!</h4>
                    <p class="text-secondary small mb-4">El caso ha sido trasladado correctamente a tu Bandeja Personal en estado "En Proceso".</p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Seguir en Global</button>
                        <a href="/DeskFlow/agente/personal" class="btn btn-success btn-sm px-4">Ir a mi Bandeja Personal</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('tomado') === 'exito') {
                const myModal = new bootstrap.Modal(document.getElementById('modalTicketTomado'));
                myModal.show();
            }

            const inputTexto = document.getElementById('filtroTexto');
            const selectPrio = document.getElementById('filtroPrioridad');
            const selectOrden = document.getElementById('ordenarPor');
            const tbody = document.querySelector('#tablaGlobal tbody');

            if (tbody) {
                function filtrarYOrdenar() {
                    const texto = inputTexto.value.toLowerCase().trim();
                    const prio = selectPrio.value;
                    const orden = selectOrden.value;
                    const filas = Array.from(tbody.querySelectorAll('.fila-item'));

                    filas.forEach(f => {
                        const okTexto = f.dataset.texto.includes(texto);
                        const okPrio = (prio === '' || f.dataset.prioridad === prio);
                        f.style.display = (okTexto && okPrio) ? '' : 'none';
                    });

                    filas.sort((a, b) => {
                        if (orden === 'fecha_asc')  return Number(a.dataset.fecha) - Number(b.dataset.fecha);
                        if (orden === 'fecha_desc') return Number(b.dataset.fecha) - Number(a.dataset.fecha);
                        if (orden === 'prio_desc')  return Number(b.dataset.peso) - Number(a.dataset.peso);
                        if (orden === 'prio_asc')   return Number(a.dataset.peso) - Number(b.dataset.peso);
                        return 0;
                    });

                    filas.forEach(f => tbody.appendChild(f));
                }

                inputTexto.addEventListener('input', filtrarYOrdenar);
                selectPrio.addEventListener('change', filtrarYOrdenar);
                selectOrden.addEventListener('change', filtrarYOrdenar);
            }
        });
    </script>
</body>
</html>