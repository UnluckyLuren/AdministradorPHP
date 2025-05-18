<?php
require_once "./conecta.php";
$con = conecta();

$id = intval($_POST['id'] ?? 0);
$nombre = $con->real_escape_string(trim($_POST['nombre'] ?? ''));

if (empty($nombre)) {
    die("Error: El nombre es obligatorio");
}

// Procesar imagen si se subió
$archivoUpdate = '';
if (!empty($_FILES['archivo']['name']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['archivo'];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    
    $fileType = mime_content_type($file['tmp_name']);
    if (!in_array($fileType, $allowedTypes)) {
        die("Error: Solo se permiten imágenes JPG, PNG o GIF");
    }
    
    $uploadDir = '../archivos/';
    $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
    $archivo = md5(uniqid()).".$fileExt";
    $destino = $uploadDir.$archivo;
    
    if (!move_uploaded_file($file['tmp_name'], $destino)) {
        die("Error: No se pudo guardar la imagen");
    }
    
    // Eliminar imagen anterior
    $oldFile = $con->query("SELECT archivo FROM promociones WHERE id = $id")->fetch_assoc();
    if (!empty($oldFile['archivo'])) {
        @unlink($uploadDir.$oldFile['archivo']);
    }
    
    $archivoUpdate = ", archivo = '$archivo'";
}

$sql = "UPDATE promociones SET nombre = '$nombre' $archivoUpdate WHERE id = $id";

if ($con->query($sql)) {
    echo "success";
} else {
    if (isset($destino)) @unlink($destino);
    die("Error al actualizar: ".$con->error);
}

$con->close();
?>