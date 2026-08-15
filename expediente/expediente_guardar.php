<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php");
    exit();
}

include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: expediente_agregar.php");
    exit();
}

$numero = trim($_POST["numero"] ?? "");
$caratula = trim($_POST["caratula"] ?? "");
$id_cliente = intval($_POST["id_cliente"] ?? 0);
$id_abogado = intval($_POST["id_abogado"] ?? 0);
$id_juzgado = intval($_POST["id_juzgado"] ?? 0);

$sql = "INSERT INTO expediente
        (numero, caratula, id_cliente, id_abogado, id_juzgado)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error al preparar la consulta: " . $conexion->error);
}

$stmt->bind_param(
    "ssiii",
    $numero,
    $caratula,
    $id_cliente,
    $id_abogado,
    $id_juzgado
);

if (!$stmt->execute()) {
    die("Error al guardar el expediente: " . $stmt->error);
}

$stmt->close();

header("Location: expediente_listar.php");
exit();

?>