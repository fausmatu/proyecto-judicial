<?php

include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: registro.php");
    exit();
}

$nombre = trim($_POST["nombre"] ?? "");
$apellido = trim($_POST["apellido"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if (
    $nombre === "" ||
    $apellido === "" ||
    $email === "" ||
    $password === ""
) {
    die("Debe completar todos los campos.");
}

$password_hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$sql = "INSERT INTO usuarios
        (nombre, apellido, email, password)
        VALUES (?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

if ($stmt === false) {
    die("Error en la consulta: " . $conexion->error);
}

$stmt->bind_param(
    "ssss",
    $nombre,
    $apellido,
    $email,
    $password_hash
);

if ($stmt->execute()) {

    header("Location: index.php");
    exit();

} else {

    die("Error al registrar usuario: " . $stmt->error);
}

$stmt->close();

?>