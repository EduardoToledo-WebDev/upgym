<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro - UPGYM</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./css/login.css">
</head>
<body>
  <div class="login-container">

    <!-- LOGO -->
    <img src="img/upgym_logo_lateral.png" alt="Logo UPGYM" class="logo-login">

    <!-- Mensajes de error o éxito -->
    <?php if (isset($_GET['error'])): ?>
      <p class="error-msg"><?= htmlspecialchars($_GET['error']) ?></p>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
      <p class="success-msg"><?= htmlspecialchars($_GET['success']) ?></p>
    <?php endif; ?>

    <!-- FORMULARIO -->
    <form action="app/signup.php" method="POST">

      <!-- Nombre -->
      <label for="first_name">NOMBRE DE USUARIO:</label>
      <input type="text" id="first_name" name="first_name" required>

      <!-- Email -->
      <label for="email">EMAIL:</label>
      <input type="text" id="email" name="email" required>

      <!-- Contraseña -->
      <label for="password">CONTRASEÑA:</label>
      <div class="password-container">
        <input type="password" id="password" name="password" required>
        <span class="toggle-password" id="togglePassword1">👁️</span>
      </div>

      <!-- Confirmar contraseña -->
      <label for="confirm_password">CONFIRMAR CONTRASEÑA:</label>
      <div class="password-container">
        <input type="password" id="confirm_password" name="confirm_password" required>
        <span class="toggle-password" id="togglePassword2">👁️</span>
      </div>

      <!-- Botones -->
      <div class="botones-login">
        <button type="submit" class="btn-login">Registrarse</button>
        <a href="login.php" class="btn-register">Iniciar sesión</a>
      </div>
    </form>
     <a style="text-decoration: none;" href="index.php"><--volver</a>
  </div>

  <!-- Script para mostrar/ocultar contraseñas -->
  <script>
    function setupToggle(inputId, toggleId) {
      const input = document.getElementById(inputId);
      const toggle = document.getElementById(toggleId);
      toggle.addEventListener("click", () => {
        const type = input.type === "password" ? "text" : "password";
        input.type = type;
        toggle.textContent = type === "text" ? "🙈" : "👁️";
      });
    }

    setupToggle("password", "togglePassword1");
    setupToggle("confirm_password", "togglePassword2");
  </script>
</body>
</html>
