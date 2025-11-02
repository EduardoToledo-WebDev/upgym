<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Escanear QR - UPGYM</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="./css/qr.css">
  <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>
<body>
  <div class="qr-container">
    <h2>ESCANEA EL QR DEL GYM:</h2>

    <div id="reader"></div>
    <div id="result" class="qr-result"></div>

    <a href="home.php" class="btn-cancelar">Cancelar</a>
  </div>

  <script>
    const resultDiv = document.getElementById('result');
    const tipo = new URLSearchParams(window.location.search).get("tipo");
    let alreadyScanned = false;

    function onScanSuccess(qrMessage) {
      if (alreadyScanned) return;
      alreadyScanned = true;

      if (!qrMessage.includes(tipo + ".php")) {
        resultDiv.innerHTML = `<span class="error">⚠️ QR inválido para ${tipo}</span>`;
        alreadyScanned = false; // permitir otro intento después de error
        return;
      }

      // Mensaje de espera opcional
      resultDiv.innerHTML = `<span class="success">Procesando ${tipo}...</span>`;

      setTimeout(() => {
        window.location.href = qrMessage;
      }, 500); // pequeña pausa para mostrar mensaje antes de redirigir
    }

    function onScanError(errorMessage) {
      // opcional: puedes mostrar errores del escáner aquí si deseas
    }

    const html5QrCode = new Html5Qrcode("reader");

    Html5Qrcode.getCameras().then(devices => {
      if (devices && devices.length) {
        html5QrCode.start(
          { facingMode: "environment" }, // usa cámara trasera
          {
            fps: 10,
            qrbox: { width: 250, height: 250 }
          },
          onScanSuccess,
          onScanError
        ).catch(err => {
          resultDiv.innerHTML = `<span class="error">❌ Error al iniciar cámara: ${err}</span>`;
        });
      } else {
        resultDiv.innerHTML = `<span class="error">❌ No se encontraron cámaras</span>`;
      }
    }).catch(err => {
      resultDiv.innerHTML = `<span class="error">❌ Acceso denegado: ${err}</span>`;
    });
  </script>
</body>
</html>
