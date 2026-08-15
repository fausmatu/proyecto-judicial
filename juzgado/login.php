<?php

session_start();

require_once "conexion.php";

$usuario = trim($_POST["usuario"] ?? "");
$password = $_POST["password"] ?? "";
$rol = trim($_POST["rol"] ?? "");

if ($usuario === "" || $password === "" || $rol === "") {

    header("Location: index.php?error=1");
    exit();

}

$sql = "SELECT id, nombre, apellido, email, password, rol
        FROM usuarios
        WHERE nombre = ? AND rol = ?
        LIMIT 1";

$stmt = $conexion->prepare($sql);

$stmt->bind_param("ss", $usuario, $rol);

$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {

    $usuarioBD = $resultado->fetch_assoc();

    if (password_verify($password, $usuarioBD["password"])) {

        $_SESSION["id"] = $usuarioBD["id"];
        $_SESSION["usuario"] = $usuarioBD["nombre"];
        $_SESSION["nombre"] = $usuarioBD["nombre"];
        $_SESSION["apellido"] = $usuarioBD["apellido"];
        $_SESSION["email"] = $usuarioBD["email"];
        $_SESSION["rol"] = $usuarioBD["rol"];

        header("Location: panel.php");
        exit();
    }
}

header("Location: index.php?error=1");
exit();

?>