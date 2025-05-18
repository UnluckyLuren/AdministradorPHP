<?php  include ('./funciones/validar_sesion.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Lista de Empleados </title>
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

    <!-- Tabla -->

    <a class="regist" href="./empleados_alta.php" id="btnNuevoRe" >Crear Nuevo Registro</a>

    <?php
    require_once "funciones/conecta.php";
    $con = conecta();

    $sql = "SELECT * FROM empleados WHERE eliminado = 0";
    $res = $con->query($sql);
    $num = $res->num_rows;
    ?>

    <div class="containerTabla" id="mainChange">
        <table>
            <thead>
                <tr>
                    <th colspan="8"> Listado de Empleados (<span id="numEmpleados"><?php echo $num ?></span>) </th>
                </tr>
                <tr>
                    <th>ID</th>
                    <th>Nombre Completo</th>
                    <th>Pass</th>
                    <th>Correo</th>
                    <th>Rol</th>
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
                        <td><?php echo $row['nombre']." ".$row["apellidos"]; ?></td>
                        <td><?php echo $row['pass']; ?></td>
                        <td><?php echo $row['correo']; ?></td>
                        <td><?php echo (($row["rol"] == 1) ? 'Gerente' : (($row["rol"] == 2) ? 'Ejecutivo' : 'Usuario' ));  ?></td>
                        <td><a href="#" class="btn ver" onclick="ejecutar(<?php echo $i ?>);" >Ver Detalles</a></td>
                        <td><a href="#" class="btn editar" onclick="ejecutarEditar(<?php echo $i ?>);">Editar</a></td>
                        <td><a href="#" class="btn eliminar" onclick="ejecutarEliminar(<?php echo $i ?>);">Eliminar</a></td>
                    </tr>
                <?php $i=$i+1; } ?>
            </tbody>
        </table>
    </div>

    <div class="ventana" id="ventana">
    </div>

    <script src="./js/bg.js"></script>
    <script src="./js/ajax_detalles.js"></script>
    <script src="./js/ajax_editar.js"></script>
    <script src="./js/ajax_eliminar.js"></script>

</body>

</html>
