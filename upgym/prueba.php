<?php 
// Extender duración de la sesión
ini_set('session.gc_maxlifetime', 3600); 
session_set_cookie_params(3600);
session_start();

include "conexion.php";

// Verificación de sesión
if (!isset($_SESSION['email']) || !isset($_SESSION['user_id'])) {
    $errorM = "Favor de iniciar sesión!";
    header("Location: login.php?error=$errorM");
    exit();
}

$user_id = $_SESSION['user_id'];
$hoy = date('Y-m-d');
$ayer = date('Y-m-d', strtotime('-1 day'));

// Verificar si la racha debe reiniciarse
$stmt = $conn->prepare("SELECT * FROM rachas WHERE user_id = ?");
$stmt->execute([$user_id]);

if ($stmt->rowCount() > 0) {
    $racha = $stmt->fetch();

    if ($racha['ultima_fecha'] != $ayer && $racha['ultima_fecha'] != $hoy) {
        $stmt = $conn->prepare("UPDATE rachas SET dias_racha = 0, ultima_fecha = ? WHERE user_id = ?");
        $stmt->execute([$hoy, $user_id]);
    }
}

// Obtener racha actual
$stmt = $conn->prepare("SELECT dias_racha FROM rachas WHERE user_id = ?");
$stmt->execute([$user_id]);
$diasRacha = $stmt->fetchColumn();
?>