<?php
session_start();
require_once "conecta.php";
$link = conecta();

// Logica principal
$username = $apellido = $email = $password = "";
$username_err = $apellido_err = $email_err = $password_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validar nombre de usuario
    if (empty(trim($_POST["username"]))) {
        $username_err = "<h2>Por favor, ingrese un nombre.</h2><br>";
        echo $username_err;
    } else {
        $username = trim($_POST["username"]);
    }

    // Validar apellido
    if (empty(trim($_POST["apellido"]))) {
        $apellido_err = "<h2>Por favor, ingrese un apellido.</h2><br>";
        echo $apellido_err;
    } else {
        $apellido = trim($_POST["apellido"]);
    }

    // Validar email
    if (empty(trim($_POST["email"]))) {
        $email_err = "<h2>Por favor, ingrese un correo.</h2><br>";
        echo $email_err;
    } else {
        $email = trim($_POST["email"]);

        $sql = "SELECT id FROM empleados WHERE correo = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    $email_err = "<h2>Este correo ya está en uso.</h2><br>";
                    echo $email_err;
                }
            }
            mysqli_stmt_close($stmt);
        }
    }

    // Validar contraseña
    if (empty(trim($_POST["password"]))) {
        $password_err = "<h2>Por favor, ingrese una contraseña.</h2><br>";
        echo $password_err;
    } elseif (strlen(trim($_POST["password"])) < 4) {
        $password_err = "<h2>La contraseña debe tener al menos 4 caracteres.</h2><br>";
        echo $password_err;
    } else {
        $password = trim($_POST["password"]);
    }

    // Si no hay errores, insertar en la base de datos
    if (empty($username_err) && empty($apellido_err) && empty($email_err) && empty($password_err)) {

        $sql = "INSERT INTO empleados (nombre, apellidos, correo, pass, rol) VALUES (?, ?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssssi", $param_nombre, $param_apellido, $param_email, $param_password, $param_rol);

            $param_nombre = $username;
            $param_apellido = $apellido;
            $param_email = $email;
            $param_password = md5($password);  
            $param_rol = 0;

            if (mysqli_stmt_execute($stmt)) {
                echo "";

                // Configurar variables de sesión
                $_SESSION["user"] = $param_nombre;
                $_SESSION["loggedin"] = true;
                $_SESSION["email"] = $param_email;
                $_SESSION["privilegio"] = $param_rol;
                $_SESSION["imagen"] = "./imagenes/user.png";

                exit;
            } else {
                echo "<h2>Error al registrar el usuario.</h2><br>";
            }

            mysqli_stmt_close($stmt);
        }
    }

    mysqli_close($link);
}
?>
