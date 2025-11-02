<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Favor de iniciar sesión");
    exit();
}

$user_id = $_SESSION['user_id'];

// Obtener la información del usuario
$stmt = $conn->prepare("SELECT nombre, email FROM usuarios WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    echo "Usuario no encontrado.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mi Cuenta - UPGYM</title>
  <link rel="stylesheet" href="./css/stylesCuenta.css" />

</head>
<body>
  <div class="cuenta-container">

    <!-- Logo -->
    <img src="img/upgym_logo_lateral.png" alt="UPGYM" class="logo">

    <!-- Regresar -->
    <div class="volver">
      <a href="home.php">&lt;&lt; Inicio</a>
    </div>

    <!-- Icono Usuario -->
    <img src="img/icono_usuario.png" alt="Usuario" class="icono-usuario">

    <!-- Email -->
    <label for="email">EMAIL:</label>
    <input type="text" id="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>

    <!-- Contraseña -->
    <label for="password">CONTRASEÑA:</label>
    <div style="position: relative;">
      <input type="password" value="********" id="password" readonly>
    </div>

    <!-- Cambiar contraseña -->
    <a href="cambiarcontra.php" class="btncontra">Cambiar contraseña</a>

    <!-- Cerrar sesión -->
    <form action="logout.php" method="post">
      <button type="submit" class="btn">Cerrar Sesión</button>
    </form>

    <!-- Eliminar cuenta -->
    <form action="eliminarcuenta.php" method="post" onsubmit="return confirm('¿Estás seguro de que deseas eliminar tu cuenta? Esta acción es irreversible.');">
      <button type="submit" class="btn btn-rojo">Eliminar Cuenta</button>
    </form>

  </div>
</body>
</html>
