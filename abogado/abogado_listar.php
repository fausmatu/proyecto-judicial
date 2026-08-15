<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: index.php");
    exit();
}

include("conexion.php");

$sql = "SELECT * FROM abogados ORDER BY id_abogado DESC";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Abogados | Sistema Judicial</title>

    <link rel="stylesheet" href="../estilos.css">
</head>

<body>

<div class="pagina">

    <div class="contenedor-registros">

        <div class="encabezado-registros">

            <div>
                <h1>Abogados</h1>
                <p>Administración de abogados</p>
            </div>

            <a href="abogado_agregar.php" class="boton">
                + Agregar abogado
            </a>

        </div>

        <div class="tabla-contenedor">

            <table class="tabla">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Matrícula</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($resultado && $resultado->num_rows > 0): ?>

                    <?php while ($abogado = $resultado->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?php echo $abogado["id_abogado"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($abogado["nombre"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($abogado["apellido"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($abogado["matricula"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($abogado["telefono"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($abogado["email"]); ?>
                            </td>

                            <td>

                                <a
                                    href="abogado_eliminar.php?id=<?php echo $abogado["id_abogado"]; ?>"
                                    class="boton-eliminar"
                                    onclick="return confirm('¿Eliminar este abogado?');"
                                >
                                    Eliminar
                                </a>

                            </td>

                        </tr>

                    <?php endwhile; ?>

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
</html>
    </div>

</div>

</body>
</html>

</body>
</html>