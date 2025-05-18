<?php
require_once "./conecta.php";
$con = conecta();

$id = $_POST['id'];
$sql = "UPDATE promociones SET eliminado = 1 WHERE id = $id";
$res = $con->query($sql);

echo json_encode(['success' => true]);
?>