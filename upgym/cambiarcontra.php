<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Favor de iniciar sesión");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $password_actual = $_POST['password_actual'] ?? '';
    $nueva_password = $_POST['nueva_password'] ?? '';
    $confirmar_password = $_POST['confirmar_password'] ?? '';

    if (empty($password_actual) || empty($nueva_password) || empty($confirmar_password)) {
        $error = "Todos los campos son obligatorios.";
    } elseif ($nueva_password !== $confirmar_password) {
        $error = "Las nuevas contraseñas no coinciden.";
    } else {
        $stmt = $conn->prepare("SELECT contraseña FROM usuarios WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();

        if ($user && password_verify($password_actual, $user['contraseña'])) {
            $hashed = password_hash($nueva_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE usuarios SET contraseña = ? WHERE id = ?");
            $stmt->execute([$hashed, $user_id]);
            $success = "Contraseña actualizada exitosamente.";
        } else {
            $error = "La contraseña actual es incorrecta.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cambiar Contraseña</title>
  <link rel="stylesheet" href="./css/styles2.css">
  <style>
    .form-container {
      max-width: 400px;
      margin: 50px auto;
      padding: 20px;
      background-color: #f9f9f9;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-family: 'Poppins', sans-serif;
    }
    input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    button {
      width: 100%;
      padding: 10px;
      background-color: #0051ff;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .error { color: red; }
    .success { color: green; }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Cambiar Contraseña</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>
    <form method="post">
      <label>Contraseña Actual</label>
      <input type="password" name="password_actual" required>

      <label>Nueva Contraseña</label>
      <input type="password" name="nueva_password" required>

      <label>Confirmar Nueva Contraseña</label>
      <input type="password" name="confirmar_password" required>

      <button type="submit">Actualizar</button>
    </form>
  </div>
</body>
</html>
