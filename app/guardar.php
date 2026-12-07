
<?php

require_once "conexion.php";

// ***** RECIBIR LOS DATOS DEL FORMULARIO *****

$fecha = $_POST["fecha"] ?? "";
$cantidad_huevos = filter_input(INPUT_POST, "cantidad_huevos", FILTER_VALIDATE_INT);
$observaciones = trim($_POST["observaciones"] ?? "");

// ***** VALIDAR LOS DATOS *****

if (
    $fecha === "" ||
    $cantidad_huevos === false ||
    $cantidad_huevos === null ||
    $cantidad_huevos < 0
) {
    die("Los datos ingresados no son válidos.");
}

// ***** GUARDAR PRODUCCIÓN *****

$sql = "INSERT INTO produccion (fecha, cantidad_huevos, observaciones)
        VALUES (?, ?, ?)";

$consulta = $conexion->prepare($sql);

if (!$consulta) {
    die("Error al preparar la consulta: " . $conexion->error);
}

$consulta->bind_param("sis", $fecha, $cantidad_huevos, $observaciones);

if ($consulta->execute()) {

    $consulta->close();
    $conexion->close();

    echo '<script>
        window.location.href = "index.php?guardado=1#registro";
    </script>';
    exit;

}

 else {

    die("Error al guardar la producción: " . $consulta->error);

}

?>

