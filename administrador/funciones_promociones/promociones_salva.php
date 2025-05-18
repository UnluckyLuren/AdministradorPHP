<?php
require "./conecta.php";
$con = conecta();

$nombre = $_REQUEST['nombre'];
$nombre_original = $_FILES['archivo']['name'];
$ruta_temporal = $_FILES['archivo']['tmp_name'];

// Procesar archivo
$archivo = "";
if ($nombre_original != "") {
    $ext = pathinfo($nombre_original, PATHINFO_EXTENSION);
    $archivo = md5_file($ruta_temporal).".$ext";
    $dir = "../archivos/";
    move_uploaded_file($ruta_temporal, $dir.$archivo);
}

$sql = "INSERT INTO promociones (nombre, archivo, eliminado) 
        VALUES ('$nombre', '$archivo', 0)";
$con->query($sql);

echo "True";
?>