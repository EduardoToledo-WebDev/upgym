<?php 
session_start();

function validate_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if (isset($_POST['email']) && isset($_POST['password'])) {

    include "../conexion.php";

    $email = validate_input($_POST['email']);
    $password = validate_input($_POST['password']);

    if (empty($email)) {
        header("Location: ../login.php?error=Email is required");
        exit();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../login.php?error=Email inválido");
    exit();
    }

    if (empty($password)) {
        header("Location: ../login.php?error=Password is required");
        exit();
    }

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);

    if ($stmt->rowCount() === 1) {
        $user = $stmt->fetch();

        // Cambiado a 'nombre' en lugar de 'first_name'
        $nombre = $user['nombre'];
        $hash_password = $user['contraseña'];

        // Verifica si hay contraseña en la base de datos
        if ($hash_password === null) {
            header("Location: ../login.php?error=User not configured correctly");
            exit();
        }

        if (password_verify($password, $hash_password)) {
            $_SESSION['first_name'] = $nombre;
            $_SESSION['email'] = $user['email'];
            $_SESSION['user_id'] = $user['id'];
            header("Location: ../home.php");
            exit();
        }
    }

    // Si no se encontró el usuario o la contraseña no coincide
    header("Location: ../login.php?error=Contraseña o correo incorrectos");
    exit();

} else {
    header("Location: ../login.php");
    exit();
}
