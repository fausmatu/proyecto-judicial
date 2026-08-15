<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../index.php");
    exit();
}

include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: expediente_agregar.php");
    exit();
}


$numero = trim($_POST["numero"] ?? "");
$caratula = trim($_POST["caratula"] ?? "");

$id_cliente = intval($_POST["id_cliente"] ?? 0);
$id_abogado = intval($_POST["id_abogado"] ?? 0);

$fuero = trim($_POST["fuero"] ?? "");


if (
    $numero === "" ||
    $caratula === "" ||
    $id_cliente <= 0 ||
    $id_abogado <= 0 ||
    $fuero === ""
) {
    die("Faltan completar datos del expediente.");
}


/*
    BUSCAR EL JUZGADO DEL FUERO
    QUE TENGA MENOS EXPEDIENTES
*/

$sql_juzgado = "
    SELECT 
        j.id_juzgado,
        j.nombre,
        COUNT(e.id_expediente) AS cantidad_expedientes

    FROM juzgado j

    LEFT JOIN expediente e
        ON j.id_juzgado = e.id_juzgado

    WHERE j.fuero = ?

    GROUP BY j.id_juzgado, j.nombre

    ORDER BY cantidad_expedientes ASC, j.id_juzgado ASC

    LIMIT 1
";


$stmt_juzgado = $conexion->prepare($sql_juzgado);

if (!$stmt_juzgado) {
    die("Error al preparar el sorteo: " . $conexion->error);
}

$stmt_juzgado->bind_param("s", $fuero);

$stmt_juzgado->execute();

$resultado_juzgado = $stmt_juzgado->get_result();


if ($resultado_juzgado->num_rows === 0) {

    $stmt_juzgado->close();

    die(
        "No hay ningún juzgado registrado para el fuero seleccionado."
    );
}


$juzgado = $resultado_juzgado->fetch_assoc();

$id_juzgado = intval($juzgado["id_juzgado"]);

$stmt_juzgado->close();


/*
    GUARDAR EXPEDIENTE
*/

$sql = "
    INSERT INTO expediente
    (
        numero,
        caratula,
        id_cliente,
        id_abogado,
        id_juzgado
    )

    VALUES (?, ?, ?, ?, ?)
";


$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error al preparar la consulta: " . $conexion->error);
}


$stmt->bind_param(
    "ssiii",
    $numero,
    $caratula,
    $id_cliente,
    $id_abogado,
    $id_juzgado
);


if (!$stmt->execute()) {

    die(
        "Error al guardar el expediente: " .
        $stmt->error
    );
}


$id_expediente = $conexion->insert_id;


/*
    REGISTRAR AL ABOGADO COMO
    ABOGADO DEL EXPEDIENTE
*/

$sql_relacion = "
    INSERT INTO expediente_abogado
    (
        id_expediente,
        id_abogado
    )

    VALUES (?, ?)
";


$stmt_relacion = $conexion->prepare($sql_relacion);

if (!$stmt_relacion) {
    die(
        "El expediente fue guardado, pero no se pudo crear " .
        "la relación con el abogado: " .
        $conexion->error
    );
}


$stmt_relacion->bind_param(
    "ii",
    $id_expediente,
    $id_abogado
);


if (!$stmt_relacion->execute()) {

    die(
        "El expediente fue guardado, pero no se pudo " .
        "registrar al abogado: " .
        $stmt_relacion->error
    );
}


$stmt_relacion->close();

$stmt->close();


header("Location: expediente_listar.php");

exit();

?>