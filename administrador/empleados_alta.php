<?php  include ('./funciones/validar_sesion.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formularios</title>
    <link rel="stylesheet" href="../assets/css/menu_styles.css">
    <link rel="shortcut icon" href="../assets/img/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="./css/bg.css">
    <link rel="stylesheet" href="./css/admin_tabla_styles.css">
    <link rel="stylesheet" href="./css/admin_archivo_styles.css">
    <link rel="stylesheet" href="./css/alta.css">
    <script src="../assets/js/jquery.js"></script>
    
</head>
<body>

    <!-- Background -->

    <div id="background"><canvas id="stars"></canvas></div>

    <!-- Side Menu -->

    <?php include('../assets/views/side_menu.php') ?>

    <!-- Metodos de envio: post | get  -->
    <form method="post" class="subForm" enctype="multipart/form-data" id="miFormAlta">

        <h1>Dar de Alta</h1>
        <!-- nombre se puede compartir con otras etiquetas, id es unico -->
        <input type="text" name="nombre"    id="nombre"  placeholder="Escribe tu nombre"/> <br>
        <input type="text" name="apellidos" id="apellidos" placeholder="Escribe tus apellidos"/> <br>
        <input type="text" name="correo"    id="correo"  placeholder="Escribe tu correo"/> <br>
        <input type="text" name="pass"  id="password" placeholder="Escribe tu contraseña" /> <br>

        <select name="rol" id="rol" class="rol">
            <option value="0">Seleccion</option>
            <option value="1">Gerente</option>
            <option value="2">Ejecutivo</option>
        </select>
        <br><br>

        <div class="inpSub">
            Sube tú Archivo
            <input type="file" id="archivo" name="archivo">
        </div>

        <input type="submit"  value="Enviar datos" class="btn-env"/>
        <div class="mainChange" id="mainChange"></div>
        <a href="./empleados_lista.php" class="btnRegresar">Regresar</a>

    </form>
    
    <script src="./js/bg.js"></script>
    <script src="./js/ajax_alta_empleado.js"></script>
</body>
</html>