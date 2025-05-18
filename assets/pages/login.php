<?php
session_start();

if(isset($_SESSION['user'])) {
    header("Location: ../../administrador/bienvenida.php");
    exit();
} 

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/login_regist.css">
    <title>Administrador</title>
    <link rel="stylesheet" href="../css/menu_styles.css">
    <link rel="shortcut icon" href="../img/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="../../administrador/css/bg.css">
    <script src="../js/jquery.js"></script>
</head>
<body>

<?php include ('../views/side_menu.php')?>
    
    <!-- Background -->

	<div id="background"><canvas id="stars"></canvas></div>

    <!-- Inicio y Registro -->
    <div class="container-form sign-up">
        <div class="welcome-back" id="Ocult-welcome" >
            <div class="message">
                <h2>Bienvenido a tu administrador</h2>
                <p>Si ya tienes una cuenta por favor inicia sesión aqui</p>
                <button class="sign-up-btn">Inicio de sesión</button>
            </div>
        </div>
<!-- ---------------------------------------------------------------------------------- -->

<!-- action=" echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" -->

        <form class="formulario"  method="post" id="formularioRegistro">
            <h2 class="create-account">Crear una cuenta</h2>
            <div class="iconos">
                <div class="border-icon">
                    <i class="gmail"><img src="../img/2.png" alt="imagen usuario publico" ></i>
                </div>
            </div>
            <p class="cuenta-gratis">Crear una cuenta</p>
            <input type="text" placeholder="Nombre" name="username">
            <input type="text" name="apellido" placeholder="Apellido">
            <input type="email" placeholder="Email" name="email">
            <input type="password" placeholder="Contraseña" name="password">
            <input class="check" type="checkbox" id="checkid">
            <label for="checkid">Aceptar Terminos y Condiciones</label>
            <a href="#" class="button-a-style" > <input type="submit" value="registrarse" id="subInputRe" > </a> 

            <a href="#" class="Link-change-2" id="Enlace-change-init-regist" > Ya tienes una cuenta? Inicia Sesión </a>

        </form>
    </div>
<!-- ---------------------------------------------------------------------------------- -->
 <!-- action=" echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" -->

    <div class="container-form sign-in">
        <form class="formulario" method="post" id="formularioIniciar">
            <h2 class="create-account">Iniciar sesión</h2>
            <div class="iconos">
                <div class="border-icon">
                    <i class="gmail"><img src="../img/2.png" alt="imagen usuario publico" ></i>
                </div>
            </div>

            <p class="cuenta-gratis">¿Aun no tienes cuenta?</p>
            <input type="email" name="email" placeholder="Email" value="<?php echo isset($email) ? $email : ''; ?>">
            <input type="password" name="password" placeholder="Contraseña">
            <a href="#" class="button-a-style"> <input type="submit" id="subInput" value="Iniciar sesión"></a> 

            <a href="#" class="Link-change-1"  id="Enlace-change-Regist" > No tienes una cuenta? Registrate </a>

        </form>    
<!-- ----------------------------------------------------------------------------------------------- -->
        <div class="welcome-back" id="Ocult-welcome-message" >
            <div class="message">
                <h2>Bienvenido de nuevo</h2>
                <p>Si aun no tienes una cuenta por favor registrese aquí</p>
                <button class="sign-in-btn">Registrarse</button>
            </div>
        </div>
    </div>

<!-- ----------------------------------------------------------------------------------------------- -->

    <div class="mainChange" id="mainChange"></div>

<!-- ----------------------------------------------------------------------------------------------- -->

    <script src="../js/init_regist.js"></script>
    <script src="../../administrador/js/bg.js"></script>
    <script src="../js/ajax.js"></script>

</body>
</html>