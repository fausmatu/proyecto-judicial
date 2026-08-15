<?php

$conexion = new mysqli("localhost", "root", "", "sistemajudicial","3307");

if ($conexion->connect_error) {
    die("Error de conexión con la base de datos.");
}

$conexion->set_charset("utf8mb4");

?>