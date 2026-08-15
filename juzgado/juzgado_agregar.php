<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar juzgado | Sistema Judicial</title>

    <link rel="stylesheet" href="../estilos.css">

</head>

<body>

<div class="pagina">

    <div class="contenedor-formulario">

        <div class="encabezado-formulario">

            <h1>🏛️ Registrar juzgado</h1>

            <p>Completar los datos del juzgado</p>

        </div>


        <form action="juzgado_guardar.php" method="POST" class="formulario">


            <label for="codigo">
                Código
            </label>

            <input
                type="text"
                id="codigo"
                name="codigo"
                required
            >


            <label for="nombre">
                Nombre
            </label>

            <input
                type="text"
                id="nombre"
                name="nombre"
                required
            >


            <label for="direccion">
                Dirección
            </label>

            <input
                type="text"
                id="direccion"
                name="direccion"
                required
            >


            <label for="juez_cargo">
                Juez a cargo
            </label>

            <input
                type="text"
                id="juez_cargo"
                name="juez_cargo"
                required
            >


            <label for="fuero">
                Fuero
            </label>

            <select
                id="fuero"
                name="fuero"
                required
            >

                <option value="">
                    Seleccionar fuero
                </option>

                <option value="Civil y Comercial">
                    Civil y Comercial
                </option>

                <option value="Penal">
                    Penal
                </option>

                <option value="Laboral">
                    Laboral
                </option>

                <option value="Familia">
                    Familia
                </option>

            </select>


            <button type="submit" class="boton">
                Guardar juzgado
            </button>


        </form>


        <a href="juzgado_listar.php" class="volver-panel">
            ← Volver a juzgados
        </a>

    </div>

</div>

</body>

</html>