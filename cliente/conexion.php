
<?php

$servidor = "localhost";
$usuario = "root";
$clave = "";
$base_datos = "sistemajudicial";
$puerto = 3307;

$conexion = new mysqli(
    $servidor,
    $usuario,
    $clave,
    $base_datos,
    $puerto
);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");

?>

