<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verificar Correo - DeskFlow</title>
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
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">

  <div class="card shadow-sm border-0 rounded-4 p-4" style="max-width: 440px; width: 100%;">
    
    <!-- Branding / Logo Header -->
    <div class="text-center mb-4">
      <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px;">
        <i class="fa-solid fa-envelope-circle-check fs-3"></i>
      </div>
      <h2 class="fw-bold text-primary mb-1">DeskFlow</h2>
      <h5 class="fw-semibold text-dark mb-1">Verificá tu Correo Electrónico</h5>
      <p class="text-secondary small mb-0">
        Ingresá el código de 8 caracteres que enviamos a tu casilla para activar tu cuenta.
      </p>
    </div>

    <!-- Mensaje de Éxito -->
    <?php if (!empty($exito)): ?>
      <div class="alert alert-success d-flex align-items-center rounded-3 px-3 py-2 border-0 shadow-sm mb-3" role="alert">
        <i class="fa-solid fa-circle-check me-2 fs-6"></i>
        <div class="small fw-medium"><?= htmlspecialchars($exito) ?></div>
      </div>
    <?php endif; ?>

    <!-- Mensaje de Error -->
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger d-flex align-items-center rounded-3 px-3 py-2 border-0 shadow-sm mb-3" role="alert">
        <i class="fa-solid fa-circle-exclamation me-2 fs-6"></i>
        <div class="small fw-medium"><?= htmlspecialchars($error) ?></div>
      </div>
    <?php endif; ?>

    <!-- Formulario de Verificación -->
    <form action="/DeskFlow/account/verificar_correo" method="POST" novalidate>

      <!-- Correo Electrónico -->
      <div class="mb-3">
        <label for="email" class="form-label small fw-bold text-secondary">CORREO ELECTRÓNICO</label>
        <div class="input-group">
          <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-envelope"></i></span>
          <input type="email" class="form-control bg-light" name="email" id="email"
                 placeholder="ejemplo@correo.com" value="<?= htmlspecialchars($email ?? '') ?>" required>
        </div>
      </div>

      <!-- Código de Verificación (Token) -->
      <div class="mb-4">
        <label for="token" class="form-label small fw-bold text-secondary">CÓDIGO DE VERIFICACIÓN (TOKEN)</label>
        <div class="input-group">
          <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-shield-halved"></i></span>
          <input type="text" class="form-control bg-light fw-bold text-uppercase font-monospace" name="token" id="token"
                 placeholder="Ej: 4F8A9C2B" maxlength="16" required autofocus>
        </div>
        <div class="form-text text-muted" style="font-size: 0.75rem;">
          Revisá tu bandeja de entrada o la carpeta de spam. El código vence en 30 minutos.
        </div>
      </div>

      <!-- Botón Confirmar -->
      <button type="submit" class="btn btn-primary fw-semibold rounded-3 w-100 py-2">
        <i class="fa-solid fa-check-double me-2"></i>Verificar y Activar Cuenta
      </button>

    </form>

    <!-- Reenviar Código -->
    <form action="/DeskFlow/account/reenviar_token_registro" method="POST" class="mt-3 text-center" id="formReenviar">
      <input type="hidden" name="email" id="email_reenvio" value="<?= htmlspecialchars($email ?? '') ?>">
      <button type="submit" class="btn btn-link btn-sm text-decoration-none text-secondary fw-medium p-0">
        <i class="fa-solid fa-paper-plane me-1"></i>¿No recibiste el código? Reenviar correo
      </button>
    </form>

    <!-- Enlaces Inferiores -->
    <div class="d-flex flex-column align-items-center mt-4 pt-3 border-top text-center small gap-2">
      <a href="/DeskFlow/account/registro" class="text-decoration-none text-secondary">
        ¿Te equivocaste de correo? Volver al registro
      </a>
      <a href="/DeskFlow/account/login" class="text-decoration-none text-primary fw-medium">
        <i class="fa-solid fa-arrow-left me-1"></i>Volver al Inicio de Sesión
      </a>
    </div>

  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Mantiene sincronizado el email en el formulario de reenvío por si el usuario lo edita
    const emailInput = document.getElementById('email');
    const emailReenvio = document.getElementById('email_reenvio');
    if (emailInput && emailReenvio) {
      emailInput.addEventListener('input', function() {
        emailReenvio.value = this.value.trim();
      });
    }
  </script>
</body>
</html>