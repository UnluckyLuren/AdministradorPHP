<?php
require_once "./conecta.php";
$con = conecta();

// Prevención de inyección SQL
$id = $_POST["id"] ?? 0;
$id = intval($id);

// Consulta preparada
$sql = "SELECT * FROM empleados WHERE eliminado = 0 AND id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $empleado = $result->fetch_assoc();
    
    // Validación y ruta de la foto
    $foto = !empty($empleado["archivo_nombre"]) ? './archivos/'.$empleado["archivo_nombre"] : '../assets/img/2.png';
    $altText = !empty($empleado["archivo_file"]) ? 'Foto de '.$empleado["nombre"] : 'Foto de perfil por defecto';
    
    // Mostramos los datos
    echo '
    <a class="regist regresar" href="./empleados_lista.php" id="btnNuevoRe" >Regresar</a>
    <!-- Div principal -->
    <div class="ctn-welcome acomodoBienvenida">
        <h1 class="title-welcome"><b>'.htmlspecialchars($empleado["nombre"]).' '.htmlspecialchars($empleado["apellidos"]).'</b></h1>
        <img src="'.$foto.'" alt="'.$altText.'" class="profile-img"> 
        <h2>Correo: '.htmlspecialchars($empleado["correo"]).'</h2>
        <h2>Rol: '.(($empleado["rol"] == 1) ? 'Gerente' : (($empleado["rol"] == 2) ? 'Ejecutivo' : 'Usuario' )).'</h2>
        <h2>Status: '.(($empleado["eliminado"] == 1) ? 'Inactivo' : 'Activo').'</h2>       
    </div>';
} else {
    echo '<div class="error">No se encontró el empleado</div>';
}

$stmt->close();
$con->close();
?>