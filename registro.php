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

    <title>Crear cuenta | Sistema Judicial</title>

    <link rel="stylesheet" href="estilos.css">

</head>

<body>

<div class="login-pagina">

    <div class="login-contenedor registro-contenedor">

        <div class="login-logo">
            ⚖️
        </div>

        <div class="login-titulo">

            <h1>Sistema Judicial</h1>

            <p>Nuevo usuario</p>

        </div>

        <div class="login-separador"></div>

        <div class="login-bienvenida">

            <h2>Crear cuenta</h2>

            <p>
                Completá los datos para registrarte.
            </p>

        </div>

        <form
            action="registrar_usuario.php"
            method="POST"
            class="login-formulario"
        >

            <div class="registro-fila">

                <div class="campo-login">

                    <label for="nombre">
                        Nombre
                    </label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        placeholder="Ingrese su nombre"
                        required
                    >

                </div>

                <div class="campo-login">

                    <label for="apellido">
                        Apellido
                    </label>

                    <input
                        type="text"
                        id="apellido"
                        name="apellido"
                        placeholder="Ingrese su apellido"
                        required
                    >

                </div>

            </div>

            <div class="campo-login">

                <label for="email">
                    Correo electrónico
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Ingrese su correo"
                    required
                >

            </div>

            <div class="campo-login">

                <label for="password">
                    Contraseña
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Ingrese su contraseña"
                    required
                >

            </div>

            <button
                type="submit"
                class="boton-login"
            >
                Crear cuenta
            </button>

        </form>

        <div class="registro-login">

            <p>
                ¿Ya tenés una cuenta?
            </p>

            <a href="index.php">
                Volver al inicio de sesión
            </a>

        </div>

        <div class="login-pie">

            Sistema de Gestión Judicial

        </div>

    </div>

</div>

</body>

</html>