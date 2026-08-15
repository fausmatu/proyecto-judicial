<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: index.php");
    exit();
}

$nombre = $_SESSION["nombre"] ?? "Usuario";
$apellido = $_SESSION["apellido"] ?? "";
$rol = $_SESSION["rol"] ?? "";

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sistema Judicial</title>

    <link rel="stylesheet" href="estilos.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="sistema">

    <!-- MENÚ LATERAL -->

    <aside class="sidebar">

        <div class="logo">

            <div class="logo-icon">
                <i class="fa-solid fa-scale-balanced"></i>
            </div>

            <h2>DREWES & DREWES</h2>

            <span>ESTUDIO JURÍDICO</span>

        </div>


        <!-- MENÚ -->

        <nav class="menu">

            <a href="panel.php" class="activo">

                <i class="fa-solid fa-house"></i>

                <span>Inicio</span>

            </a>


            <a href="abogado_listar.php">

                <i class="fa-solid fa-user-tie"></i>

                <span>Abogados</span>

            </a>


            <a href="cliente_listar.php">

                <i class="fa-solid fa-users"></i>

                <span>Clientes</span>

            </a>


            <a href="expediente_listar.php">

                <i class="fa-solid fa-folder-open"></i>

                <span>Expedientes</span>

            </a>


            <a href="juzgado_listar.php">

                <i class="fa-solid fa-landmark"></i>

                <span>Juzgados</span>

            </a>


            <a href="usuarios.php">

                <i class="fa-solid fa-circle-user"></i>

                <span>Usuario</span>

            </a>

        </nav>


        <!-- CERRAR SESIÓN -->

        <div class="menu-abajo">

            <a href="cerrar_sesion.php">

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>Cerrar sesión</span>

            </a>

        </div>

    </aside>


    <!-- CONTENIDO -->

    <main class="contenido">


        <!-- ENCABEZADO -->

        <header class="header">

            <div class="marca-header">

                <span>GESTIÓN JUDICIAL</span>

                <small>ESTUDIO JURÍDICO</small>

            </div>


            <div class="usuario">

                <div class="usuario-icono">

                    <i class="fa-solid fa-user"></i>

                </div>


                <div class="usuario-info">

                    <small>USUARIO</small>

                    <strong>

                        <?php

                        echo htmlspecialchars(
                            trim($nombre . " " . $apellido)
                        );

                        ?>

                    </strong>

                </div>

            </div>

        </header>


        <!-- INICIO -->

        <section class="inicio">

            <div class="tarjetas">


                <!-- ABOGADOS -->

                <a href="abogado_listar.php"
                   class="tarjeta">

                    <div class="tarjeta-icono">

                        <i class="fa-solid fa-user-tie"></i>

                    </div>


                    <div>

                        <h3>Abogados</h3>

                        <p>
                            Administrar abogados
                        </p>

                    </div>


                    <i class="fa-solid fa-arrow-right flecha"></i>

                </a>


                <!-- CLIENTES -->

                <a href="cliente_listar.php"
                   class="tarjeta">

                    <div class="tarjeta-icono">

                        <i class="fa-solid fa-users"></i>

                    </div>


                    <div>

                        <h3>Clientes</h3>

                        <p>
                            Administrar clientes
                        </p>

                    </div>


                    <i class="fa-solid fa-arrow-right flecha"></i>

                </a>


                <!-- EXPEDIENTES -->

                <a href="expediente_listar.php"
                   class="tarjeta">

                    <div class="tarjeta-icono">

                        <i class="fa-solid fa-folder-open"></i>

                    </div>


                    <div>

                        <h3>Expedientes</h3>

                        <p>
                            Administrar expedientes
                        </p>

                    </div>


                    <i class="fa-solid fa-arrow-right flecha"></i>

                </a>


                <!-- JUZGADOS -->

                <a href="juzgado_listar.php"
                   class="tarjeta">

                    <div class="tarjeta-icono">

                        <i class="fa-solid fa-landmark"></i>

                    </div>


                    <div>

                        <h3>Juzgados</h3>

                        <p>
                            Administrar juzgados
                        </p>

                    </div>


                    <i class="fa-solid fa-arrow-right flecha"></i>

                </a>


                <!-- USUARIO -->

                <a href="usuarios.php"
                   class="tarjeta">

                    <div class="tarjeta-icono">

                        <i class="fa-solid fa-circle-user"></i>

                    </div>


                    <div>

                        <h3>Usuario</h3>

                        <p>
                            Administrar usuario
                        </p>

                    </div>


                    <i class="fa-solid fa-arrow-right flecha"></i>

                </a>


            </div>

        </section>

    </main>

</div>

</body>

</html>