<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php");
    exit();
}

include("../conexion.php");

$id = intval($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: juzgado_listar.php");
    exit();
}

$sql = "DELETE FROM juzgados
        WHERE id_juzgado = ?";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error en la consulta: " . $conexion->error);
}

$stmt->bind_param("i", $id);

$stmt->execute();

$stmt->close();

header("Location: juzgado_listar.php");
exit();

?>