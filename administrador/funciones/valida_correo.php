 <?php
// empleados_salva.php
require "./conecta.php";
$con = conecta();

$correo    = $_REQUEST['correo'];

// Validación de correo duplicado
$sqlCheck = "SELECT id FROM empleados WHERE correo = '$correo' AND eliminado = 0";
$resCheck = $con->query($sqlCheck);
if ($resCheck->num_rows > 0) {
    echo '<h2>El correo: '.$correo.' ya está registrado.</h2>';
    exit;    
} 


?>