
<?php

require_once "conexion.php";

// ***** RECIBIR LOS DATOS *****

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$fecha = $_POST["fecha"] ?? "";
$cantidad = filter_input(INPUT_POST, "cantidad_huevos", FILTER_VALIDATE_INT);
$observaciones = trim($_POST["observaciones"] ?? "");

// ***** VALIDAR LOS DATOS *****

if (
    !$id ||
    $id <= 0 ||
    !$fecha ||
    $cantidad === false ||
    $cantidad === null ||
    $cantidad < 0
) {
    die("Los datos ingresados no son válidos.");
}

// ***** ACTUALIZAR REGISTRO *****

$sql = "UPDATE produccion
        SET fecha = ?, cantidad_huevos = ?, observaciones = ?
        WHERE id = ?";

$consulta = $conexion->prepare($sql);

if (!$consulta) {
    die("Error al preparar la consulta: " . $conexion->error);
}

$consulta->bind_param("sisi", $fecha, $cantidad, $observaciones, $id);

if ($consulta->execute()) {

    $consulta->close();
    $conexion->close();

    echo '<script>
        window.location.href = "index.php?editado=1#historial";
    </script>';
    exit;

} else {

    die("No se pudo actualizar el registro: " . $consulta->error);

}

?>
