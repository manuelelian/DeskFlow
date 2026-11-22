<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Ticket #<?= htmlspecialchars($ticket->id) ?> - DeskFlow</title>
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
        .chat-box {
            max-height: 450px;
            overflow-y: auto;
            background-color: #f1f5f9;
        }
        .message-bubble {
            max-width: 75%;
            border-radius: 1rem;
            padding: 0.75rem 1rem;
        }
    </style>
</head>
<body>

    <!-- Navbar Superior Unificada -->
    <?php include __DIR__ . '/../inc/topbar.php'; ?>

    <!-- Contenido Principal -->
    <div class="container pb-5">
        
        <!-- Botón Volver y Acciones de Cabecera -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="/DeskFlow/cliente" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i>Volver a mis solicitudes
            </a>

            <?php if ($ticket->estado !== 'Cerrado'): ?>
                <button type="button" class="btn btn-success btn-sm fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalResolverCliente">
                    <i class="fa-solid fa-check-circle me-1"></i>Marcar como Resuelto
                </button>
            <?php else: ?>
                <span class="badge bg-secondary px-3 py-2 fs-6">
                    <i class="fa-solid fa-lock me-1"></i>Ticket Cerrado (Solo Lectura)
                </span>
            <?php endif; ?>
        </div>

        <!-- Alertas de Error -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger shadow-sm border-0 rounded-3 mb-4" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Columna Izquierda: Detalles del Ticket -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-dark mb-3">
                            <i class="fa-solid fa-circle-info text-primary me-2"></i>Información del Caso
                        </h5>
                        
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

                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Estado Actual:</span>
                            <?php
                                $badgeEstado = 'bg-secondary';
                                if ($ticket->estado === 'Abierto') $badgeEstado = 'bg-success';
                                elseif ($ticket->estado === 'En Proceso') $badgeEstado = 'bg-warning text-dark';
                                elseif ($ticket->estado === 'Cerrado') $badgeEstado = 'bg-secondary';
                            ?>
                            <span class="badge <?= $badgeEstado ?>"><?= htmlspecialchars($ticket->estado) ?></span>
                        </div>

                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Prioridad:</span>
                            <?php
                                $badgePrioridad = 'bg-secondary';
                                if ($ticket->prioridad === 'Baja') $badgePrioridad = 'bg-info text-dark';
                                elseif ($ticket->prioridad === 'Media') $badgePrioridad = 'bg-primary';
                                elseif ($ticket->prioridad === 'Alta') $badgePrioridad = 'bg-warning text-dark';
                                elseif ($ticket->prioridad === 'Critica') $badgePrioridad = 'bg-danger';
                            ?>
                            <span class="badge <?= $badgePrioridad ?>"><?= htmlspecialchars($ticket->prioridad) ?></span>
                        </div>

                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Categoría:</span>
                            <span class="badge bg-light text-dark border">
                                <i class="fa-solid fa-tag text-secondary me-1"></i><?= htmlspecialchars($ticket->categoria_nombre ?? 'General') ?>
                            </span>
                        </div>

                        <div class="mb-2 d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Agente Asignado:</span>
                            <?php if (!empty($ticket->id_agente)): ?>
                                <span class="small fw-semibold text-dark">
                                    <i class="fa-solid fa-headset text-info me-1"></i><?= htmlspecialchars($ticket->agente_nombre . ' ' . $ticket->agente_apellido) ?>
                                </span>
                            <?php else: ?>
                                <span class="small fst-italic text-muted">Pendiente de asignación</span>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Fecha Creación:</span>
                            <span class="small text-secondary"><?= date('d/m/Y H:i', strtotime($ticket->fecha_creacion)) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha: Hilo de Conversación (Chat) -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white py-3 px-4 border-0">
                        <h5 class="fw-bold text-dark mb-0"><i class="fa-regular fa-comments me-2 text-primary"></i>Historial de Mensajes</h5>
                    </div>
                    
                    <!-- Contenedor del Chat -->
                    <div class="card-body chat-box p-4 rounded-3 m-3">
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
                                        $nombreAutor = trim(($msj->nombre ?? '') . ' ' . ($msj->apellido ?? ''));
                                        $tieneTexto  = !empty(trim($msj->contenido));
                                    ?>
                                    <div class="d-flex flex-column mb-3 <?= $esMio ? 'align-items-end' : 'align-items-start' ?>">
                                        <div class="small text-muted mb-1">
                                            <?php if ($esMio): ?>
                                                <i class="fa-solid fa-user me-1 text-primary"></i><strong><?= htmlspecialchars($nombreAutor) ?> (Vos)</strong>
                                            <?php else: ?>
                                                <i class="fa-solid fa-headset me-1 text-info"></i><strong class="text-dark"><?= htmlspecialchars($nombreAutor ?: 'Soporte') ?></strong> <span class="badge bg-info bg-opacity-10 text-info-emphasis border border-info" style="font-size: 0.68rem;">Agente</span>
                                            <?php endif; ?>
                                            • <span style="font-size: 0.75rem;"><?= date('d/m/Y H:i', strtotime($msj->fecha_envio)) ?></span>
                                        </div>
                                        <div class="message-bubble <?= $esMio ? 'bg-primary text-white' : 'bg-white border text-dark shadow-sm' ?>">
                                            <?php if ($tieneTexto): ?>
                                                <div><?= nl2br(htmlspecialchars($msj->contenido)) ?></div>
                                            <?php endif; ?>

                                            <?php if (!empty($archivosPorMensaje[$msj->id])): ?>
                                                <div class="<?= $tieneTexto ? 'mt-2 pt-2 border-top ' . ($esMio ? 'border-light border-opacity-25' : 'border-secondary border-opacity-25') : '' ?>">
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
                            <div class="text-center py-4 text-muted small">
                                No hay mensajes en este hilo todavía. Escribí tu consulta abajo.
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Formulario de Respuesta (Solo si el ticket NO está cerrado - RN03) -->
                    <div class="card-footer bg-white p-4 border-0">
                        <?php if ($ticket->estado !== 'Cerrado'): ?>
                            <form action="/DeskFlow/cliente/ver/<?= htmlspecialchars($ticket->id) ?>" method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="contenido" class="form-label small fw-bold text-secondary">Escribir mensaje:</label>
                                    <textarea class="form-control" name="contenido" rows="3" placeholder="Escribí tu mensaje o adjuntá una imagen..."></textarea>
                                </div>
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <div class="input-group input-group-sm" style="max-width: 360px;">
                                        <span class="input-group-text bg-light text-secondary"><i class="fa-solid fa-paperclip"></i></span>
                                        <input type="file" name="adjunto" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.gif,.pdf,.txt,.doc,.docx">
                                    </div>
                                    <button type="submit" class="btn btn-primary fw-semibold px-4 shadow-sm">
                                        <i class="fa-solid fa-paper-plane me-1"></i>Enviar Mensaje
                                    </button>
                                </div>
                                <div class="form-text mt-1" style="font-size: 0.75rem;">Máx. 5MB (JPG, PNG, PDF, DOC, TXT)</div>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-secondary text-center small mb-0 py-3" role="alert">
                                <i class="fa-solid fa-lock me-2"></i>Este ticket se encuentra cerrado. Ya no se pueden enviar nuevos mensajes (RN03).
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- MODAL PARA QUE EL CLIENTE MARQUE EL TICKET COMO RESUELTO -->
    <?php if ($ticket->estado !== 'Cerrado'): ?>
    <div class="modal fade" id="modalResolverCliente" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form action="/DeskFlow/cliente/resolverTicket" method="POST">
                    <input type="hidden" name="id_ticket" value="<?= htmlspecialchars($ticket->id) ?>">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold text-dark">
                            <i class="fa-solid fa-circle-check text-success me-2"></i>Marcar Ticket como Resuelto
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        <p class="text-secondary small mb-3">
                            ¿Tu consulta o inconveniente ya fue solucionado? Dejá un breve comentario final para cerrar el caso:
                        </p>
                        <textarea name="mensaje_resolucion" class="form-control bg-light" rows="3" placeholder="Ej: ¡Muchas gracias, ya pude ingresar al sistema!" required></textarea>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light fw-medium" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success fw-semibold px-4">
                            <i class="fa-solid fa-check me-1"></i>Confirmar y Cerrar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>