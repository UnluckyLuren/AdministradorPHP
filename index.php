<?php
session_start();

// Redirección PHP primaria
if(isset($_SESSION['user'])) {
    header("Location: ./administrador/bienvenida.php");
    exit();
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador</title>
    <link rel="stylesheet" href="./assets/css/menu_styles.css">
    <link rel="shortcut icon" href="./assets/img/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="./administrador/css/bg.css">
</head>
<body>

    <?php include ('./assets/views/side_menu.php')?>
    
    <!-- Background -->

	<div id="background"><canvas id="stars"></canvas></div>

    <script src="./administrador/js/bg.js"></script>
    <script src="./assets/js/funciones.js"></script>
</body>
</html>