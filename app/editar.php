
<?php

require_once "conexion.php";

// ***** IDENTIFICAR EL REGISTRO *****

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Identificador de registro inválido.");
}

// ***** BUSCAR LOS DATOS *****

$sql = "SELECT id, fecha, cantidad_huevos, observaciones
        FROM produccion
        WHERE id = ?";

$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $id);
$consulta->execute();

$resultado = $consulta->get_result();
$registro = $resultado->fetch_assoc();

$consulta->close();

if (!$registro) {
    die("No se encontró el registro solicitado.");
}

$conexion->close();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar producción | Avícola</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<div class="app">

    <main class="contenido">

        <header class="barra-superior">
            <div>
                <span class="sobre-titulo">GESTIÓN AVÍCOLA</span>
                <h1>Editar producción</h1>
            </div>
        </header>

        <section class="bloque panel-formulario">

            <div class="titulo-seccion">
                <div>
                    <h2>Modificar registro N.º <?php echo (int) $registro["id"]; ?></h2>
                    <p>Corregí los datos que necesites</p>
                </div>
            </div>

            <form action="actualizar.php" method="POST">

                <input type="hidden" name="id"
                    value="<?php echo (int) $registro["id"]; ?>">

                <div class="campos-formulario">

                    <div>
                        <label for="fecha">Fecha de producción</label>
                        <input type="date" id="fecha" name="fecha"
                            value="<?php echo htmlspecialchars($registro["fecha"]); ?>"
                            required>
                    </div>

                    <div>
                        <label for="cantidad_huevos">Cantidad de huevos</label>
                        <input type="number" id="cantidad_huevos"
                            name="cantidad_huevos" min="0" required
                            value="<?php echo (int) $registro["cantidad_huevos"]; ?>">
                    </div>

                    <div class="campo-completo">
                        <label for="observaciones">Observaciones</label>
                        <textarea id="observaciones" name="observaciones"><?php
                            echo htmlspecialchars($registro["observaciones"] ?? "", ENT_QUOTES, "UTF-8");
                        ?></textarea>
                    </div>

                </div>

                <button type="submit">Guardar cambios</button>

                <a href="index.php#historial" class="enlace-limpiar">
                    Cancelar y volver
                </a>

            </form>

        </section>

    </main>

</div>

</body>
</html>
