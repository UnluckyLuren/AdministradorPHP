<?php
require_once "./conecta.php";
$con = conecta();

// Recibir datos
$id = intval($_POST['id'] ?? 0);
$nombre = $con->real_escape_string(trim($_POST['nombre'] ?? ''));
$apellidos = $con->real_escape_string(trim($_POST['apellidos'] ?? ''));
$correo = $con->real_escape_string(trim($_POST['correo'] ?? ''));
$pass = $_POST['pass'] ?? '';
$rol = intval($_POST['rol'] ?? 0);
$eliminado = intval($_POST['eliminado'] ?? 0);

// Validaciones iniciales
if (empty($nombre) || empty($apellidos) || empty($correo)) {
    die("Error: Nombre, apellidos y correo son obligatorios");
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    die("Error: Formato de correo inválido");
}

// Verificar si el correo ya existe
$result = $con->query("SELECT id FROM empleados WHERE correo = '$correo' AND id != $id");
if ($result->num_rows > 0) {
    die("Error: El correo ya está registrado");
}

// Procesar contraseña si se proporcionó
$passUpdate = '';
if (!empty($pass)) {
    if (strlen($pass) < 4) {
        die("Error: La contraseña debe tener al menos 6 caracteres");
    }
    $passEnc = md5($pass);
    $passUpdate = ", pass = '$passEnc'";
}

// Procesar imagen si se subió
$fotoUpdate = '';
if (!empty($_FILES['foto']['name']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['foto'];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    
    // Validar tipo de archivo
    $fileType = mime_content_type($file['tmp_name']);
    if (!in_array($fileType, $allowedTypes)) {
        die("Error: Solo se permiten imágenes JPG, PNG o GIF");
    }
    
    // Crear nombre unico y mover archivo
    $uploadDir = '../archivos/';
    $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
    $archivo_n = md5(uniqid()) . '.' . $fileExt;
    $destino = $uploadDir . $archivo_n;
    
    if (!move_uploaded_file($file['tmp_name'], $destino)) {
        die("Error: No se pudo guardar la imagen");
    }
    
    $fotoUpdate = ", archivo_nombre = '$archivo_n', archivo_file = '{$file['tmp_name']}'";
}

// Actualización
$sql = "UPDATE empleados SET 
        nombre = '$nombre',
        apellidos = '$apellidos',
        correo = '$correo',
        rol = $rol,
        eliminado = $eliminado
        $passUpdate
        $fotoUpdate
        WHERE id = $id";

if ($con->query($sql)) {
    echo "success";
} else {
    // Eliminar imagen si fallo la actualizacion
    if (isset($destino)) @unlink($destino);
    die("Error al actualizar: " . $con->error);
}

$con->close();
?>