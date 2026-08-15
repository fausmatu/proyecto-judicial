<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php");
    exit();
}

include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: abogado_agregar.php");
    exit();
}

$nombre = trim($_POST["nombre"] ?? "");
$apellido = trim($_POST["apellido"] ?? "");
$matricula = trim($_POST["matricula"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$email = trim($_POST["email"] ?? "");

if ($nombre === "" || $apellido === "" || $matricula === "") {
    die("Debe completar los campos obligatorios.");
}

$sql = "INSERT INTO abogados
        (nombre, apellido, matricula, telefono, email)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error en la consulta: " . $conexion->error);
}

$stmt->bind_param(
    "sssss",
    $nombre,
    $apellido,
    $matricula,
    $telefono,
    $email
);

if ($stmt->execute()) {

    $stmt->close();

    header("Location: abogado_listar.php");
    exit();

}

die("Error al guardar el abogado: " . $stmt->error);

?>