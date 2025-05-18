<?php
require_once "conecta.php";
$link = conecta();

// INICIAR SESIÓN
session_start();

// Si ya está logueado, redirigir según su rol
// if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
//     redirigirSegunRol($_SESSION["privilegio"]);
//     exit;
// }

// Función para redirigir según el rol
// function redirigirSegunRol($rol) {
//     switch ($rol) {
//         case 0:
//             header("Location: ../../index.php");
//             break;
//         case 1:
//             header("Location: ../../administrador/empleados_lista.php");
//             break;
//         case 2:
//             header("Location: ../../administrador/empleados_lista.php");
//             break;
//         default:
//             header("Location:#");
//             exit;
//     }
// }

$email = $password = "";
$email_err = $password_err = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Validar email
    if (empty(trim($_POST["email"]))) {
        $email_err = "<h2>Por favor, ingrese el correo electrónico.</h2><br>";
        echo $email_err;
    } else {
        $email = trim($_POST["email"]);
    }

    // Validar contraseña
    if (empty(trim($_POST["password"]))) {
        $password_err = "<h2>Por favor, ingrese una contraseña.</h2><br>";
        echo $password_err;
    } else {
        $password = trim($_POST["password"]);
    }

    // Si no hay errores, proceder a validar las credenciales
    if (empty($email_err) && empty($password_err)) {

        $sql = "SELECT id, nombre, correo, pass, rol FROM empleados WHERE correo = ? AND eliminado = 0";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = $email;

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);

                if (mysqli_stmt_num_rows($stmt) === 1) {
                    mysqli_stmt_bind_result($stmt, $id, $nombre, $email_bd, $hashed_password, $rol);
                    if (mysqli_stmt_fetch($stmt)) {

                        // Comparar contraseña usando md5
                        if (md5($password) === $hashed_password) {

                            // Configurar variables de sesión
                            $_SESSION["user"] = $nombre;
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["email"] = $email_bd;
                            $_SESSION["privilegio"] = $rol;
                            $_SESSION["imagen"] = "./imagenes/user.png";

                            echo "";

                        } else {
                            $password_err = "<h2>La contraseña ingresada no es válida.</h2><br>";
                            echo $password_err;
                        }
                    }
                } else {
                    $email_err = "<h2>No se encontró ninguna cuenta con ese correo electrónico.</h2><br>";
                    echo $email_err;
                }
            } else {
                echo "<h2>Error al ejecutar la consulta.</h2><br>"; 
            }

            mysqli_stmt_close($stmt);
        } else {
            echo "<h2>¡Ups! Algo salió mal. Inténtalo más tarde.</h2><br>";
        }
    }

    // Cerrar conexión
    mysqli_close($link);
}
?>
