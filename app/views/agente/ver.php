<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Ticket #<?= htmlspecialchars($ticket->id) ?> - DeskFlow</title>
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
        .chat-container {
            max-height: 460px;
            overflow-y: auto;
            background-color: #f1f5f9;
        }
        .chat-bubble {
            max-width: 80%;
        }
    </style>
</head>
<body>

    <!-- Navbar Superior Unificada -->
    <?php include __DIR__ . '/../inc/topbar.php'; ?>

    <!-- Contenido Principal -->
    <div class="container pb-5">

        <!-- Migas de pan / Volver -->
        <div class="mb-3">
            <a href="/DeskFlow/agente/personal" class="text-decoration-none text-secondary small fw-medium">
                <i class="fa-solid fa-arrow-left me-1"></i> Volver a Mi Bandeja Personal
            </a>
        </div>

        <!-- Alertas de éxito de operaciones -->
        <?php if (isset($_GET['cerrado']) && $_GET['cerrado'] === 'exito'): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>
                <strong>¡Ticket Cerrado!</strong> El reclamo ha sido marcado como resuelto y pasó a modo de solo lectura.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['cambio']) && $_GET['cambio'] === 'prioridad'): ?>
            <div class="alert alert-info alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
                <i class="fa-solid fa-bolt me-2"></i>
                <strong>Prioridad actualizada:</strong> Se modificó el nivel de urgencia del ticket y se registró en el historial.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['cambio']) && $_GET['cambio'] === 'reabierto'): ?>
            <div class="alert alert-warning alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
                <i class="fa-solid fa-rotate-left me-2"></i>
                <strong>Ticket Reabierto:</strong> El ticket volvió al estado "En Proceso" y el chat está habilitado nuevamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Cabecera del Ticket con Botones de Estado -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h2 class="fw-bold text-dark mb-0">
                    Ticket #<?= htmlspecialchars($ticket->id) ?>: <?= htmlspecialchars($ticket->titulo) ?>
                </h2>
                <span class="text-muted small">
                    Abierto el <?= date('d/m/Y \a \l\a\s H:i', strtotime($ticket->fecha_creacion)) ?>
                </span>
            </div>

            <!-- Acciones de Cierre / Reapertura (RN03) -->
            <div class="d-flex align-items-center gap-2">
                <?php if ($ticket->estado !== 'Cerrado'): ?>
                    <button type="button" class="btn btn-success fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCerrarTicket">
                        <i class="fa-solid fa-check-double me-2"></i>Resolver y Cerrar Ticket
                    </button>
                <?php else: ?>
                    <span class="badge bg-secondary px-3 py-2 fs-6">
                        <i class="fa-solid fa-lock me-1"></i> Caso Cerrado
                    </span>
                    <button type="button" class="btn btn-warning btn-sm fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalReabrirTicket">
                        <i class="fa-solid fa-rotate-left me-1"></i>Reabrir Ticket
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="row g-4">
            <!-- Columna Izquierda: Detalles del Ticket + Herramientas del Agente -->
            <div class="col-lg-4">
                
                <!-- Tarjeta 1: Información del Caso -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-dark mb-3">
                            <i class="fa-solid fa-circle-info text-primary me-2"></i>Información del Caso
                        </h5>
                        
                        <div class="mb-3">
                            <span class="text-muted small d-block mb-1">Estado actual:</span>
                            <?php if ($ticket->estado === 'Abierto'): ?>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2">Abierto</span>
                            <?php elseif ($ticket->estado === 'En Proceso'): ?>
                                <span class="badge bg-warning bg-opacity-10 text-warning-emphasis border border-warning px-3 py-2">En Proceso</span>
                            <?php else: ?>
                                <span class="badge bg-secondary px-3 py-2">Cerrado</span>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <span class="text-muted small d-block mb-1">Prioridad:</span>
                            <?php if ($ticket->prioridad === 'Baja'): ?>
                                <span class="badge bg-info bg-opacity-10 text-info-emphasis border border-info px-2 py-1">Baja</span>
                            <?php elseif ($ticket->prioridad === 'Media'): ?>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary px-2 py-1">Media</span>
                            <?php elseif ($ticket->prioridad === 'Alta'): ?>
                                <span class="badge bg-warning text-dark px-2 py-1">Alta</span>
                            <?php elseif ($ticket->prioridad === 'Critica'): ?>
                                <span class="badge bg-danger px-2 py-1">Crítica</span>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <span class="text-muted small d-block mb-1">Cliente solicitante:</span>
                            <div class="fw-semibold text-dark small">
                                <i class="fa-solid fa-user text-primary me-1"></i>
                                <?= htmlspecialchars(($ticket->cliente_nombre ?? '') . ' ' . ($ticket->cliente_apellido ?? '')) ?>
                            </div>
                            <span class="text-muted" style="font-size: 0.78rem;">
                                <i class="fa-regular fa-envelope me-1"></i><?= htmlspecialchars($ticket->cliente_email ?? '') ?>
                            </span>
                        </div>

                        <div class="mb-3">
                            <span class="text-muted small d-block mb-1">Categoría:</span>
                            <span class="badge bg-light text-dark border">
                                <i class="fa-solid fa-tag text-secondary me-1"></i><?= htmlspecialchars($ticket->categoria_nombre ?? 'General') ?>
                            </span>
                        </div>

                        <div class="mb-3">
                            <span class="text-muted small d-block mb-1">Agente a cargo:</span>
                            <span class="fw-medium text-dark small">
                                <i class="fa-solid fa-headset text-info me-1"></i>
                                <?= !empty($ticket->id_agente) ? htmlspecialchars($ticket->agente_nombre . ' ' . $ticket->agente_apellido) : 'Sin asignar' ?>
                            </span>
                        </div>

                        <hr class="text-muted opacity-25">

                        <div class="mb-2">
                            <span class="text-muted small d-block mb-1">Descripción inicial del Cliente:</span>
                            <p class="text-dark small bg-light p-3 rounded-3 mb-0" style="white-space: pre-line;"><?= htmlspecialchars($ticket->descripcion) ?></p>
                            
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

                        <?php if (!empty($ticket->fecha_cierre)): ?>
                            <hr class="text-muted opacity-25">
                            <div>
                                <span class="text-muted small d-block mb-1">Fecha de cierre:</span>
                                <span class="text-secondary small fw-medium">
                                    <i class="fa-regular fa-calendar-check me-1"></i>
                                    <?= date('d/m/Y H:i', strtotime($ticket->fecha_cierre)) ?>
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tarjeta 2: Gestión Operativa (Prioridad y Derivación) -->
                <?php if ($ticket->estado !== 'Cerrado'): ?>
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-dark mb-3">
                            <i class="fa-solid fa-sliders text-primary me-2"></i>Gestión Operativa
                        </h6>

                        <!-- Formulario Cambiar Prioridad -->
                        <form action="/DeskFlow/agente/cambiarPrioridad" method="POST" class="mb-4">
                            <input type="hidden" name="id_ticket" value="<?= htmlspecialchars($ticket->id) ?>">
                            <label class="form-label small text-muted fw-semibold mb-1">Cambiar Prioridad</label>
                            <div class="input-group input-group-sm">
                                <select name="prioridad" class="form-select">
                                    <option value="Baja" <?= $ticket->prioridad === 'Baja' ? 'selected' : '' ?>>Baja</option>
                                    <option value="Media" <?= $ticket->prioridad === 'Media' ? 'selected' : '' ?>>Media</option>
                                    <option value="Alta" <?= $ticket->prioridad === 'Alta' ? 'selected' : '' ?>>Alta</option>
                                    <option value="Critica" <?= $ticket->prioridad === 'Critica' ? 'selected' : '' ?>>Crítica</option>
                                </select>
                                <button type="submit" class="btn btn-outline-primary fw-semibold">
                                    Guardar
                                </button>
                            </div>
                        </form>

                        <!-- Formulario Reasignar a otro Agente -->
                        <form action="/DeskFlow/agente/reasignarTicket" method="POST">
                            <input type="hidden" name="id_ticket" value="<?= htmlspecialchars($ticket->id) ?>">
                            <label class="form-label small text-muted fw-semibold mb-1">Derivar a otro Agente</label>
                            <div class="input-group input-group-sm">
                                <select name="id_agente" class="form-select" required>
                                    <option value="" disabled selected>Seleccionar colega...</option>
                                    <?php if (!empty($agentes)): ?>
                                        <?php foreach ($agentes as $ag): ?>
                                            <?php if ($ag->id != $_SESSION['USER']['id_usuario']): ?>
                                                <option value="<?= htmlspecialchars($ag->id) ?>">
                                                    <?= htmlspecialchars($ag->nombre . ' ' . $ag->apellido) ?>
                                                </option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <button type="submit" class="btn btn-outline-secondary fw-semibold">
                                    <i class="fa-solid fa-share me-1"></i>Derivar
                                </button>
                            </div>
                            <div class="form-text" style="font-size: 0.75rem;">
                                Al derivar el ticket, pasará a la bandeja personal del agente seleccionado.
                            </div>
                        </form>
                    </div>
                </div>
                <?php endif; ?>

            </div>

            <!-- Columna Derecha: Hilo de Conversación (Chat) -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 h-100 d-flex flex-column">
                    <div class="card-header bg-white border-bottom p-3 px-4 rounded-top-4">
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="fa-regular fa-comments text-primary me-2"></i>Hilo de Conversación con el Cliente
                        </h5>
                    </div>

                    <!-- Área de Mensajes -->
                    <div class="card-body p-4 chat-container d-flex flex-column gap-3">
                        <?php if (!empty($mensajes)): ?>
                            <?php foreach ($mensajes as $msj): ?>
                                <?php if (strpos($msj->contenido, '[SISTEMA]') === 0): ?>
                                    <!-- Aviso centrado de Derivación / Sistema -->
                                    <div class="d-flex justify-content-center my-2">
                                        <div class="badge bg-warning bg-opacity-10 text-dark border border-warning px-3 py-2 rounded-pill shadow-sm fw-normal" style="font-size: 0.8rem;">
                                            <i class="fa-solid fa-share-nodes text-warning-emphasis me-1"></i>
                                            <?= htmlspecialchars(str_replace('[SISTEMA]', '', $msj->contenido)) ?>
                                            <span class="text-muted ms-1" style="font-size: 0.7rem;">(<?= date('d/m/Y H:i', strtotime($msj->fecha_envio)) ?>)</span>
                                        </div>
                                    </div>
                                <?php elseif (!empty($msj->fecha_eliminacion)): ?>
                                    <!-- Aviso de Mensaje Moderado / Eliminado -->
                                    <div class="d-flex justify-content-center my-2">
                                        <div class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-2 rounded-pill fw-normal text-wrap" style="font-size: 0.8rem;">
                                            <i class="fa-solid fa-ban me-1"></i>
                                            Se eliminó este mensaje: <strong>"<?= htmlspecialchars($msj->motivo_eliminacion ?? 'Incumplimiento de normas') ?>"</strong>
                                            <span class="text-muted ms-1" style="font-size: 0.7rem;">(<?= date('d/m/Y H:i', strtotime($msj->fecha_envio)) ?>)</span>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <?php 
                                        $esMio       = ($msj->id_usuario == $_SESSION['USER']['id_usuario']); 
                                        $esCliente   = (($msj->id_rol ?? 1) == 1);
                                        $nombreAutor = trim(($msj->nombre ?? '') . ' ' . ($msj->apellido ?? ''));
                                        $tieneTexto  = !empty(trim($msj->contenido));
                                    ?>
                                    <div class="d-flex flex-column <?= $esMio ? 'align-items-end' : 'align-items-start' ?>">
                                        <div class="chat-bubble p-3 rounded-4 shadow-sm <?= $esMio ? 'bg-primary text-white' : ($esCliente ? 'bg-white border text-dark' : 'bg-info bg-opacity-10 border border-info text-dark') ?>">
                                            <div class="d-flex justify-content-between align-items-center mb-1 gap-3">
                                                <span class="fw-bold small <?= $esMio ? 'text-white' : ($esCliente ? 'text-primary' : 'text-info-emphasis') ?>">
                                                    <?php if ($esMio): ?>
                                                        <i class="fa-solid fa-headset me-1"></i><?= htmlspecialchars($nombreAutor) ?> (Vos)
                                                    <?php elseif ($esCliente): ?>
                                                        <i class="fa-solid fa-user me-1"></i><?= htmlspecialchars($nombreAutor ?: 'Cliente') ?> (Cliente)
                                                    <?php else: ?>
                                                        <i class="fa-solid fa-headset me-1"></i><?= htmlspecialchars($nombreAutor ?: 'Agente') ?> (Agente)
                                                    <?php endif; ?>
                                                </span>
                                                <span class="opacity-75" style="font-size: 0.75rem;">
                                                    <?= date('d/m/Y H:i', strtotime($msj->fecha_envio)) ?>
                                                </span>
                                            </div>

                                            <?php if ($tieneTexto): ?>
                                                <p class="mb-0 small" style="white-space: pre-line;"><?= htmlspecialchars($msj->contenido) ?></p>
                                            <?php endif; ?>

                                            <?php if (!empty($archivosPorMensaje[$msj->id])): ?>
                                                <div class="<?= $tieneTexto ? 'mt-2 pt-2 border-top ' . ($esMio ? 'border-light border-opacity-25' : 'border-secondary border-opacity-25') : 'mt-1' ?>">
                                                    <?php foreach ($archivosPorMensaje[$msj->id] as $arch): ?>
                                                        <div class="mt-1">
                                                            <?php if (strpos($arch->tipo_mime, 'image/') === 0): ?>
                                                                <a href="/DeskFlow/<?= htmlspecialchars($arch->ruta_archivo) ?>" target="_blank">
                                                                    <img src="/DeskFlow/<?= htmlspecialchars($arch->ruta_archivo) ?>" alt="<?= htmlspecialchars($arch->nombre_original) ?>" class="img-fluid rounded-3 mb-1 border" style="max-height: 180px; object-fit: cover;">
                                                                </a>
                                                            <?php endif; ?>
                                                            <div>
                                                                <a href="/DeskFlow/<?= htmlspecialchars($arch->ruta_archivo) ?>" target="_blank" class="text-decoration-none small <?= $esMio ? 'text-white fw-semibold' : 'text-primary fw-semibold' ?>" style="font-size: 0.78rem;">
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
                            <div class="text-center my-auto py-4">
                                <i class="fa-regular fa-comment-dots text-muted mb-2" style="font-size: 2.5rem; opacity: 0.5;"></i>
                                <p class="text-muted small mb-0">Todavía no hay respuestas en este ticket. ¡Escribile al cliente para iniciar el soporte!</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Pie de Tarjeta: Formulario de Respuesta (RN03) -->
                    <div class="card-footer bg-white border-top p-3 px-4 rounded-bottom-4">
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger py-2 small mb-2"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <?php if ($ticket->estado !== 'Cerrado'): ?>
                            <form action="/DeskFlow/agente/ver/<?= htmlspecialchars($ticket->id) ?>" method="POST" enctype="multipart/form-data">
                                <div class="input-group mb-2">
                                    <textarea name="contenido" class="form-control bg-light" rows="2" placeholder="Escribí tu respuesta técnica o adjuntá una imagen..."></textarea>
                                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                        <i class="fa-regular fa-paper-plane me-1"></i>Responder
                                    </button>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="input-group input-group-sm" style="max-width: 360px;">
                                        <span class="input-group-text bg-light text-secondary"><i class="fa-solid fa-paperclip"></i></span>
                                        <input type="file" name="adjunto" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.gif,.pdf,.txt,.doc,.docx">
                                    </div>
                                    <span class="text-muted" style="font-size: 0.75rem;">Máx. 5MB (JPG, PNG, PDF, DOC, TXT)</span>
                                </div>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-secondary mb-0 text-center py-2 small">
                                <i class="fa-solid fa-lock me-1"></i>
                                Este ticket se encuentra <strong>Cerrado</strong>. Si necesitás enviar nuevos mensajes, hacé clic en <strong>"Reabrir Ticket"</strong> arriba a la derecha.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Modal de Confirmación para Cerrar Ticket -->
    <?php if ($ticket->estado !== 'Cerrado'): ?>
    <div class="modal fade" id="modalCerrarTicket" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-triangle-exclamation text-warning me-2"></i>Confirmar Cierre de Ticket
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <p class="text-secondary mb-2">
                        ¿Estás seguro de que deseas dar por resuelto y cerrar el <strong>Ticket #<?= htmlspecialchars($ticket->id) ?></strong>?
                    </p>
                    <div class="p-3 bg-light rounded-3 small text-muted">
                        <i class="fa-solid fa-lock me-1"></i>
                        <strong>Atención (RN03):</strong> El ticket pasará a estado <strong>Cerrado</strong> (solo lectura).
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light fw-medium" data-bs-dismiss="modal">Cancelar</button>
                    <a href="/DeskFlow/agente/cerrar/<?= htmlspecialchars($ticket->id) ?>" class="btn btn-success fw-semibold px-4">
                        <i class="fa-solid fa-check me-1"></i>Sí, cerrar ticket
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Modal de Confirmación para Reabrir Ticket -->
    <?php if ($ticket->estado === 'Cerrado'): ?>
    <div class="modal fade" id="modalReabrirTicket" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fa-solid fa-rotate-left text-warning me-2"></i>Reabrir Ticket #<?= htmlspecialchars($ticket->id) ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <p class="text-secondary small mb-0">
                        ¿Deseás reabrir este caso? El ticket volverá al estado <strong>En Proceso</strong>, se limpiará la fecha de cierre y tanto vos como el cliente podrán volver a enviar mensajes.
                    </p>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light fw-medium" data-bs-dismiss="modal">Cancelar</button>
                    <form action="/DeskFlow/agente/reabrirTicket" method="POST" class="d-inline">
                        <input type="hidden" name="id_ticket" value="<?= htmlspecialchars($ticket->id) ?>">
                        <button type="submit" class="btn btn-warning fw-semibold px-4">
                            <i class="fa-solid fa-unlock me-1"></i>Sí, Reabrir
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>