<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php");
    exit();
}

include("../conexion.php");

$id = intval($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: expediente_listar.php");
    exit();
}

$sql = "DELETE FROM expedientes
        WHERE id_expediente = ?";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error en la consulta: " . $conexion->error);
}

$stmt->bind_param("i", $id);

$stmt->execute();

$stmt->close();

header("Location: expediente_listar.php");
exit();

?>