<?php
// empleados_salva.php
require "./conecta.php";
$con = conecta();

$nombre    = $_REQUEST['nombre'];
$apellidos = $_REQUEST['apellidos'];
$correo    = $_REQUEST['correo'];
$pass      = $_REQUEST['pass'];
$rol       = $_REQUEST['rol'];

$nombre_original = $_FILES['archivo']['name'];
$ruta_temporal   = $_FILES['archivo']['tmp_name'];

// Validación de correo duplicado
$sqlCheck = "SELECT id FROM empleados WHERE correo = '$correo' AND eliminado = 0";
$resCheck = $con->query($sqlCheck);
if ($resCheck->num_rows > 0) {
    echo '<h2>Error: El correo ya está registrado.</h2>';
    exit;    
} 


// Encriptar contraseña de forma segura
$passEnc = md5($pass);

// Procesar archivo solo si se subió uno
$archivo_nombre = "";
if ($nombre_original != "") {
    $ext = pathinfo($nombre_original, PATHINFO_EXTENSION);
    $cadena_encriptada = md5_file($ruta_temporal);
    $archivo_nombre = "$cadena_encriptada.$ext";
    $dir = "../archivos/";

    // Guardar archivo
    move_uploaded_file($ruta_temporal, $dir . $archivo_nombre);
}

// Insertar en la base de datos
$sql = "INSERT INTO empleados 
        (nombre, apellidos, correo, pass, rol, archivo_nombre, archivo_file, eliminado) 
        VALUES 
        ('$nombre', '$apellidos', '$correo', '$passEnc', '$rol', '$archivo_nombre','$ruta_temporal', 0)";
$con->query($sql);

echo "True";

?>
