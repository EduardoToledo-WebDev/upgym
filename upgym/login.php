<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login - UPGYM</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./css/login.css">
</head>
<body>
  <div class="login-container">

    <!-- LOGO -->
    <img src="img/upgym_logo_lateral.png" alt="Logo UPGYM" class="logo-login">

    <!-- Mensaje de error si existe -->
    <?php if (isset($_GET['error'])): ?>
      <p class="error-msg"><?= htmlspecialchars($_GET['error']) ?></p>
    <?php endif; ?>

    <!-- FORMULARIO -->
    <form action="app/login.php" method="POST">
      <!-- EMAIL -->
      <label for="email">EMAIL:</label>
      <input type="text" id="email" name="email" required>

      <!-- CONTRASEÑA -->
      <label for="password">CONTRASEÑA:</label>
      <div class="password-container">
        <input type="password" id="password" name="password" required>
        <span class="toggle-password" id="togglePassword">👁️</span>
      </div>

      <!-- BOTONES -->
      <div class="botones-login">
        <button type="submit" class="btn-login">Entrar</button>
        <a href="signup.php" class="btn-register">Registrarse</a>
      </div>
    </form>
    <a style="text-decoration: none;" href="index.php"><--volver</a>
  </div>

  <!-- Script para mostrar/ocultar contraseña -->
  <script>
    const togglePassword = document.getElementById("togglePassword");
    const passwordInput = document.getElementById("password");

    togglePassword.addEventListener("click", () => {
      const isPassword = passwordInput.type === "password";
      passwordInput.type = isPassword ? "text" : "password";
      togglePassword.textContent = isPassword ? "🙈" : "👁️";
    });
  </script>
</body>
</html>
