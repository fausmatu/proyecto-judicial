<?php

session_start();

include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $mensaje = "Debe completar todos los campos.";

    } else {

        $sql = "SELECT nombre, apellido, email, password
                FROM usuarios
                WHERE email = ?";

        $stmt = $conexion->prepare($sql);

        if ($stmt === false) {
            die("Error en la consulta: " . $conexion->error);
        }

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {

            $usuario = $resultado->fetch_assoc();

            if (password_verify($password, $usuario["password"])) {


                $_SESSION["id_usuario"] = $usuario["email"];
                $_SESSION["nombre"] = $usuario["nombre"];
                $_SESSION["apellido"] = $usuario["apellido"];
                $_SESSION["email"] = $usuario["email"];

                header("Location: panel.php");
                exit();

            } else {

                $mensaje = "La contraseña es incorrecta.";

            }

        } else {

            $mensaje = "No existe un usuario con ese correo.";

        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión | Sistema Judicial</title>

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

        <?php if ($mensaje !== ""): ?>

            <div class="mensaje-registro">

                <?php echo htmlspecialchars($mensaje); ?>

            </div>

        <?php endif; ?>

        <form
            method="POST"
            class="login-formulario"
        >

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