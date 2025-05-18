<?php
// valida_codigo.php
require "./conecta.php";
$con = conecta();

$codigo = $_REQUEST['codigo'];

// Validación de código duplicado
$sqlCheck = "SELECT id FROM productos WHERE codigo = '$codigo' AND eliminado = 0";
$resCheck = $con->query($sqlCheck);
if ($resCheck->num_rows > 0) {
    echo '<h2>El código: '.$codigo.' ya está registrado.</h2>';
    exit;    
}

echo '';
?>