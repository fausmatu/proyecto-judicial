<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php");
    exit();
}

include("../conexion.php");

$clientes = $conexion->query(
    "SELECT id_cliente, nombre, apellido FROM cliente ORDER BY nombre, apellido"
);

$abogados = $conexion->query(
    "SELECT id_abogado, nombre, apellido FROM abogados ORDER BY nombre, apellido"
);

$juzgados = $conexion->query(
    "SELECT id_juzgado, nombre FROM juzgado ORDER BY nombre"
);

if (!$clientes || !$abogados || !$juzgados) {
    die("Error al cargar los datos: " . $conexion->error);
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar expediente | Sistema Judicial</title>

    <link rel="stylesheet" href="../estilos.css">

</head>

<body>

<div class="pagina">

    <div class="contenedor-formulario">

        <div class="encabezado-formulario">

            <h1>📁 Registrar expediente</h1>

            <p>Completar los datos del expediente</p>

        </div>

        <form action="expediente_guardar.php" method="POST" class="formulario">

            <label for="numero">
                Número de expediente
            </label>

            <input
                type="text"
                id="numero"
                name="numero"
                required
            >


            <label for="caratula">
                Carátula
            </label>

            <input
                type="text"
                id="caratula"
                name="caratula"
                required
            >


            <label for="id_cliente">
                Cliente
            </label>

            <select
                id="id_cliente"
                name="id_cliente"
                required
            >

                <option value="">
                    Seleccionar cliente
                </option>

                <?php while ($cliente = $clientes->fetch_assoc()): ?>

                    <option value="<?php echo $cliente["id_cliente"]; ?>">

                        <?php
                        echo htmlspecialchars(
                            $cliente["nombre"] . " " .
                            $cliente["apellido"]
                        );
                        ?>

                    </option>

                <?php endwhile; ?>

            </select>


            <label for="id_abogado">
                Abogado
            </label>

            <select
                id="id_abogado"
                name="id_abogado"
                required
            >

                <option value="">
                    Seleccionar abogado
                </option>

                <?php while ($abogado = $abogados->fetch_assoc()): ?>

                    <option value="<?php echo $abogado["id_abogado"]; ?>">

                        <?php
                        echo htmlspecialchars(
                            $abogado["nombre"] . " " .
                            $abogado["apellido"]
                        );
                        ?>

                    </option>

                <?php endwhile; ?>

            </select>


            <label for="id_juzgado">
                Juzgado
            </label>

            <select
                id="id_juzgado"
                name="id_juzgado"
                required
            >

                <option value="">
                    Seleccionar juzgado
                </option>

                <?php while ($juzgado = $juzgados->fetch_assoc()): ?>

                    <option value="<?php echo $juzgado["id_juzgado"]; ?>">

                        <?php
                        echo htmlspecialchars(
                            $juzgado["nombre"]
                        );
                        ?>

                    </option>

                <?php endwhile; ?>

            </select>


            <button type="submit" class="boton">
                Guardar expediente
            </button>

        </form>

        <a href="expediente_listar.php" class="volver-panel">
            ← Volver a expedientes
        </a>

    </div>

</div>

</body>

</html>