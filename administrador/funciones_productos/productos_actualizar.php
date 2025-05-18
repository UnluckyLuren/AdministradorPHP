<?php
require_once "./conecta.php";
$con = conecta();

// Recibir datos
$id = intval($_POST['id'] ?? 0);
$nombre = $con->real_escape_string(trim($_POST['nombre'] ?? ''));
$codigo = $con->real_escape_string(trim($_POST['codigo'] ?? ''));
$descripcion = $con->real_escape_string(trim($_POST['descripcion'] ?? ''));
$costo = floatval($_POST['costo'] ?? 0);
$stock = intval($_POST['stock'] ?? 0);
$status = intval($_POST['status'] ?? 1);

// Validaciones iniciales
if (empty($nombre) || empty($codigo)) {
    die("Error: Nombre y código son obligatorios");
}

if ($costo <= 0) {
    die("Error: El costo debe ser mayor que 0");
}

if ($stock < 0) {
    die("Error: El stock no puede ser negativo");
}

// Verificar si el código ya existe
$result = $con->query("SELECT id FROM productos WHERE codigo = '$codigo' AND id != $id");
if ($result->num_rows > 0) {
    die("Error: El código ya está registrado");
}

// Procesar imagen si se subió
$imagenUpdate = '';
if (!empty($_FILES['imagen']['name']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['imagen'];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    
    // Validar tipo de archivo
    $fileType = mime_content_type($file['tmp_name']);
    if (!in_array($fileType, $allowedTypes)) {
        die("Error: Solo se permiten imágenes JPG, PNG o GIF");
    }
    
    // Crear nombre único y mover archivo
    $uploadDir = '../archivos/';
    $fileExt = pathinfo($file['name'], PATHINFO_EXTENSION);
    $archivo_n = md5(uniqid()) . '.' . $fileExt;
    $destino = $uploadDir . $archivo_n;
    
    if (!move_uploaded_file($file['tmp_name'], $destino)) {
        die("Error: No se pudo guardar la imagen");
    }
    
    $imagenUpdate = ", archivo_n = '$archivo_n'";
}

// Actualización
$sql = "UPDATE productos SET 
        nombre = '$nombre',
        codigo = '$codigo',
        descripcion = '$descripcion',
        costo = $costo,
        stock = $stock,
        status = $status
        $imagenUpdate
        WHERE id = $id";

if ($con->query($sql)) {
    echo "success";
} else {
    // Eliminar imagen si falló la actualización
    if (isset($destino)) @unlink($destino);
    die("Error al actualizar: " . $con->error);
}

$con->close();
?>