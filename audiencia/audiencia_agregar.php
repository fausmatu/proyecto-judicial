<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php");
    exit();
}

include("../conexion.php");

$expedientes = $conexion->query(
    "SELECT id_expediente, numero, caratula
     FROM expediente
     ORDER BY id_expediente DESC"
);

$juzgados = $conexion->query(
    "SELECT id_juzgado, nombre, fuero
     FROM juzgado
     ORDER BY nombre"
);

if (!$expedientes || !$juzgados) {
    die("Error al cargar los datos: " . $conexion->error);
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar audiencia | Sistema Judicial</title>

    <link rel="stylesheet" href="../estilos.css">

</head>

<body>

<div class="pagina">

    <div class="contenedor-formulario">

        <div class="encabezado-formulario">

            <h1>📅 Registrar audiencia</h1>

            <p>Completar los datos de la audiencia</p>

        </div>


        <form
            action="audiencia_guardar.php"
            method="POST"
            class="formulario"
        >


            <label for="codigo">
                Código
            </label>

            <input
                type="text"
                id="codigo"
                name="codigo"
                placeholder="Ej: AUD-001"
                required
            >


            <label for="fecha">
                Fecha
            </label>

            <input
                type="date"
                id="fecha"
                name="fecha"
                required
            >


            <label for="hora">
                Hora
            </label>

            <input
                type="time"
                id="hora"
                name="hora"
                required
            >


            <label for="estado">
                Estado
            </label>

            <select
                id="estado"
                name="estado"
                required
            >

                <option value="">
                    Seleccionar estado
                </option>

                <option value="Pendiente">
                    Pendiente
                </option>

                <option value="Realizada">
                    Realizada
                </option>

                <option value="Suspendida">
                    Suspendida
                </option>

            </select>


            <label for="tipo">
                Tipo de audiencia
            </label>

            <select
                id="tipo"
                name="tipo"
                required
            >

                <option value="">
                    Seleccionar tipo
                </option>

                <option value="Mediación">
                    Mediación
                </option>

                <option value="Testimonial">
                    Testimonial
                </option>

                <option value="Sentencia">
                    Sentencia
                </option>

            </select>


            <label for="id_expediente">
                Expediente
            </label>

            <select
                id="id_expediente"
                name="id_expediente"
                required
            >

                <option value="">
                    Seleccionar expediente
                </option>

                <?php while ($expediente = $expedientes->fetch_assoc()): ?>

                    <option
                        value="<?php echo $expediente["id_expediente"]; ?>"
                    >

                        <?php

                        echo htmlspecialchars(
                            $expediente["numero"] .
                            " - " .
                            $expediente["caratula"]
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

                    <option
                        value="<?php echo $juzgado["id_juzgado"]; ?>"
                    >

                        <?php

                        echo htmlspecialchars(
                            $juzgado["nombre"] .
                            " - " .
                            $juzgado["fuero"]
                        );

                        ?>

                    </option>

                <?php endwhile; ?>

            </select>


            <button
                type="submit"
                class="boton"
            >
                📅 Registrar audiencia
            </button>


        </form>


        <a
            href="audiencia_listar.php"
            class="volver-panel"
        >
            ← Volver a audiencias
        </a>

    </div>

</div>

</body>

</html>