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


$codigo = trim($_POST["codigo"] ?? "");
$nombre = trim($_POST["nombre"] ?? "");
$direccion = trim($_POST["direccion"] ?? "");
$juez_cargo = trim($_POST["juez_cargo"] ?? "");
$fuero = trim($_POST["fuero"] ?? "");


if (
    $codigo === "" ||
    $nombre === "" ||
    $direccion === "" ||
    $juez_cargo === "" ||
    $fuero === ""
) {
    die("Debe completar todos los campos.");
}


$sql = "INSERT INTO juzgado
        (codigo, nombre, direccion, juez_cargo, fuero)
        VALUES (?, ?, ?, ?, ?)";


$stmt = $conexion->prepare($sql);


if (!$stmt) {
    die("Error al preparar la consulta: " . $conexion->error);
}


$stmt->bind_param(
    "sssss",
    $codigo,
    $nombre,
    $direccion,
    $juez_cargo,
    $fuero
);


if (!$stmt->execute()) {
    die("Error al guardar: " . $stmt->error);
}


$stmt->close();


header("Location: juzgado_listar.php");

exit();

?>