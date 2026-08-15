<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php");
    exit();
}

include("../conexion.php");

$sql = "SELECT
            e.id_expediente,
            e.numero,
            e.caratula,
            c.nombre AS nombre_cliente,
            c.apellido AS apellido_cliente,
            a.nombre AS nombre_abogado,
            a.apellido AS apellido_abogado,
            j.nombre AS nombre_juzgado
        FROM expediente e
        LEFT JOIN cliente c
            ON e.id_cliente = c.id_cliente
        LEFT JOIN abogados a
            ON e.id_abogado = a.id_abogado
        LEFT JOIN juzgado j
            ON e.id_juzgado = j.id_juzgado
        ORDER BY e.id_expediente DESC";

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

    <title>Expedientes | Sistema Judicial</title>

    <link rel="stylesheet" href="../estilos.css">

</head>

<body>

<div class="pagina">

    <div class="contenedor-registros">

        <div class="encabezado-registros">

            <div>

                <h1>📁 Expedientes</h1>

                <p>
                    Administración de expedientes
                </p>

            </div>

            <a href="expediente_agregar.php"
               class="boton">

                + Registrar expediente

            </a>

        </div>


        <div class="tabla-contenedor">

            <table class="tabla">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Número</th>
                        <th>Carátula</th>
                        <th>Cliente</th>
                        <th>Abogado</th>
                        <th>Juzgado</th>
                        <th>Acciones</th>

                    </tr>

                </thead>


                <tbody>

                <?php if ($resultado->num_rows > 0): ?>

                    <?php while ($expediente = $resultado->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $expediente["id_expediente"]
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $expediente["numero"]
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $expediente["caratula"]
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    trim(
                                        ($expediente["nombre_cliente"] ?? "") .
                                        " " .
                                        ($expediente["apellido_cliente"] ?? "")
                                    )
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    trim(
                                        ($expediente["nombre_abogado"] ?? "") .
                                        " " .
                                        ($expediente["apellido_abogado"] ?? "")
                                    )
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $expediente["nombre_juzgado"] ?? ""
                                );
                                ?>
                            </td>

                            <td>

                                <a
                                    href="expediente_eliminar.php?id=<?php echo $expediente["id_expediente"]; ?>"
                                    class="boton-eliminar"
                                    onclick="return confirm('¿Eliminar este expediente?');"
                                >
                                    Eliminar
                                </a>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="7"
                            class="sin-registros">

                            No hay expedientes registrados.

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>


        <a href="../panel.php"
           class="volver-panel">

            ← Volver al inicio

        </a>

    </div>

</div>

</body>

</html>