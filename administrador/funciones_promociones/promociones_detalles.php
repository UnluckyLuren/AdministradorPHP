<?php
require_once "./conecta.php";
$con = conecta();

$id = intval($_POST["id"] ?? 0);
$sql = "SELECT * FROM promociones WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $promocion = $result->fetch_assoc();
    $imagen = !empty($promocion["archivo"]) ? './archivos/'.$promocion["archivo"] : '../assets/img/default_promo.png';
    
    echo '
    <a class="regist regresar" href="./promociones_lista.php">Regresar</a>
    <div class="ctn-welcome acomodoBienvenida">
        <h1 class="title-welcome"><b>'.htmlspecialchars($promocion["nombre"]).'</b></h1>
        <div class="img-container">
            <img src="'.$imagen.'" alt="Imagen de promoción" class="promo-img">
        </div>
        <h2><strong>ID:</strong> '.$promocion["id"].'</h2>
        <h2><strong>Estado:</strong> '.($promocion["eliminado"] ? 'Inactivo' : 'Activo').'</h2>
    </div>';
} else {
    echo '<div class="error">No se encontró la promoción</div>';
}

$stmt->close();
$con->close();
?>