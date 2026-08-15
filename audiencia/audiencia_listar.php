<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php");
    exit();
}

include("../conexion.php");

$sql = "SELECT
            a.id_audiencia,
            a.codigo,
            a.fecha,
            a.hora,
            a.estado,
            a.tipo,
            e.numero AS numero_expediente,
            e.caratula,
            j.nombre AS nombre_juzgado,
            j.fuero
        FROM audiencia a
        LEFT JOIN expediente e
            ON a.id_expediente = e.id_expediente
        LEFT JOIN juzgado j
            ON a.id_juzgado = j.id_juzgado
        ORDER BY a.id_audiencia DESC";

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

    <title>Audiencias | Sistema Judicial</title>

    <link rel="stylesheet" href="../estilos.css">

</head>

<body>

<div class="pagina">

    <div class="contenedor-registros">

        <div class="encabezado-registros">

            <div>

                <h1>📅 Audiencias</h1>

                <p>
                    Administración de audiencias
                </p>

            </div>

            <a href="audiencia_agregar.php"
               class="boton">

                + Registrar audiencia

            </a>

        </div>


        <div class="tabla-contenedor">

            <table class="tabla">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Código</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Estado</th>
                        <th>Tipo</th>
                        <th>Expediente</th>
                        <th>Juzgado</th>
                        <th>Fuero</th>

                    </tr>

                </thead>


                <tbody>

                <?php if ($resultado->num_rows > 0): ?>

                    <?php while ($audiencia = $resultado->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $audiencia["id_audiencia"]
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $audiencia["codigo"]
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo date(
                                    "d/m/Y",
                                    strtotime($audiencia["fecha"])
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo date(
                                    "H:i",
                                    strtotime($audiencia["hora"])
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $audiencia["estado"]
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $audiencia["tipo"]
                                );
                                ?>
                            </td>


                            <td>

                                <?php
                                echo htmlspecialchars(
                                    $audiencia["numero_expediente"] ?? ""
                                );
                                ?>

                                <br>

                                <?php
                                echo htmlspecialchars(
                                    $audiencia["caratula"] ?? ""
                                );
                                ?>

                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $audiencia["nombre_juzgado"] ?? ""
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $audiencia["fuero"] ?? ""
                                );
                                ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="9"
                            class="sin-registros">

                            No hay audiencias registradas.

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