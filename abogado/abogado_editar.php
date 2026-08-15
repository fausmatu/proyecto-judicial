<?php

include("../conexion.php");

$id = intval($_GET["id"]);

$stmt = $conexion->prepare(
    "SELECT * FROM abogado WHERE id_abogado = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();
$abogado = $resultado->fetch_assoc();

if (!$abogado) {
    die("Abogado no encontrado.");
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar abogado</title>
    <link rel="stylesheet" href="../estilos.css">
</head>

<body>

<div class="login-caja">

    <h1>Editar abogado</h1>

    <form action="abogado_guardar.php" method="POST">

        <input
            type="hidden"
            name="id_abogado"
            value="<?php echo $abogado["id_abogado"]; ?>"
        >

        <label>Código</label>

        <input
            type="text"
            name="codigo"
            value="<?php echo htmlspecialchars($abogado["codigo"]); ?>"
            required
        >

        <label>Nombre</label>

        <input
            type="text"
            name="nombre"
            value="<?php echo htmlspecialchars($abogado["nombre"]); ?>"
            required
        >

        <label>Dirección</label>

        <input
            type="text"
            name="direccion"
            value="<?php echo htmlspecialchars($abogado["direccion"]); ?>"
            required
        >

        <label>Matrícula</label>

        <input
            type="text"
            name="matricula"
            value="<?php echo htmlspecialchars($abogado["matricula"]); ?>"
            required
        >

        <button type="submit">
            Guardar cambios
        </button>

    </form>

</div>

</body>
</html>