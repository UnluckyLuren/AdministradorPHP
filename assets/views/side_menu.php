<?php
    function obtenerArchivoLlamador() {
        $backtrace = debug_backtrace();
        return isset($backtrace[1]['file']) ? basename($backtrace[1]['file']) : "No se pudo determinar el archivo.";
    }

?>

<div class="area"></div><nav class="main-menu">
            <ul>
            <?php 
            $archivo = obtenerArchivoLlamador();
            
            if ($archivo != 'index.php' && $archivo != 'login.php') {

                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                
                $nombre =  $_SESSION["user"];
                
                echo ' 
                 <li>
                    <a href="#">
                        <i class="fa fa-user fa-2x"></i>
                        <span class="nav-text">
                            Bienvenido '.$nombre.'
                        </span>
                    </a>
                </li>
                <li>
                    <a href="./bienvenida.php">
                        <i class="fa fa-home fa-2x"></i>
                        <span class="nav-text">
                           Inicio
                        </span>
                    </a>
                </li>
                <li class="has-subnav">
                    <a href="./empleados_lista.php">
                        <i class="fa fa-globe fa-2x"></i>
                        <span class="nav-text">
                            Empleados
                        </span>
                    </a>
                    
                </li>
                <li class="has-subnav">
                    <a href="./productos_lista.php">
                       <i class="fa fa-camera-retro fa-2x"></i>
                        <span class="nav-text">
                            Productos
                        </span>
                    </a>
                   
                </li>
                <li>
                    <a href="./promociones_lista.php">
                        <i class="fa fa-book fa-2x"></i>
                        <span class="nav-text">
                           Promociones
                        </span>
                    </a>
                </li>
                <li>
                   <a href="#">
                       <i class="fa fa-cogs fa-2x"></i>
                        <span class="nav-text">
                            Pedidos
                        </span>
                    </a>
                </li>
            </ul>
            <ul class="logout">
                    <li>
                    <a href="./funciones/code_cerrar_sesion.php" id="logOut">
                            <i class="fa fa-power-off fa-2x"></i>
                            <span class="nav-text">
                                Cerrar sesión
                            </span>
                        </a>
                    </li>  
            </ul>';
            } else {

                if ($archivo != 'index.php') {
                    echo '
                     <li>
                        <a href="../../index.php">
                            <i class="fa fa-home fa-2x"></i>
                            <span class="nav-text">
                            Inicio
                            </span>
                        </a>
                    </li>
                    <ul class="login">
                    <li>
                    <a href="#" id="logIn">
                            <i class="fa fa-sign-in fa-2x"></i>
                            <span class="nav-text">
                                Iniciar Sesión
                            </span>
                        </a>
                    </li>  
                    </ul> 
                    ';
                } else {
                    echo '
                     <li>
                        <a href="#">
                            <i class="fa fa-home fa-2x"></i>
                            <span class="nav-text">
                            Inicio
                            </span>
                        </a>
                    </li>
                    
                    <ul class="login">
                    <li>
                    <a href="./assets/pages/login.php" id="logIn">
                            <i class="fa fa-sign-in fa-2x"></i>
                            <span class="nav-text">
                                Iniciar Sesión
                            </span>
                        </a>
                    </li>  
                    </ul> ';
                }
                echo '
                    <ul class="infoIn">
                    <li>
                    <a href="#" id="infoIn">
                            <i class="fa fa-info-circle fa-2x"></i>
                            <span class="nav-text">
                                Información
                            </span>
                        </a>
                    </li>  
                    </ul> 
                ';
            }

            ?>

        </nav>