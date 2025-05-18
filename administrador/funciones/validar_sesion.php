<?php

// Verificar estado de sesión antes de iniciarla
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
} 

?>