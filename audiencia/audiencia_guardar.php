<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php");
    exit();
}

include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: audiencia_agregar.php");
    exit();
}


$codigo = trim($_POST["codigo"] ?? "");
$fecha = $_POST["fecha"] ?? "";
$hora = $_POST["hora"] ?? "";
$estado = trim($_POST["estado"] ?? "");
$tipo = trim($_POST["tipo"] ?? "");

$id_expediente = intval($_POST["id_expediente"] ?? 0);
$id_juzgado = intval($_POST["id_juzgado"] ?? 0);


if (
    $codigo === "" ||
    $fecha === "" ||
    $hora === "" ||
    $estado === "" ||
    $tipo === "" ||
    $id_expediente <= 0 ||
    $id_juzgado <= 0
) {

    die("Debe completar todos los campos.");

}


/*
    VALIDAR QUE EL JUZGADO
    NO TENGA OTRA AUDIENCIA
    EN LA MISMA FECHA Y HORA
*/

$sql_juzgado = "
    SELECT id_audiencia
    FROM audiencia
    WHERE id_juzgado = ?
    AND fecha = ?
    AND hora = ?
    AND estado <> 'Suspendida'
    LIMIT 1
";


$stmt_juzgado = $conexion->prepare($sql_juzgado);

if (!$stmt_juzgado) {
    die("Error al preparar la validación del juzgado: " . $conexion->error);
}


$stmt_juzgado->bind_param(
    "iss",
    $id_juzgado,
    $fecha,
    $hora
);


$stmt_juzgado->execute();

$resultado_juzgado = $stmt_juzgado->get_result();


if ($resultado_juzgado->num_rows > 0) {

    $stmt_juzgado->close();

    die(
        "No se puede registrar la audiencia. " .
        "El juzgado ya tiene otra audiencia en esa fecha y horario."
    );

}


$stmt_juzgado->close();


/*
    OBTENER EL ABOGADO DEL EXPEDIENTE
*/

$sql_abogado = "
    SELECT id_abogado
    FROM expediente
    WHERE id_expediente = ?
    LIMIT 1
";


$stmt_abogado = $conexion->prepare($sql_abogado);

if (!$stmt_abogado) {
    die("Error al buscar el abogado: " . $conexion->error);
}


$stmt_abogado->bind_param(
    "i",
    $id_expediente
);


$stmt_abogado->execute();

$resultado_abogado = $stmt_abogado->get_result();


if ($resultado_abogado->num_rows === 0) {

    $stmt_abogado->close();

    die(
        "No se encontró un abogado asociado al expediente."
    );

}


$datos_abogado = $resultado_abogado->fetch_assoc();

$id_abogado = intval($datos_abogado["id_abogado"]);

$stmt_abogado->close();


/*
    VALIDAR QUE EL ABOGADO
    NO TENGA OTRA AUDIENCIA
    EL MISMO DÍA Y HORA
*/

$sql_abogado_audiencia = "
    SELECT a.id_audiencia

    FROM audiencia a

    INNER JOIN expediente e
        ON a.id_expediente = e.id_expediente

    WHERE e.id_abogado = ?
    AND a.fecha = ?
    AND a.hora = ?
    AND a.estado <> 'Suspendida'

    LIMIT 1
";


$stmt_abogado_audiencia = $conexion->prepare(
    $sql_abogado_audiencia
);


if (!$stmt_abogado_audiencia) {
    die(
        "Error al preparar la validación del abogado: " .
        $conexion->error
    );
}


$stmt_abogado_audiencia->bind_param(
    "iss",
    $id_abogado,
    $fecha,
    $hora
);


$stmt_abogado_audiencia->execute();

$resultado_abogado_audiencia =
    $stmt_abogado_audiencia->get_result();


if ($resultado_abogado_audiencia->num_rows > 0) {

    $stmt_abogado_audiencia->close();

    die(
        "No se puede registrar la audiencia. " .
        "El abogado ya tiene otra audiencia " .
        "en esa fecha y horario."
    );

}


$stmt_abogado_audiencia->close();


/*
    GUARDAR AUDIENCIA
*/

$sql = "
    INSERT INTO audiencia
    (
        codigo,
        fecha,
        hora,
        estado,
        tipo,
        id_expediente,
        id_juzgado
    )

    VALUES (?, ?, ?, ?, ?, ?, ?)
";


$stmt = $conexion->prepare($sql);


if (!$stmt) {
    die(
        "Error al preparar el registro: " .
        $conexion->error
    );
}


$stmt->bind_param(
    "sssssii",
    $codigo,
    $fecha,
    $hora,
    $estado,
    $tipo,
    $id_expediente,
    $id_juzgado
);


if (!$stmt->execute()) {

    die(
        "Error al guardar la audiencia: " .
        $stmt->error
    );

}


$stmt->close();


header("Location: audiencia_listar.php");

exit();

?>