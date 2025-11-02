<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Favor de iniciar sesión");
    exit();
}

$user_id = $_SESSION['user_id'];

// Eliminar registros relacionados (opcional según tus tablas)
$conn->prepare("DELETE FROM check_ins WHERE user_id = ?")->execute([$user_id]);
$conn->prepare("DELETE FROM rachas WHERE user_id = ?")->execute([$user_id]);

// Eliminar cuenta
$stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->execute([$user_id]);

// Cerrar sesión
session_destroy();

header("Location: login.php?mensaje=Cuenta eliminada exitosamente.");
exit();
