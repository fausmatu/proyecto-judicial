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

    <title>Registrar cliente</title>

    <link rel="stylesheet" href="../estilos.css">

</head>

<body>

<div class="pagina">

    <div class="contenedor-formulario">

        <div class="encabezado-formulario">

            <h1>👥 Registrar cliente</h1>

            <p>Completar los datos del cliente</p>

        </div>


        <form action="cliente_guardar.php" method="POST" class="formulario">

            <label>Nombre</label>

            <input
                type="text"
                name="nombre"
                required
            >


            <label>Apellido</label>

            <input
                type="text"
                name="apellido"
                required
            >


            <label>DNI</label>

            <input
                type="text"
                name="dni"
                required
            >


            <label>Teléfono</label>

            <input
                type="text"
                name="telefono"
            >


            <label>Dirección</label>

            <input
                type="text"
                name="direccion"
            >


            <label>Email</label>

            <input
                type="email"
                name="email"
            >


            <div class="botones-formulario">

                <button type="submit" class="boton">
                    Guardar cliente
                </button>

                <a href="cliente_listar.php" class="boton-secundario">
                    Cancelar
                </a>

            </div>

        </form>


        <a href="../panel.php" class="volver-panel">
            ← Volver al inicio
        </a>

    </div>

</div>

</body>

</html>