<?php
// Extender duración de la sesión
ini_set('session.gc_maxlifetime', 3600); 
session_set_cookie_params(3600);
session_start();

if (isset($_SESSION['email']) && isset($_SESSION['user_id'])) {
    include "conexion.php";

    $user_id = $_SESSION['user_id'];
    $hoy = date('Y-m-d');
    $ayer = date('Y-m-d', strtotime('-1 day'));
    $umbral = 1; //  1 si estás haciendo pruebas

    // Verificar si ayer hubo un check-in válido (>= $umbral minutos)
    $stmtCheck = $conn->prepare("SELECT * FROM check_ins WHERE user_id = ? AND fecha = ? AND duration_minutes >= ?");
    $stmtCheck->execute([$user_id, $ayer, $umbral]);

    // Si NO hubo sesión válida AYER, revisar si se debe reiniciar la racha
    if ($stmtCheck->rowCount() == 0) {
        $stmtRacha = $conn->prepare("SELECT * FROM rachas WHERE user_id = ?");
        $stmtRacha->execute([$user_id]);

        if ($stmtRacha->rowCount() > 0) {
            $racha = $stmtRacha->fetch();

            if ($racha['ultima_fecha'] != $hoy) {
                $stmtReset = $conn->prepare("UPDATE rachas SET dias_racha = 0, ultima_fecha = ? WHERE user_id = ?");
                $stmtReset->execute([$hoy, $user_id]);
            }
        }
    }

    // Obtener racha actual para mostrarla
    $stmt = $conn->prepare("SELECT dias_racha FROM rachas WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $diasRacha = $stmt->fetchColumn();
} else {
    $errorM = "Favor de iniciar sesión!";
    header("Location: login.php?error=$errorM");
    exit();
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>UPGYM</title>
  <link rel="stylesheet" href="./css/stylesHome.css" />
</head>
<body>

<?php if (isset($_SESSION['flash_message'])): ?>
  <div class="flash-message <?= $_SESSION['flash_type'] ?>">
    <?= htmlspecialchars($_SESSION['flash_message']) ?>
  </div>
  <script>
    setTimeout(() => {
      const msg = document.querySelector('.flash-message');
      if (msg) msg.remove();
    }, 3000);
  </script>
  <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
<?php endif; ?>

<div class="container">
  <div class="top-bar">
    <img class="logo-img" src="./img/upgym_logo_lateral.png" alt="Logo UPGYM">
    <a href="cuenta.php"><img class="user-icon" src="./img/icono_usuario.png" alt="Usuario"></a>
  </div>

  <h2 class="bienvenida">
    BIENVENIDO,<br><span class="nombre"><?= htmlspecialchars($_SESSION['first_name']) ?></span>
  </h2>

  <div class="racha-card">
    <p class="racha-label">Días de<br>Racha</p>
    <p class="racha-num"><?= ($diasRacha !== false ? $diasRacha : 0); ?></p>
  </div>

  <h3 class="subtitulo">VAMOS A ENTRENAR ....</h3>

  <div class="botones">
    <a href="scanner.php?tipo=checkin" class="btn checkin">☑ Check-in</a>
    <a href="scanner.php?tipo=checkout" class="btn checkout">☑ Check-Out</a>
  </div>

  <p class="instruccion">
    Ve al gym y entrena durante 30 minutos para aumentar tu racha!
  </p>
</div>

</body>
</html>
