<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash_message'] = "❌ No has iniciado sesión.";
    $_SESSION['flash_type'] = "error";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Verificar si ya hay un check-in pendiente sin check-out
$stmt = $conn->prepare("SELECT * FROM check_ins WHERE user_id = ? AND check_out_time IS NULL");
$stmt->execute([$user_id]);

if ($stmt->rowCount() > 0) {
    $_SESSION['flash_message'] = "⚠️ Ya tienes un check-in pendiente. Haz check-out antes de volver a hacer check-in.";
    $_SESSION['flash_type'] = "error";
    header("Location: home.php");
    exit();
}

// Registrar nuevo check-in
$check_in_time = date('Y-m-d H:i:s');
$fecha = date('Y-m-d');

$stmt = $conn->prepare("INSERT INTO check_ins (user_id, check_in_time, fecha) VALUES (?, ?, ?)");
$stmt->execute([$user_id, $check_in_time, $fecha]);

$_SESSION['flash_message'] = "✅ Check-in registrado correctamente.";
$_SESSION['flash_type'] = "success";
header("Location: home.php");
exit();
?>
