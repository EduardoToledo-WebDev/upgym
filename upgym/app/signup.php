<?php 

function validate_input($data){
    $data = trim($data);
    $data = stripcslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}


if (isset($_POST['first_name'])&& 
    isset($_POST['email'])     &&
    isset($_POST['password'])  &&
    isset($_POST['confirm_password'])) {

	include "../conexion.php";

	$first_name = validate_input($_POST['first_name']);
	$email = validate_input($_POST['email']);
	$password = validate_input($_POST['password']);
	$confirm_password = validate_input($_POST['confirm_password']);

	if (empty($first_name)) {
		$errorM = "Se requiere un nombre de usuario";
		header("Location: ../signup.php?error=$errorM");
	}else if (empty($email)) {
		$errorM = "Se requiere un Email";
		header("Location: ../signup.php?error=$errorM");
	}else if (empty($password)) {
		$errorM = "Se requiere una contraseña";
		header("Location: ../signup.php?error=$errorM");
	}else if (empty($confirm_password)) {
		$errorM = "Favor de confirmar la contraseña";
		header("Location: ../signup.php?error=$errorM");
	}else if ($password != $confirm_password) {
		$errorM = "Las contraseñas no coinciden";
		header("Location: ../signup.php?error=$errorM");
	}else {
		// check if email is already in database
        $sql = "SELECT * FROM usuarios WHERE email=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
        	$errorM = "Este email esta asociado con otra cuenta";
		    header("Location: ../signup.php?error=$errorM");
        }else {
        	// hashing the password
        	$password = password_hash($password, PASSWORD_DEFAULT);

        	$sql = "INSERT INTO usuarios (nombre, email, contraseña) VALUES (?,?,?)";
	        $stmt = $conn->prepare($sql);
	        $stmt->execute([$first_name, $email, $password]);

	        $successM = "Registrado correctamente!";
		    header("Location: ../signup.php?success=$successM");
	    }
	}
}else {
	header("Location: ../signup.php");
}