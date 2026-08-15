<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php");
    exit();
}

include("../conexion.php");

$sql = "SELECT * FROM juzgado ORDER BY id_juzgado DESC";

$resultado = $conexion->query($sql);

if (!$resultado) {
    die("Error en la consulta: " . $conexion->error);
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Juzgados | Sistema Judicial</title>

    <link rel="stylesheet" href="../estilos.css">

</head>

<body>

<div class="pagina">

    <div class="contenedor-registros">

        <div class="encabezado-registros">

            <div>

                <h1>🏛️ Juzgados</h1>

                <p>Administración de juzgados</p>

            </div>

            <a href="juzgado_agregar.php" class="boton">
                + Agregar juzgado
            </a>

        </div>


        <div class="tabla-contenedor">

            <table class="tabla">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Juez a cargo</th>
                    </tr>

                </thead>

                <tbody>

                <?php if ($resultado->num_rows > 0): ?>

                    <?php while ($juzgado = $resultado->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($juzgado["id_juzgado"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($juzgado["codigo"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($juzgado["nombre"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($juzgado["direccion"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($juzgado["juez_cargo"]); ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="5" class="sin-registros">
                            No hay juzgados registrados.
                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>


        <a href="../panel.php" class="volver-panel">
            ← Volver al inicio
        </a>

    </div>

</div>

</body>

</html