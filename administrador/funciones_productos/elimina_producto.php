<?php
// productos_elimina.php
require_once "./conecta.php";
$con = conecta();

// Recibir variable
$id = $_POST['id'];

// Actualizar registro marcándolo como eliminado
$sql = "UPDATE productos SET eliminado = 1 WHERE id = $id";
$res = $con->query($sql);
 
echo 'success';
 
?>