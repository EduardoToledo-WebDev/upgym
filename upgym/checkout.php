<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$fecha = date('Y-m-d');

// Buscar el check-in pendiente más reciente
$stmt = $conn->prepare("SELECT * FROM check_ins WHERE user_id = ? AND check_out_time IS NULL ORDER BY check_in_time DESC LIMIT 1");
$stmt->execute([$user_id]);

if ($stmt->rowCount() == 0) {
    $_SESSION['flash_message'] = "⚠️ No tienes un check-in pendiente o ya hiciste check-out.";
    $_SESSION['flash_type'] = "error";
    header("Location: home.php");
    exit();
}

$row = $stmt->fetch();
$check_in_time = strtotime($row['check_in_time']);
$check_out_time = time();
$duracion = round(($check_out_time - $check_in_time) / 60);

// Registrar el check-out
$stmt = $conn->prepare("UPDATE check_ins SET check_out_time = ?, duration_minutes = ? WHERE id = ?");
$stmt->execute([date('Y-m-d H:i:s', $check_out_time), $duracion, $row['id']]);

// Validar racha si la duración fue mayor o igual a 30 minutos
if ($duracion >= 1) {
    $stmt = $conn->prepare("SELECT * FROM rachas WHERE user_id = ?");
    $stmt->execute([$user_id]);

    if ($stmt->rowCount() == 0) {
        // Primera vez creando racha
        $stmt = $conn->prepare("INSERT INTO rachas (user_id, dias_racha, ultima_fecha) VALUES (?, 1, ?)");
        $stmt->execute([$user_id, $fecha]);
        $_SESSION['flash_message'] = "✅ ¡Check-out exitoso y racha iniciada!";
        $_SESSION['flash_type'] = "success";
    } else {
        $racha = $stmt->fetch();

        if ($racha['ultima_fecha'] != $fecha) {
            // Aumentar racha si aún no se ha hecho hoy
            $stmt = $conn->prepare("UPDATE rachas SET dias_racha = dias_racha + 1, ultima_fecha = ? WHERE user_id = ?");
            $stmt->execute([$fecha, $user_id]);
            $_SESSION['flash_message'] = "✅ ¡Check-out exitoso y racha aumentada!";
            $_SESSION['flash_type'] = "success";
        } else {
            $_SESSION['flash_message'] = "✅ Check-out exitoso. Ya habías aumentado tu racha hoy.";
            $_SESSION['flash_type'] = "success";
        }
    }
} else {
    $_SESSION['flash_message'] = "✅ Check-out registrado, pero el tiempo fue menor a 30 minutos.";
    $_SESSION['flash_type'] = "error";
}

header("Location: home.php");
exit();
