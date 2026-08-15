<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php");
    exit();
}

include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: juzgado_agregar.php");
    exit();
}

$codigo = $_POST["codigo"] ?? "";
$nombre = $_POST["nombre"] ?? "";
$direccion = $_POST["direccion"] ?? "";
$juez_cargo = $_POST["juez_cargo"] ?? "";

$codigo = trim($codigo);
$nombre = trim($nombre);
$direccion = trim($direccion);
$juez_cargo = trim($juez_cargo);

if ($codigo === "" || $nombre === "" || $direccion === "" || $juez_cargo === "") {
    die("Debe completar todos los campos.");
}

$sql = "INSERT INTO juzgado 
        (codigo, nombre, direccion, juez_cargo)
        VALUES (?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error al preparar la consulta: " . $conexion->error);
}

$stmt->bind_param(
    "ssss",
    $codigo,
    $nombre,
    $direccion,
    $juez_cargo
);

if (!$stmt->execute()) {
    die("Error al guardar: " . $stmt->error);
}

$stmt->close();

header("Location: juzgado_listar.php");
exit();

?>