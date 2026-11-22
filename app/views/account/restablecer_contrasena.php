<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restablecer Contraseña - DeskFlow</title>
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
      <h2 class="fw-bold text-primary mb-2">DeskFlow</h2>
      <h5 class="fw-semibold text-dark mb-1">Verificar Token y Nueva Clave</h5>
      <p class="text-secondary small mb-0">Ingresá el código que enviamos a tu correo y definí tu nueva contraseña.</p>
    </div>

    <!-- Mensaje de Éxito de envío -->
    <?php if (!empty($exito_envio)): ?>
      <div class="alert alert-success d-flex align-items-center rounded-3 px-3 py-2 border-0 shadow-sm mb-3" role="alert">
        <i class="fa-solid fa-circle-check me-2 fs-6"></i>
        <div class="small fw-medium"><?= htmlspecialchars($exito_envio) ?></div>
      </div>
    <?php endif; ?>

    <!-- Mensaje de Error -->
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger d-flex align-items-center rounded-3 px-3 py-2 border-0 shadow-sm mb-3" role="alert">
        <i class="fa-solid fa-circle-exclamation me-2 fs-6"></i>
        <div class="small fw-medium"><?= htmlspecialchars($error) ?></div>
      </div>
    <?php endif; ?>

    <!-- Formulario de Token + Nueva Contraseña -->
    <form action="/DeskFlow/account/restablecer_contrasena" method="POST">

      <!-- Código Token recibido por Email -->
      <div class="mb-3">
        <label for="token" class="form-label small fw-bold text-secondary">CÓDIGO DE VERIFICACIÓN (TOKEN)</label>
        <div class="input-group">
          <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-shield-halved"></i></span>
          <input type="text" class="form-control bg-light fw-bold text-uppercase" name="token" id="token" 
                 placeholder="Ej: 4F8A9C2B" value="<?= htmlspecialchars($token ?? '') ?>" required autofocus>
        </div>
      </div>

      <!-- Nueva Contraseña -->
      <div class="mb-3">
        <label for="password" class="form-label small fw-bold text-secondary">NUEVA CONTRASEÑA</label>
        <div class="input-group">
          <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-lock"></i></span>
          <input type="password" class="form-control bg-light" name="password" id="password" 
                 placeholder="••••••••" required>
          <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password', this)">
            <i class="fa-regular fa-eye"></i>
          </button>
        </div>
        <div class="form-text text-muted" style="font-size: 0.75rem;">
          Mínimo 8 caracteres, 1 mayúscula, 1 número y 1 carácter especial.
        </div>
      </div>

      <!-- Confirmar Contraseña -->
      <div class="mb-3">
        <label for="confirm_password" class="form-label small fw-bold text-secondary">CONFIRMAR NUEVA CONTRASEÑA</label>
        <div class="input-group">
          <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-lock"></i></span>
          <input type="password" class="form-control bg-light" name="confirm_password" id="confirm_password" 
                 placeholder="Repetí la contraseña" required>
          <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirm_password', this)">
            <i class="fa-regular fa-eye"></i>
          </button>
        </div>
      </div>

      <!-- Feedback Dinámico de Contraseña -->
      <div class="mb-4" id="password-feedback" style="display: none;">
        <div class="progress mb-2" style="height: 6px;">
          <div id="strength-bar" class="progress-bar" role="progressbar" style="width: 0%;"></div>
        </div>
        <div class="text-start" style="font-size: 12px;">
          <span class="fw-bold">Requisitos de seguridad:</span>
          <ul class="mb-0 mt-1 list-unstyled text-muted">
            <li id="req-length"><i class="fa-solid fa-circle-xmark text-danger me-1"></i> Mínimo 8 caracteres</li>
            <li id="req-upper"><i class="fa-solid fa-circle-xmark text-danger me-1"></i> 1 letra mayúscula</li>
            <li id="req-number"><i class="fa-solid fa-circle-xmark text-danger me-1"></i> 1 número</li>
            <li id="req-special"><i class="fa-solid fa-circle-xmark text-danger me-1"></i> 1 carácter especial</li>
          </ul>
        </div>
      </div>

      <!-- Botón Guardar -->
      <button type="submit" class="btn btn-primary fw-semibold rounded-3 w-100 py-2">
        <i class="fa-solid fa-key me-2"></i>Guardar Nueva Contraseña
      </button>

    </form>

    <!-- Enlaces Volver -->
    <div class="d-flex flex-column align-items-center mt-4 text-center small gap-2">
      <a href="/DeskFlow/account/recuperar_contrasena" class="text-decoration-none text-secondary">
        ¿No recibiste el código? Solicitar otro
      </a>
      <a href="/DeskFlow/account/login" class="text-decoration-none text-primary fw-medium">
        <i class="fa-solid fa-arrow-left me-1"></i>Volver al Inicio de Sesión
      </a>
    </div>

  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- SCRIPT DE VALIDACIÓN DINÁMICA + OJITO -->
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

    document.addEventListener("DOMContentLoaded", function() {
      const passInput = document.getElementById('password');
      const feedbackBox = document.getElementById('password-feedback');
      const strengthBar = document.getElementById('strength-bar');

      const reqLength = document.getElementById('req-length');
      const reqUpper = document.getElementById('req-upper');
      const reqNumber = document.getElementById('req-number');
      const reqSpecial = document.getElementById('req-special');

      if (passInput) {
        passInput.addEventListener('input', function() {
          const val = this.value;
          feedbackBox.style.display = val.length > 0 ? 'block' : 'none';

          let score = 0;
          const checkIcon = '<i class="fa-solid fa-circle-check text-success me-1"></i>';
          const crossIcon = '<i class="fa-solid fa-circle-xmark text-danger me-1"></i>';

          if (val.length >= 8) { score++; reqLength.innerHTML = checkIcon + '<span class="text-muted text-decoration-line-through">Mínimo 8 caracteres</span>'; }
          else { reqLength.innerHTML = crossIcon + 'Mínimo 8 caracteres'; }

          if (/[A-Z]/.test(val)) { score++; reqUpper.innerHTML = checkIcon + '<span class="text-muted text-decoration-line-through">1 letra mayúscula</span>'; }
          else { reqUpper.innerHTML = crossIcon + '1 letra mayúscula'; }

          if (/[0-9]/.test(val)) { score++; reqNumber.innerHTML = checkIcon + '<span class="text-muted text-decoration-line-through">1 número</span>'; }
          else { reqNumber.innerHTML = crossIcon + '1 número'; }

          if (/[\W_]/.test(val)) { score++; reqSpecial.innerHTML = checkIcon + '<span class="text-muted text-decoration-line-through">1 carácter especial</span>'; }
          else { reqSpecial.innerHTML = crossIcon + '1 carácter especial'; }

          let percent = (score / 4) * 100;
          strengthBar.style.width = percent + '%';

          if (score <= 1) { strengthBar.className = 'progress-bar bg-danger'; }
          else if (score === 2 || score === 3) { strengthBar.className = 'progress-bar bg-warning'; }
          else if (score === 4) { strengthBar.className = 'progress-bar bg-success'; }
        });
      }
    });
  </script>
</body>
</html>