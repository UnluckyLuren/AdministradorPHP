<?php  include ('./funciones/validar_sesion.php'); ?>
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

    <form method="post" class="subForm" enctype="multipart/form-data" id="miFormAlta">
        <h1>Dar de Alta Producto</h1>
        <input type="text" name="nombre" id="nombre" placeholder="Nombre del producto"/> <br>
        <input type="text" name="codigo" id="codigo" placeholder="Código del producto"/> <br>
        <textarea name="descripcion" id="descripcion" placeholder="Descripción del producto"></textarea> <br>
        <input type="number" name="costo" id="costo" placeholder="Costo del producto" step="0.01"/> <br>
        <input type="number" name="stock" id="stock" placeholder="Cantidad en stock"/> <br>

        <select name="status" id="status" class="status">
            <option value="1">Activo</option>
            <option value="0">Inactivo</option>
        </select>
        <br><br>

        <div class="inpSub">
            Imagen del producto
            <input type="file" id="archivo" name="archivo">
        </div>

        <input type="submit" value="Enviar datos" class="btn-env"/>
        <div class="mainChange" id="mainChange"></div>
        <a href="./productos_lista.php" class="btnRegresar">Regresar</a>
    </form>
    
    <script src="./js/bg.js"></script>
    <script src="./js/ajax_alta_producto.js"></script>
</body>
</html>