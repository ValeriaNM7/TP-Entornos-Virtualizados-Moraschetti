
<?php

require_once "conexion.php";

// ***** IDENTIFICAR EL REGISTRO *****

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Identificador de registro inválido.");
}

// ***** ELIMINAR REGISTRO *****

$sql = "DELETE FROM produccion WHERE id = ?";

$consulta = $conexion->prepare($sql);

if (!$consulta) {
    die("Error al preparar la consulta: " . $conexion->error);
}

$consulta->bind_param("i", $id);

if ($consulta->execute()) {

    $consulta->close();
    $conexion->close();

    echo '<script>
        window.location.href = "index.php?eliminado=1#historial";
    </script>';
    exit;

} else {

    die("No se pudo eliminar el registro: " . $consulta->error);

}

?>
