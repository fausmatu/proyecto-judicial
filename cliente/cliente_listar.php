<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php");
    exit();
}

include("../conexion.php");

$sql = "SELECT * FROM cliente ORDER BY id_cliente DESC";

$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Clientes | Sistema Judicial</title>

    <link rel="stylesheet" href="../estilos.css">

</head>

<body>

<div class="pagina">

    <div class="contenedor-registros">

        <div class="encabezado-registros">

            <div>

                <h1>👥 Clientes</h1>

                <p>
                    Administración de clientes
                </p>

            </div>

            <a href="cliente_agregar.php"
               class="boton">

                + Registrar cliente

            </a>

        </div>


        <div class="tabla-contenedor">

            <table class="tabla">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>DNI</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Email</th>
                        <th>Acciones</th>

                    </tr>

                </thead>


                <tbody>

                <?php if ($resultado && $resultado->num_rows > 0): ?>

                    <?php while ($cliente = $resultado->fetch_assoc()): ?>

                        <tr>

                            <td><?php echo htmlspecialchars($cliente["id_cliente"]); ?></td>

                            <td><?php echo htmlspecialchars($cliente["nombre"]); ?></td>

                            <td><?php echo htmlspecialchars($cliente["apellido"]); ?></td>

                            <td><?php echo htmlspecialchars($cliente["dni"]); ?></td>

                            <td><?php echo htmlspecialchars($cliente["telefono"]); ?></td>

                            <td><?php echo htmlspecialchars($cliente["direccion"]); ?></td>

                            <td><?php echo htmlspecialchars($cliente["email"]); ?></td>

                            <td>

                                <a
                                    href="cliente_eliminar.php?id=<?php echo urlencode($cliente["id_cliente"]); ?>"
                                    class="boton-eliminar"
                                    onclick="return confirm('¿Eliminar este cliente?');"
                                >
                                    Eliminar
                                </a>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="8"
                            class="sin-registros">

                            No hay clientes registrados.

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>


        <a href="../panel.php"
           class="volver-panel">

            ← Volver al inicio

        </a>

    </div>

</div>

</body>

</html>