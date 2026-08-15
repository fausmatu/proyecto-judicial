<?php
session_start();

if (isset($_SESSION["id_usuario"])) {
    header("Location: panel.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistema Judicial</title>

    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<div class="login-pagina">

    <div class="login-contenedor">

        <div class="login-logo">
            ⚖️
        </div>

        <div class="login-titulo">
            <h1>Sistema Judicial</h1>
            <p>Gestión judicial</p>
        </div>

        <div class="login-separador"></div>

        <div class="login-bienvenida">
            <h2>Bienvenido</h2>

            <p>
                Ingresá al sistema para administrar
                la información judicial.
            </p>
        </div>

        <form action="login.php" method="POST" class="login-formulario">

            <div class="campo-login">

                <label>Correo electrónico</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Ingrese su correo"
                    required
                >

            </div>

            <div class="campo-login">

                <label>Contraseña</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Ingrese su contraseña"
                    required
                >

            </div>

            <button
                type="submit"
                name="ingresar"
                class="boton-login"
            >
                Ingresar al sistema
            </button>

        </form>

        <div class="registro-login">

            <p>¿No tenés una cuenta?</p>

            <a href="registro.php">
                Crear una cuenta
            </a>

        </div>

        <div class="login-pie">

            Sistema de Gestión Judicial

        </div>

    </div>

</div>

</body>
</html>