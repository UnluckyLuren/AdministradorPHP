<?php
// productos_salva.php
require "./conecta.php";
$con = conecta();

$nombre      = $_REQUEST['nombre'];
$codigo      = $_REQUEST['codigo'];
$descripcion = $_REQUEST['descripcion'];
$costo       = $_REQUEST['costo'];
$stock       = $_REQUEST['stock'];
$status      = $_REQUEST['status'];

$nombre_original = $_FILES['archivo']['name'];
$ruta_temporal   = $_FILES['archivo']['tmp_name'];

// Validación de código duplicado
$sqlCheck = "SELECT id FROM productos WHERE codigo = '$codigo' AND eliminado = 0";
$resCheck = $con->query($sqlCheck);
if ($resCheck->num_rows > 0) {
    echo '<h2>Error: El código del producto ya está registrado.</h2>';
    exit;    
} 

// Procesar archivo solo si se subió uno
$archivo_n = "";  
if ($nombre_original != "") {
    $ext = pathinfo($nombre_original, PATHINFO_EXTENSION);
    $cadena_encriptada = md5_file($ruta_temporal);
    $archivo_n = "$cadena_encriptada.$ext";
    $dir = "../archivos/";

    // Guardar archivo
    move_uploaded_file($ruta_temporal, $dir . $archivo_n);
}

// Insertar en la base de datos
$sql = "INSERT INTO productos 
        (nombre, codigo, descripcion, costo, stock, archivo_n, status, eliminado) 
        VALUES 
        ('$nombre', '$codigo', '$descripcion', '$costo', '$stock', '$archivo_n', '$status', 0)";
$con->query($sql);

echo "True";
?>