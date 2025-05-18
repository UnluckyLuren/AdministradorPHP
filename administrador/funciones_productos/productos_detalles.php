<?php
require_once "./conecta.php";
$con = conecta();

// Prevención de inyección SQL
$id = $_POST["id"] ?? 0;
$id = intval($id);

// Consulta preparada
$sql = "SELECT * FROM productos WHERE eliminado = 0 AND id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $producto = $result->fetch_assoc();
    
    // Validación y ruta de la imagen
    $imagen = !empty($producto["archivo_n"]) ? './archivos/'.$producto["archivo_n"] : '../assets/img/default_product.png';
    $altText = !empty($producto["archivo"]) ? 'Imagen de '.htmlspecialchars($producto["nombre"]) : 'Imagen de producto por defecto';
    
    // Mostramos los datos
    echo '
    <a class="regist regresar" href="./productos_lista.php" id="btnNuevoRe">Regresar</a>
    <!-- Div principal -->
    <div class="ctn-welcome acomodoBienvenida">
        <h1 class="title-welcome"><b>'.htmlspecialchars($producto["nombre"]).'</b></h1>
        <img src="'.$imagen.'" alt="'.$altText.'" class="profile-img">
        <h2>Código: '.htmlspecialchars($producto["codigo"]).'</h2>
        <h2>Descripción:</h2>
        <h2>'.htmlspecialchars($producto["descripcion"]).'</h2>
        <h2>Precio: $'.number_format($producto["costo"], 2).'</h2>
        <h2>Stock: '.$producto["stock"].' unidades</h2>
        <h2>Status: '.(($producto["status"] == 1) ? 'Activo' : 'Inactivo').'</h2>
    </div>';
} else {
    echo '<div class="error">No se encontró el producto</div>';
}

$stmt->close();
$con->close();
?>