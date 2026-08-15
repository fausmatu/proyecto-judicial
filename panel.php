<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: index.php");
    exit();
}

$nombre = $_SESSION["nombre"] ?? "Usuario";
$apellido = $_SESSION["apellido"] ?? "";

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

<div class="sistema">

  

    <aside class="sidebar">

        <div class="logo">

            <div class="logo-icon">
                ⚖️
            </div>

            <span>ESTUDIO JURÍDICO</span>

        </div>


        <nav class="menu">

            <a href="panel.php" class="activo">

                <span class="icono">⌂</span>

                <span>Inicio</span>

            </a>


            <a href="abogado/abogado_listar.php">

                <span class="icono">👨‍⚖️</span>

                <span>Abogados</span>

            </a>


            <a href="cliente/cliente_listar.php">

                <span class="icono">👥</span>

                <span>Clientes</span>

            </a>


            <a href="expediente/expediente_listar.php">

                <span class="icono">📁</span>

                <span>Expedientes</span>

            </a>


            <a href="juzgado/juzgado_listar.php">

                <span class="icono">🏛️</span>

                <span>Juzgados</span>

            </a>
                    <a href="audiencia/audiencia_listar.php">
                        📅 Audiencias
                    </a>

            <a href="#">

                <span class="icono">👤</span>

                <span>Usuario</span>

            </a>

        </nav>


        <div class="menu-abajo">

            <a href="cerrar_sesion.php">

                <span class="icono">↪</span>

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
                    👤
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


        

        <section class="inicio">

            <div class="titulo-inicio">

                <span>⚖️</span>

                <div>

                    <h1>Bienvenido al Sistema Judicial</h1>

                    <p>
                        Gestión y administración del estudio jurídico
                    </p>

                </div>

            </div>


            <div class="tarjetas">


                

                <a href="abogado/abogado_listar.php"
                   class="tarjeta">

                    <div class="tarjeta-icono">
                        👨‍⚖️
                    </div>

                    <div class="tarjeta-texto">

                        <h3>Abogados</h3>

                        <p>
                            Administrar abogados
                        </p>

                    </div>

                    <span class="flecha">→</span>

                </a>


            

                <a href="cliente/cliente_listar.php"
                   class="tarjeta">

                    <div class="tarjeta-icono">
                        👥
                    </div>

                    <div class="tarjeta-texto">

                        <h3>Clientes</h3>

                        <p>
                            Administrar clientes
                        </p>

                    </div>

                    <span class="flecha">→</span>

                </a>


                

                <a href="expediente/expediente_listar.php"
                   class="tarjeta">

                    <div class="tarjeta-icono">
                        📁
                    </div>

                    <div class="tarjeta-texto">

                        <h3>Expedientes</h3>

                        <p>
                            Administrar expedientes
                        </p>

                    </div>

                    <span class="flecha">→</span>

                </a>


                

                <a href="juzgado/juzgado_listar.php"
                   class="tarjeta">

                    <div class="tarjeta-icono">
                        🏛️
                    </div>

                    <div class="tarjeta-texto">

                        <h3>Juzgados</h3>

                        <p>
                            Administrar juzgados
                        </p>

                    </div>

                    <span class="flecha">→</span>

                </a>


          

                <a href="#"
                   class="tarjeta">

                    <div class="tarjeta-icono">
                        👤
                    </div>

                    <div class="tarjeta-texto">

                        <h3>Usuario</h3>

                        <p>
                            Administrar usuario
                        </p>

                    </div>

                    <span class="flecha">→</span>

                </a>


            </div>

        </section>

    </main>

</div>

</body>

</html>