<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php");
    exit();
}

include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cliente_agregar.php");
    exit();
}

$nombre = trim($_POST["nombre"] ?? "");
$apellido = trim($_POST["apellido"] ?? "");
$dni = trim($_POST["dni"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$direccion = trim($_POST["direccion"] ?? "");
$email = trim($_POST["email"] ?? "");

if ($nombre === "" || $apellido === "" || $dni === "") {
    die("Debe completar Nombre, Apellido y DNI.");
}

$sql = "INSERT INTO cliente
        (nombre, apellido, dni, telefono, direccion, email)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

if ($stmt === false) {
    die("Error en la consulta: " . $conexion->error);
}

$stmt->bind_param(
    "ssssss",
    $nombre,
    $apellido,
    $dni,
    $telefono,
    $direccion,
    $email
);

if (!$stmt->execute()) {
    die("Error al guardar: " . $stmt->error);
}

$stmt->close();

header("Location: cliente_listar.php");
exit();

?>