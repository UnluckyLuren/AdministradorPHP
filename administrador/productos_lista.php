<?php  include ('./funciones/validar_sesion.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Lista de Productos </title>
    <link rel="shortcut icon" href="../assets/img/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="./css/admin_tabla_styles.css">
    <link rel="stylesheet" href="./css/bg.css">
    <link rel="stylesheet" href="../assets/css/menu_styles.css">
     <link rel="stylesheet" href="./css/detalles_styles.css">
     <link rel="stylesheet" href="./css/edicion_styles.css">
     <script src="../assets/js/jquery.js"></script>
</head>

<body>
    <!-- Side menu -->
    <?php include ('../assets/views/side_menu.php')?>

    <!-- Background -->
    <div id="background"><canvas id="stars"></canvas></div>

    <a class="regist" href="./productos_alta.php" id="btnNuevoRe">Crear Nuevo Producto</a>

    <?php
    require_once "funciones/conecta.php";
    $con = conecta();

    $sql = "SELECT * FROM productos WHERE eliminado = 0";
    $res = $con->query($sql);
    $num = $res->num_rows;
    ?>

    <div class="containerTabla" id="mainChange">
        <table>
            <thead>
                <tr>
                    <th colspan="9"> Listado de Productos (<span id="numProductos"><?php echo $num ?></span>) </th>
                </tr>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Código</th>
                    <th>Costo</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Ver Detalles</th>
                    <th>Editar</th>
                    <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 0;
                while ($row = $res->fetch_assoc()) { ?>
                    <tr class="misTR">
                        <td class="ids"><?php echo $row['id']; ?></td>
                        <td><?php echo $row['nombre']; ?></td>
                        <td><?php echo $row['codigo']; ?></td>
                        <td>$<?php echo number_format($row['costo'], 2); ?></td>
                        <td><?php echo $row['stock']; ?></td>
                        <td><?php echo ($row["status"] == 1) ? 'Activo' : 'Inactivo'; ?></td>
                        <td><a href="#" class="btn ver" onclick="ejecutar(<?php echo $i ?>);">Ver Detalles</a></td>
                        <td><a href="#" class="btn editar" onclick="ejecutarEditar(<?php echo $i; ?>);">Editar</a></td>
                        <td><a href="#" class="btn eliminar" onclick="ejecutarEliminar(<?php echo $i; ?>);">Eliminar</a></td>
                    </tr>
                <?php $i=$i+1; } ?>
            </tbody>
        </table>
    </div>

    <div class="ventana" id="ventana">
    </div>

    <script src="./js/bg.js"></script>
    <script src="./js/ajax_detalles_productos.js"></script>
    <script src="./js/ajax_editar_productos.js"></script>
    <script src="./js/ajax_eliminar_producto.js"></script>
</body>
</html>