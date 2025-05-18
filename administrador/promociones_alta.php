<?php include ('./funciones/validar_sesion.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Alta de Promoción</title>
    <link rel="stylesheet" href="../assets/css/menu_styles.css">
    <link rel="shortcut icon" href="../assets/img/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="./css/bg.css">
    <link rel="stylesheet" href="./css/admin_tabla_styles.css">
    <link rel="stylesheet" href="./css/admin_archivo_styles.css">
    <link rel="stylesheet" href="./css/alta.css">
    <script src="../assets/js/jquery.js"></script>
</head>
<body>
    <?php include('../assets/views/side_menu.php') ?>

    <!-- Background -->
    <div id="background"><canvas id="stars"></canvas></div>

    
    <form method="post" class="subForm" enctype="multipart/form-data" id="miFormAlta">
        <h1>Nueva Promoción</h1>
        <input type="text" name="nombre" id="nombre" placeholder="Nombre de la promoción"/> <br>
        
        <div class="inpSub">
            Subir imagen
            <input type="file" id="archivo" name="archivo">
        </div>

        <input type="submit" value="Guardar" class="btn-env"/>
        <div class="mainChange" id="mainChange"></div>
        <a href="./promociones_lista.php" class="btnRegresar">Regresar</a>
    </form>
    
    <script src="./js/ajax_alta_promocion.js"></script>
    <script src="./js/bg.js"></script>
</body>
</html>