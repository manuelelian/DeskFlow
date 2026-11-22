<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervisión Ticket #<?= htmlspecialchars($ticket->id) ?> - DeskFlow</title>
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
        .chat-box {
            max-height: 540px;
            overflow-y: auto;
            background-color: #f1f5f9;
        }
        .message-card {
            border-radius: 0.75rem;
            transition: background-color 0.2s;
        }
    </style>
</head>
<body>

    <!-- Navbar Superior Unificada -->
    <?php include __DIR__ . '/../inc/topbar.php'; ?>

    <?php
        $ticketEliminado = !empty($ticket->fecha_eliminacion);
        $totalActivos = 0;
        $totalEliminados = 0;
        if (!empty($mensajes)) {
            foreach ($mensajes as $m) {
                if (!empty($m->fecha_eliminacion)) $totalEliminados++;
                else $totalActivos++;
            }
        }
    ?>

    <!-- Contenido Principal -->
    <div class="container pb-5">
        
        <!-- Cabecera y Botón Volver -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <a href="/DeskFlow/admin/tickets" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i>Volver a Supervisión Global
            </a>
            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary px-3 py-2">
                <i class="fa-solid fa-shield-halved me-1"></i>Modo Supervisión y Moderación
            </span>
        </div>

        <!-- Banner si el Ticket está Eliminado Lógicamente -->
        <?php if ($ticketEliminado): ?>
            <div class="alert alert-danger shadow-sm border-0 rounded-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fa-solid fa-trash-can me-2 fs-5"></i>
                    <div>
                        <strong>Ticket Eliminado (Borrado Lógico):</strong> Fue ocultado el <?= date('d/m/Y H:i', strtotime($ticket->fecha_eliminacion)) ?>. Solo los administradores pueden auditarlo.
                    </div>
                </div>
                <a href="/DeskFlow/admin/restaurarTicket/<?= $ticket->id ?>" class="btn btn-sm btn-success fw-semibold px-3">
                    <i class="fa-solid fa-rotate-left me-1"></i>Restaurar Ticket
                </a>
            </div>
        <?php endif; ?>

        <!-- Alertas de éxito -->
        <?php if (isset($_GET['moderado']) && $_GET['moderado'] === 'exito'): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4 d-flex align-items-center" role="alert">
                <i class="fa-solid fa-circle-check me-2 fs-5"></i>
                <div>El mensaje seleccionado fue moderado y eliminado lógicamente con su motivo registrado.</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['accion']) && $_GET['accion'] === 'estado'): ?>
            <div class="alert alert-info alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4 d-flex align-items-center" role="alert">
                <i class="fa-solid fa-arrows-rotate me-2 fs-5"></i>
                <div><strong>Estado actualizado:</strong> Se modificó el estado del ticket y quedó registrado en el historial.</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['accion']) && $_GET['accion'] === 'reasignado'): ?>
            <div class="alert alert-info alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4 d-flex align-items-center" role="alert">
                <i class="fa-solid fa-headset me-2 fs-5"></i>
                <div><strong>Agente asignado:</strong> Se actualizó el agente responsable y se notificó en el hilo de conversación.</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['accion']) && $_GET['accion'] === 'prioridad'): ?>
            <div class="alert alert-info alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4 d-flex align-items-center" role="alert">
                <i class="fa-solid fa-bolt me-2 fs-5"></i>
                <div><strong>Prioridad actualizada:</strong> Se modificó el nivel de urgencia del ticket y quedó registrado en el historial.</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Columna Izquierda: Detalles del Ticket + Control Administrativo -->
            <div class="col-lg-4">
                
                <!-- Tarjeta 1: Detalles del Ticket -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold text-dark mb-0">
                                <i class="fa-solid fa-circle-info text-primary me-2"></i>Ticket #<?= htmlspecialchars($ticket->id) ?>
                            </h5>
                            <?php if ($ticket->estado === 'Abierto'): ?>
                                <span class="badge bg-success">Abierto</span>
                            <?php elseif ($ticket->estado === 'En Proceso'): ?>
                                <span class="badge bg-primary">En Proceso</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Cerrado</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-3">
                            <span class="text-muted small d-block">Asunto / Título</span>
                            <span class="fw-bold text-primary fs-5"><?= htmlspecialchars($ticket->titulo) ?></span>
                        </div>

                        <div class="mb-3">
                            <span class="text-muted small d-block mb-1">Descripción Inicial</span>
                            <p class="bg-light p-3 rounded-3 small text-secondary mb-0" style="white-space: pre-line;"><?= htmlspecialchars($ticket->descripcion) ?></p>

                            <?php if (!empty($archivosTicket)): ?>
                                <div class="mt-2 pt-2 border-top">
                                    <span class="text-muted d-block mb-1" style="font-size: 0.75rem;"><i class="fa-solid fa-paperclip me-1"></i>Adjunto inicial:</span>
                                    <?php foreach ($archivosTicket as $arch): ?>
                                        <a href="/DeskFlow/<?= htmlspecialchars($arch->ruta_archivo) ?>" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2 mb-1" style="font-size: 0.75rem;">
                                            <i class="fa-solid fa-file-arrow-down me-1"></i><?= htmlspecialchars($arch->nombre_original) ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <hr class="text-muted opacity-25">

                        <div class="mb-3">
                            <span class="text-muted small d-block mb-1">Cliente solicitante:</span>
                            <div class="fw-semibold text-dark small">
                                <i class="fa-solid fa-user text-primary me-1"></i>
                                <?= htmlspecialchars(($ticket->cliente_nombre ?? '') . ' ' . ($ticket->cliente_apellido ?? '')) ?>
                                <span class="text-muted fw-normal">(#<?= htmlspecialchars($ticket->id_cliente) ?>)</span>
                            </div>
                            <?php if (!empty($ticket->cliente_email)): ?>
                                <span class="text-muted" style="font-size: 0.78rem;">
                                    <i class="fa-regular fa-envelope me-1"></i><?= htmlspecialchars($ticket->cliente_email) ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Categoría:</span>
                            <span class="badge bg-light text-dark border">
                                <i class="fa-solid fa-tag text-secondary me-1"></i><?= htmlspecialchars($ticket->categoria_nombre ?? 'General') ?>
                            </span>
                        </div>

                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Prioridad:</span>
                            <?php
                                $badgePrioridad = 'bg-secondary';
                                if ($ticket->prioridad === 'Baja') $badgePrioridad = 'bg-success';
                                elseif ($ticket->prioridad === 'Media') $badgePrioridad = 'bg-info text-dark';
                                elseif ($ticket->prioridad === 'Alta') $badgePrioridad = 'bg-warning text-dark';
                                elseif ($ticket->prioridad === 'Critica') $badgePrioridad = 'bg-danger';
                            ?>
                            <span class="badge <?= $badgePrioridad ?>"><?= htmlspecialchars($ticket->prioridad) ?></span>
                        </div>

                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Agente Asignado:</span>
                            <span class="small fw-semibold text-dark">
                                <?php if (!empty($ticket->id_agente)): ?>
                                    <i class="fa-solid fa-headset text-info me-1"></i><?= htmlspecialchars(($ticket->agente_nombre ?? '') . ' ' . ($ticket->agente_apellido ?? '')) ?>
                                <?php else: ?>
                                    <span class="text-warning fst-italic">Sin asignar</span>
                                <?php endif; ?>
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Fecha Creación:</span>
                            <span class="small text-secondary"><?= date('d/m/Y H:i', strtotime($ticket->fecha_creacion)) ?></span>
                        </div>

                        <?php if (!empty($ticket->fecha_cierre)): ?>
                            <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                                <span class="text-muted small">Fecha Cierre:</span>
                                <span class="small text-secondary"><?= date('d/m/Y H:i', strtotime($ticket->fecha_cierre)) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tarjeta 2: Control Administrativo (Estado, Prioridad y Agente) -->
                <?php if (!$ticketEliminado): ?>
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-dark mb-3">
                            <i class="fa-solid fa-sliders text-primary me-2"></i>Control Administrativo
                        </h6>

                        <!-- Formulario Cambiar Estado -->
                        <form action="/DeskFlow/admin/cambiarEstadoTicket" method="POST" class="mb-4">
                            <input type="hidden" name="id_ticket" value="<?= htmlspecialchars($ticket->id) ?>">
                            <label class="form-label small text-muted fw-semibold mb-1">Cambiar Estado del Ticket</label>
                            <div class="input-group input-group-sm">
                                <select name="estado" class="form-select bg-light" required>
                                    <option value="Abierto" <?= $ticket->estado === 'Abierto' ? 'selected' : '' ?>>Abierto</option>
                                    <option value="En Proceso" <?= $ticket->estado === 'En Proceso' ? 'selected' : '' ?>>En Proceso</option>
                                    <option value="Cerrado" <?= $ticket->estado === 'Cerrado' ? 'selected' : '' ?>>Cerrado</option>
                                </select>
                                <button type="submit" class="btn btn-primary fw-semibold">
                                    Guardar
                                </button>
                            </div>
                        </form>

                        <!-- Formulario Cambiar Prioridad -->
                        <form action="/DeskFlow/admin/cambiarPrioridad" method="POST" class="mb-4">
                            <input type="hidden" name="id_ticket" value="<?= htmlspecialchars($ticket->id) ?>">
                            <label class="form-label small text-muted fw-semibold mb-1">Cambiar Prioridad</label>
                            <div class="input-group input-group-sm">
                                <select name="prioridad" class="form-select bg-light" required>
                                    <option value="Baja" <?= $ticket->prioridad === 'Baja' ? 'selected' : '' ?>>Baja</option>
                                    <option value="Media" <?= $ticket->prioridad === 'Media' ? 'selected' : '' ?>>Media</option>
                                    <option value="Alta" <?= $ticket->prioridad === 'Alta' ? 'selected' : '' ?>>Alta</option>
                                    <option value="Critica" <?= $ticket->prioridad === 'Critica' ? 'selected' : '' ?>>Crítica</option>
                                </select>
                                <button type="submit" class="btn btn-primary fw-semibold">
                                    Guardar
                                </button>
                            </div>
                        </form>

                        <!-- Formulario Asignar / Reasignar Agente -->
                        <form action="/DeskFlow/admin/reasignarTicket" method="POST">
                            <input type="hidden" name="id_ticket" value="<?= htmlspecialchars($ticket->id) ?>">
                            <label class="form-label small text-muted fw-semibold mb-1">Asignar / Cambiar Agente</label>
                            <div class="input-group input-group-sm">
                                <select name="id_agente" class="form-select bg-light" required>
                                    <option value="" disabled <?= empty($ticket->id_agente) ? 'selected' : '' ?>>Seleccionar agente...</option>
                                    <?php if (!empty($agentes)): ?>
                                        <?php foreach ($agentes as $ag): ?>
                                            <option value="<?= htmlspecialchars($ag->id) ?>" <?= ($ticket->id_agente == $ag->id) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($ag->nombre . ' ' . $ag->apellido) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <button type="submit" class="btn btn-outline-primary fw-semibold">
                                    <i class="fa-solid fa-user-check me-1"></i>Asignar
                                </button>
                            </div>
                            <div class="form-text" style="font-size: 0.75rem;">
                                Al asignar o cambiar el agente, se dejará un aviso automático en el chat.
                            </div>
                        </form>
                    </div>
                </div>
                <?php endif; ?>

            </div>

            <!-- Columna Derecha: Hilo de Conversación y Moderación -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white py-3 px-4 border-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h5 class="fw-bold text-dark mb-0">
                                <i class="fa-regular fa-comments me-2 text-primary"></i>Auditoría de Mensajes del Hilo
                            </h5>
                            <span class="text-muted small">
                                <?= $totalActivos ?> activo(s) • <?= $totalEliminados ?> eliminado(s)
                            </span>
                        </div>

                        <?php if ($totalEliminados > 0): ?>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" id="toggleEliminados" checked>
                                <label class="form-check-label small fw-medium text-danger" for="toggleEliminados">
                                    Ver mensajes eliminados
                                </label>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Contenedor de Mensajes -->
                    <div class="card-body chat-box p-4 rounded-3 m-3">
                        <?php if (!empty($mensajes)): ?>
                            <?php foreach ($mensajes as $msj): ?>
                                <?php 
                                    $esCliente   = (($msj->id_rol ?? 1) == 1);
                                    $esEliminado = !empty($msj->fecha_eliminacion);
                                    $esSistema   = (strpos($msj->contenido, '[SISTEMA]') === 0);
                                ?>

                                <?php if ($esSistema && !$esEliminado): ?>
                                    <div class="d-flex justify-content-center my-2">
                                        <div class="badge bg-warning bg-opacity-10 text-dark border border-warning px-3 py-2 rounded-pill shadow-sm fw-normal" style="font-size: 0.8rem;">
                                            <i class="fa-solid fa-share-nodes text-warning-emphasis me-1"></i>
                                            <?= htmlspecialchars(str_replace('[SISTEMA]', '', $msj->contenido)) ?>
                                            <span class="text-muted ms-1" style="font-size: 0.7rem;">(<?= date('d/m/Y H:i', strtotime($msj->fecha_envio)) ?>)</span>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="card border-0 shadow-sm mb-3 message-card <?= $esEliminado ? 'mensaje-eliminado border-start border-4 border-danger bg-danger bg-opacity-10' : ($esCliente ? 'border-start border-4 border-primary' : 'border-start border-4 border-info') ?>">
                                        <div class="card-body p-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <div>
                                                    <span class="fw-bold text-dark small">
                                                        <?= htmlspecialchars(($msj->nombre ?? 'Usuario') . ' ' . ($msj->apellido ?? '')) ?>
                                                    </span>
                                                    <?php if (($msj->id_rol ?? 0) == 1): ?>
                                                        <span class="badge bg-secondary bg-opacity-10 text-secondary ms-1" style="font-size: 0.7rem;">Cliente</span>
                                                    <?php elseif (($msj->id_rol ?? 0) == 2): ?>
                                                        <span class="badge bg-info bg-opacity-10 text-info-emphasis border border-info ms-1" style="font-size: 0.7rem;">Agente Soporte</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-primary ms-1" style="font-size: 0.7rem;">Admin</span>
                                                    <?php endif; ?>

                                                    <?php if ($esEliminado): ?>
                                                        <span class="badge bg-danger ms-1" style="font-size: 0.7rem;">
                                                            <i class="fa-solid fa-ban me-1"></i>Eliminado
                                                        </span>
                                                    <?php endif; ?>

                                                    <span class="text-muted ms-2" style="font-size: 0.75rem;">
                                                        <i class="fa-regular fa-clock me-1"></i><?= date('d/m/Y H:i', strtotime($msj->fecha_envio)) ?>
                                                    </span>
                                                </div>

                                                <?php if (!$esEliminado): ?>
                                                    <!-- Botón Moderar / Borrar Mensaje -->
                                                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" 
                                                            onclick="confirmarEliminarMensaje(<?= $msj->id ?>)" title="Borrar mensaje por moderación">
                                                        <i class="fa-solid fa-trash-can me-1"></i><span class="small">Moderar</span>
                                                    </button>
                                                <?php endif; ?>
                                            </div>

                                            <?php if ($esEliminado): ?>
                                                <!-- Bloque de Auditoría del Mensaje Eliminado -->
                                                <div class="alert alert-danger py-2 px-3 small mb-2 border-0">
                                                    <div><strong>Motivo de moderación:</strong> "<?= htmlspecialchars($msj->motivo_eliminacion ?? 'Sin motivo especificado') ?>"</div>
                                                    <div class="text-muted" style="font-size: 0.75rem;">
                                                        Moderado por: <?= htmlspecialchars(trim(($msj->admin_eliminador_nombre ?? 'Admin') . ' ' . ($msj->admin_eliminador_apellido ?? ''))) ?>
                                                        el <?= date('d/m/Y H:i', strtotime($msj->fecha_eliminacion)) ?>
                                                    </div>
                                                </div>
                                                <div class="small text-muted fst-italic p-2 bg-white bg-opacity-75 rounded border">
                                                    <span class="d-block fw-semibold mb-1" style="font-size: 0.72rem;">Contenido original (solo visible para Admin):</span>
                                                    <?= !empty(trim($msj->contenido)) ? nl2br(htmlspecialchars($msj->contenido)) : '(Mensaje sin texto / solo adjunto)' ?>
                                                </div>
                                            <?php else: ?>
                                                <?php if (!empty(trim($msj->contenido))): ?>
                                                    <div class="text-secondary small" style="white-space: pre-line;"><?= htmlspecialchars($msj->contenido) ?></div>
                                                <?php endif; ?>
                                            <?php endif; ?>

                                            <?php if (!empty($archivosPorMensaje[$msj->id])): ?>
                                                <div class="mt-2 pt-2 border-top">
                                                    <?php foreach ($archivosPorMensaje[$msj->id] as $arch): ?>
                                                        <div class="mt-1">
                                                            <?php if (strpos($arch->tipo_mime, 'image/') === 0): ?>
                                                                <a href="/DeskFlow/<?= htmlspecialchars($arch->ruta_archivo) ?>" target="_blank">
                                                                    <img src="/DeskFlow/<?= htmlspecialchars($arch->ruta_archivo) ?>" alt="<?= htmlspecialchars($arch->nombre_original) ?>" class="img-fluid rounded-3 mb-1 border" style="max-height: 140px; object-fit: cover;">
                                                                </a>
                                                            <?php endif; ?>
                                                            <div>
                                                                <a href="/DeskFlow/<?= htmlspecialchars($arch->ruta_archivo) ?>" target="_blank" class="text-decoration-none small text-primary fw-semibold" style="font-size: 0.78rem;">
                                                                    <i class="fa-solid fa-paperclip me-1"></i><?= htmlspecialchars($arch->nombre_original) ?>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-5 text-muted">
                                <i class="fa-regular fa-comment-dots fa-2x mb-2 opacity-50"></i>
                                <p class="small mb-0">No hay mensajes registrados en este ticket.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- MODAL DE MODERACIÓN DE MENSAJE CON MOTIVO -->
    <div class="modal fade" id="modalEliminarMensaje" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="/DeskFlow/admin/eliminarMensaje" method="POST">
                    <input type="hidden" name="id_mensaje" id="id_mensaje_moderar">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold text-danger">
                            <i class="fa-solid fa-comment-slash me-2"></i>Moderar / Eliminar Mensaje
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        <p class="text-muted small mb-3">
                            El contenido original dejará de ser visible para el cliente y el agente. En su lugar aparecerá un aviso con el motivo que escribas abajo.
                        </p>
                        <label for="motivo_eliminacion" class="form-label small fw-bold text-secondary">MOTIVO DE LA ELIMINACIÓN</label>
                        <textarea name="motivo_eliminacion" id="motivo_eliminacion" class="form-control bg-light" rows="3" placeholder="Ej: Por seguridad de los datos del usuario" required></textarea>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger px-4 fw-semibold">
                            <i class="fa-solid fa-trash-can me-1"></i>Confirmar Moderación
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmarEliminarMensaje(idMensaje) {
            document.getElementById('id_mensaje_moderar').value = idMensaje;
            document.getElementById('motivo_eliminacion').value = '';
            var modal = new bootstrap.Modal(document.getElementById('modalEliminarMensaje'));
            modal.show();
        }

        // Interruptor para mostrar / ocultar mensajes eliminados
        const toggleEliminados = document.getElementById('toggleEliminados');
        if (toggleEliminados) {
            toggleEliminados.addEventListener('change', function() {
                document.querySelectorAll('.mensaje-eliminado').forEach(el => {
                    el.style.display = this.checked ? '' : 'none';
                });
            });
        }
    </script>
</body>
</html>