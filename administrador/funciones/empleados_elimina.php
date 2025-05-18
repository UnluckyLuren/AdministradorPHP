
<?php
//empleados_elimina.php
require_once "./conecta.php";
$con = conecta();

// Cachar variable
$id = $_POST['id'];

$sql = "UPDATE empleados SET eliminado = 1 WHERE id = $id";
$res = $con->query($sql);

?>


