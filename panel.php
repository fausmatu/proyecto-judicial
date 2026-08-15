<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: index.php");
    exit();
}

$nombre = $_SESSION["nombre"] ?? "Usuario";

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestión Judicial</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f8f5fa;
            color: #4d3b5f;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* MENÚ */

        .sidebar {
            width: 268px;
            min-height: 100vh;
            background: linear-gradient(180deg, #654a76, #85698f);
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            padding: 20px 0;
        }

        .logo {
            text-align: center;
            padding: 0 20px 30px;
        }

        .logo-icon {
            width: 76px;
            height: 76px;
            margin: 0 auto 20px;
            border-radius: 20px;
            background: rgba(255,255,255,0.18);
            border: 1px solid rgba(255,255,255,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
        }

        .logo h2 {
            font-size: 12px;
            letter-spacing: 3px;
            font-weight: bold;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 20px 20px;
        }

        .menu a {
            text-decoration: none;
            color: white;
            padding: 17px 22px;
            border-radius: 15px;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            transition: 0.2s;
        }

        .menu a:hover,
        .menu a.activo {
            background: rgba(255,255,255,0.18);
        }

        .menu a.activo {
            border-left: 4px solid white;
        }

        .cerrar-sesion {
            position: absolute;
            bottom: 25px;
            left: 25px;
            color: white;
            text-decoration: none;
            font-size: 15px;
        }

        /* CONTENIDO */

        .contenido {
            margin-left: 268px;
            width: calc(100% - 268px);
            min-height: 100vh;
        }

        .barra-superior {
            height: 80px;
            background: #ffffff;
            border-bottom: 1px solid #e6dce9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 48px;
        }

        .titulo-superior h2 {
            font-size: 23px;
            letter-spacing: 1px;
            color: #594366;
        }

        .titulo-superior p {
            margin-top: 5px;
            font-size: 12px;
            letter-spacing: 3px;
            color: #9b88a5;
        }

        .usuario-superior {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .usuario-icono {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #eee4f2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .usuario-texto small {
            display: block;
            color: #9a8aa2;
            font-size: 10px;
            letter-spacing: 2px;
        }

        .usuario-texto strong {
            display: block;
            color: #51415d;
            margin-top: 3px;
        }

        /* BIENVENIDA */

        .contenido-principal {
            padding: 48px;
        }

        .bienvenida {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 40px;
        }

        .bienvenida-icono {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: #eee3f2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 31px;
        }

        .bienvenida h1 {
            color: #4e3b5c;
            font-size: 30px;
            margin-bottom: 5px;
        }

        .bienvenida p {
            color: #8b7896;
            font-size: 16px;
        }

        /* TARJETAS */

        .tarjetas {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }

        .tarjeta {
            min-height: 162px;
            background: white;
            border: 1px solid #e7dfea;
            border-radius: 24px;
            padding: 28px;
            display: flex;
            align-items: center;
            gap: 22px;
            text-decoration: none;
            color: inherit;
            box-shadow: 0 10px 25px rgba(83, 60, 96, 0.06);
            transition: 0.2s;
        }

        .tarjeta:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(83, 60, 96, 0.12);
        }

        .tarjeta-icono {
            width: 64px;
            height: 64px;
            min-width: 64px;
            border-radius: 18px;
            background: #eee3f2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .tarjeta-contenido {
            flex: 1;
        }

        .tarjeta h3 {
            color: #4f3b5d;
            font-size: 20px;
            margin-bottom: 7px;
        }

        .tarjeta p {
            color: #8b7896;
            font-size: 14px;
        }

        .flecha {
            font-size: 30px;
            color: #9471a5;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {

            .sidebar {
                width: 220px;
            }

            .contenido {
                margin-left: 220px;
                width: calc(100% - 220px);
            }

            .tarjetas {
                grid-template-columns: 1fr;
            }

            .contenido-principal {
                padding: 30px;
            }

        }

    </style>

</head>

<body>

<div class="layout">


    <!-- MENÚ LATERAL -->

    <aside class="sidebar">

        <div class="logo">

            <div class="logo-icon">
                ⚖️
            </div>

            <h2>
                ESTUDIO JURÍDICO
            </h2>

        </div>


        <nav class="menu">

            <a href="panel.php" class="activo">
                ⌂
                <span>Inicio</span>
            </a>

            <a href="abogado/abogado_listar.php">
                👨‍⚖️
                <span>Abogados</span>
            </a>

            <a href="cliente/cliente_listar.php">
                👥
                <span>Clientes</span>
            </a>

            <a href="expediente/expediente_listar.php">
                📁
                <span>Expedientes</span>
            </a>

            <a href="juzgado/juzgado_listar.php">
                🏛️
                <span>Juzgados</span>
            </a>

            <!-- AUDIENCIAS -->

            <a href="audiencia/audiencia_listar.php">
                📅
                <span>Audiencias</span>
            </a>

            <a href="panel.php#">
                👤
                <span>Usuario</span>
            </a>

        </nav>


        <a href="cerrar_sesion.php" class="cerrar-sesion">
            ↪ &nbsp; Cerrar sesión
        </a>

    </aside>


    <!-- CONTENIDO -->

    <main class="contenido">


        <!-- BARRA SUPERIOR -->

        <header class="barra-superior">

            <div class="titulo-superior">

                <h2>
                    GESTIÓN JUDICIAL
                </h2>

                <p>
                    ESTUDIO JURÍDICO
                </p>

            </div>


            <div class="usuario-superior">

                <div class="usuario-icono">
                    👤
                </div>

                <div class="usuario-texto">

                    <small>
                        USUARIO
                    </small>

                    <strong>
                        <?php echo htmlspecialchars($nombre); ?>
                    </strong>

                </div>

            </div>

        </header>


        <!-- CONTENIDO PRINCIPAL -->

        <div class="contenido-principal">


            <!-- BIENVENIDA -->

            <section class="bienvenida">

                <div class="bienvenida-icono">
                    ⚖️
                </div>

                <div>

                    <h1>
                        Bienvenido al Sistema Judicial
                    </h1>

                    <p>
                        Gestión y administración del estudio jurídico
                    </p>

                </div>

            </section>


            <!-- TARJETAS -->

            <section class="tarjetas">


                <!-- ABOGADOS -->

                <a
                    href="abogado/abogado_listar.php"
                    class="tarjeta"
                >

                    <div class="tarjeta-icono">
                        👨‍⚖️
                    </div>

                    <div class="tarjeta-contenido">

                        <h3>
                            Abogados
                        </h3>

                        <p>
                            Administrar abogados
                        </p>

                    </div>

                    <div class="flecha">
                        →
                    </div>

                </a>


                <!-- CLIENTES -->

                <a
                    href="cliente/cliente_listar.php"
                    class="tarjeta"
                >

                    <div class="tarjeta-icono">
                        👥
                    </div>

                    <div class="tarjeta-contenido">

                        <h3>
                            Clientes
                        </h3>

                        <p>
                            Administrar clientes
                        </p>

                    </div>

                    <div class="flecha">
                        →
                    </div>

                </a>


                <!-- EXPEDIENTES -->

                <a
                    href="expediente/expediente_listar.php"
                    class="tarjeta"
                >

                    <div class="tarjeta-icono">
                        📁
                    </div>

                    <div class="tarjeta-contenido">

                        <h3>
                            Expedientes
                        </h3>

                        <p>
                            Administrar expedientes
                        </p>

                    </div>

                    <div class="flecha">
                        →
                    </div>

                </a>


                <!-- JUZGADOS -->

                <a
                    href="juzgado/juzgado_listar.php"
                    class="tarjeta"
                >

                    <div class="tarjeta-icono">
                        🏛️
                    </div>

                    <div class="tarjeta-contenido">

                        <h3>
                            Juzgados
                        </h3>

                        <p>
                            Administrar juzgados
                        </p>

                    </div>

                    <div class="flecha">
                        →
                    </div>

                </a>


                <!-- AUDIENCIAS -->

                <a
                    href="audiencia/audiencia_listar.php"
                    class="tarjeta"
                >

                    <div class="tarjeta-icono">
                        📅
                    </div>

                    <div class="tarjeta-contenido">

                        <h3>
                            Audiencias
                        </h3>

                        <p>
                            Administrar audiencias
                        </p>

                    </div>

                    <div class="flecha">
                        →
                    </div>

                </a>


            </section>

        </div>

    </main>

</div>

</body>

</html>