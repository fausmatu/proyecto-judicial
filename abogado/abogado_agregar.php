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

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Registrar abogado</title>

    <link rel="stylesheet" href="../estilos.css">

</head>

<body>

<div class="pagina">

    <div class="contenedor-formulario">

        <div class="encabezado-formulario">

            <h1>👨‍⚖️ Registrar abogado</h1>

            <p>
                Completar los datos del abogado
            </p>

        </div>


        <form action="abogado_guardar.php"
              method="POST"
              class="formulario">


            <label>Nombre</label>

            <input type="text"
                   name="nombre"
                   required>


            <label>Apellido</label>

            <input type="text"
                   name="apellido"
                   required>


            <label>Matrícula</label>

            <input type="text"
                   name="matricula"
                   required>


            <label>Teléfono</label>

            <input type="text"
                   name="telefono">


            <label>Email</label>

            <input type="email"
                   name="email">


            <div class="botones-formulario">

                <button type="submit"
                        class="boton">

                    Guardar abogado

                </button>

                <a href="abogado_listar.php"
                   class="boton-secundario">

                    Cancelar

                </a>

            </div>

        </form>


        <a href="../panel.php"
           class="volver-panel">

            ← Volver al inicio

        </a>

    </div>

</div>

</body>

</html>