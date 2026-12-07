
<?php

require_once "conexion.php";

// ***** FILTROS DE FECHAS *****

$fechaDesde = $_GET["desde"] ?? "";
$fechaHasta = $_GET["hasta"] ?? "";

$filtro = "";
$parametros = [];
$tipos = "";

if ($fechaDesde !== "" && $fechaHasta !== "") {
    $filtro = "WHERE fecha BETWEEN ? AND ?";
    $parametros = [$fechaDesde, $fechaHasta];
    $tipos = "ss";
} elseif ($fechaDesde !== "") {
    $filtro = "WHERE fecha >= ?";
    $parametros = [$fechaDesde];
    $tipos = "s";
} elseif ($fechaHasta !== "") {
    $filtro = "WHERE fecha <= ?";
    $parametros = [$fechaHasta];
    $tipos = "s";
}

// ***** INDICADORES GENERALES *****

$sqlIndicadores = "SELECT
    COALESCE(SUM(total_dia), 0) AS total_huevos,
    COALESCE(AVG(total_dia), 0) AS promedio_diario,
    COALESCE(MAX(total_dia), 0) AS mejor_dia,
    COUNT(*) AS dias_registrados
    FROM (
        SELECT fecha, SUM(cantidad_huevos) AS total_dia
        FROM produccion
        GROUP BY fecha
    ) AS resumen";

$resultadoIndicadores = $conexion->query($sqlIndicadores);
$indicadores = $resultadoIndicadores->fetch_assoc();

$totalHuevos = number_format($indicadores["total_huevos"], 0, ",", ".");
$promedioDiario = number_format($indicadores["promedio_diario"], 1, ",", ".");
$mejorDia = number_format($indicadores["mejor_dia"], 0, ",", ".");
$diasRegistrados = $indicadores["dias_registrados"];

// ***** INDICADORES DEL PERÍODO *****

$sqlPeriodo = "SELECT
    COALESCE(SUM(cantidad_huevos), 0) AS total,
    COALESCE(AVG(cantidad_huevos), 0) AS promedio,
    COUNT(*) AS registros
    FROM produccion " . $filtro;

$consultaPeriodo = $conexion->prepare($sqlPeriodo);

if ($tipos !== "") {
    $consultaPeriodo->bind_param($tipos, ...$parametros);
}

$consultaPeriodo->execute();
$datosPeriodo = $consultaPeriodo->get_result()->fetch_assoc();
$consultaPeriodo->close();

// ***** HISTORIAL DE PRODUCCIÓN *****

$sqlHistorial = "SELECT * FROM produccion " . $filtro .
                " ORDER BY fecha DESC, id DESC";

$consultaHistorial = $conexion->prepare($sqlHistorial);

if ($tipos !== "") {
    $consultaHistorial->bind_param($tipos, ...$parametros);
}

$consultaHistorial->execute();
$resultadoHistorial = $consultaHistorial->get_result();

// ***** DATOS PARA GRÁFICO DIARIO *****

$sqlDiario = "SELECT fecha, SUM(cantidad_huevos) AS total
              FROM produccion " . $filtro . "
              GROUP BY fecha
              ORDER BY fecha";

$consultaDiario = $conexion->prepare($sqlDiario);

if ($tipos !== "") {
    $consultaDiario->bind_param($tipos, ...$parametros);
}

$consultaDiario->execute();
$resultadoDiario = $consultaDiario->get_result();

$fechas = [];
$produccionDiaria = [];

while ($fila = $resultadoDiario->fetch_assoc()) {
    $fechas[] = date("d/m/Y", strtotime($fila["fecha"]));
    $produccionDiaria[] = (int) $fila["total"];
}

$consultaDiario->close();

// ***** DATOS PARA GRÁFICO MENSUAL *****

$sqlMensual = "SELECT
    DATE_FORMAT(fecha, '%Y-%m') AS mes,
    SUM(cantidad_huevos) AS total
    FROM produccion " . $filtro . "
    GROUP BY DATE_FORMAT(fecha, '%Y-%m')
    ORDER BY mes";

$consultaMensual = $conexion->prepare($sqlMensual);

if ($tipos !== "") {
    $consultaMensual->bind_param($tipos, ...$parametros);
}

$consultaMensual->execute();
$resultadoMensual = $consultaMensual->get_result();

$meses = [];
$produccionMensual = [];

while ($fila = $resultadoMensual->fetch_assoc()) {
    $meses[] = date("m/Y", strtotime($fila["mes"] . "-01"));
    $produccionMensual[] = (int) $fila["total"];
}

$consultaMensual->close();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AVÍCOLA | Gestión de Producción</title>

    <link rel="stylesheet" href="estilos.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="app">

    <!-- ***** MENÚ LATERAL ***** -->

    <aside class="sidebar">

        <div class="marca">
            <div class="marca-icono">A</div>

            <div>
                <h2>AVÍCOLA</h2>
                <span>Gestión inteligente</span>
            </div>
        </div>

        <p class="menu-titulo">MENÚ PRINCIPAL</p>

        <nav class="menu">
            <a href="#inicio" class="activo">⌂ &nbsp; Panel principal</a>
            <a href="#registro">＋ &nbsp; Registrar producción</a>
            <a href="#estadisticas">▥ &nbsp; Estadísticas</a>
            <a href="#historial">▤ &nbsp; Historial</a>
        </nav>

        <div class="sidebar-inferior">
            <span>SISTEMA DE PRODUCCIÓN</span>
            <p>Control y seguimiento avícola</p>
        </div>

    </aside>

    <!-- ***** CONTENIDO PRINCIPAL ***** -->

    <main class="contenido">

        <header class="barra-superior">

            <div>
                <span class="sobre-titulo">GESTIÓN AVÍCOLA</span>
                <h1>Panel de control</h1>
            </div>

            <div class="estado-sistema">
                <span class="punto-verde"></span>
                Sistema activo
            </div>

        </header>

        <!-- ***** BIENVENIDA ***** -->

        <section id="inicio" class="bienvenida">

            <div>
                <span class="etiqueta">RESUMEN GENERAL</span>

                <h2>¡Bienvenido al panel de producción!</h2>

                <p>
                    Administrá y analizá la producción diaria de huevos.
                </p>
            </div>

            <div class="bienvenida-icono">🐔</div>

        </section>

        <!-- ***** INDICADORES GENERALES ***** -->

        <section class="bloque">

            <div class="titulo-seccion">
                <div>
                    <h2>Indicadores generales</h2>
                    <p>Resumen de toda la producción registrada</p>
                </div>
            </div>

            <div class="tarjetas">

                <article class="tarjeta">
                    <div class="tarjeta-cabecera">
                        <span>Total de huevos</span>
                        <span class="icono-tarjeta">🥚</span>
                    </div>

                    <strong class="valor">
                        <?php echo $totalHuevos; ?>
                    </strong>

                    <small>Huevos acumulados</small>
                </article>

                <article class="tarjeta">
                    <div class="tarjeta-cabecera">
                        <span>Promedio diario</span>
                        <span class="icono-tarjeta">📊</span>
                    </div>

                    <strong class="valor">
                        <?php echo $promedioDiario; ?>
                    </strong>

                    <small>Huevos por día registrado</small>
                </article>

                <article class="tarjeta">
                    <div class="tarjeta-cabecera">
                        <span>Mejor producción</span>
                        <span class="icono-tarjeta">🏆</span>
                    </div>

                    <strong class="valor">
                        <?php echo $mejorDia; ?>
                    </strong>

                    <small>Mayor producción diaria</small>
                </article>

                <article class="tarjeta">
                    <div class="tarjeta-cabecera">
                        <span>Días registrados</span>
                        <span class="icono-tarjeta">📅</span>
                    </div>

                    <strong class="valor">
                        <?php echo $diasRegistrados; ?>
                    </strong>

                    <small>Días con producción</small>
                </article>

            </div>

        </section>

        <!-- ***** FILTROS DE CONSULTA ***** -->

        <section class="bloque panel-formulario">

            <div class="titulo-seccion">
                <div>
                    <h2>Consultar producción por período</h2>
                    <p>Seleccioná las fechas que querés analizar</p>
                </div>
            </div>

            <form action="index.php" method="GET">

                <div class="campos-formulario">

                    <div>
                        <label for="desde">Desde:</label>

                        <input
                            type="date"
                            id="desde"
                            name="desde"
                            value="<?php echo htmlspecialchars($fechaDesde, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div>
                        <label for="hasta">Hasta:</label>

                        <input
                            type="date"
                            id="hasta"
                            name="hasta"
                            value="<?php echo htmlspecialchars($fechaHasta, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                </div>

                <button type="submit">Consultar período</button>

                <a href="index.php" class="enlace-limpiar">
                    Limpiar filtros
                </a>

            </form>

        </section>

        <!-- ***** RESULTADOS DEL PERÍODO ***** -->

        <section class="bloque">

            <div class="titulo-seccion">
                <div>
                    <h2>Resultados del período seleccionado</h2>
                    <p>Información correspondiente a los filtros aplicados</p>
                </div>
            </div>

            <div class="tarjetas">

                <article class="tarjeta">
                    <div class="tarjeta-cabecera">
                        <span>Huevos del período</span>
                        <span class="icono-tarjeta">🥚</span>
                    </div>

                    <strong class="valor">
                        <?php echo number_format($datosPeriodo["total"], 0, ",", "."); ?>
                    </strong>

                    <small>Total producido</small>
                </article>

                <article class="tarjeta">
                    <div class="tarjeta-cabecera">
                        <span>Promedio por registro</span>
                        <span class="icono-tarjeta">📈</span>
                    </div>

                    <strong class="valor">
                        <?php echo number_format($datosPeriodo["promedio"], 1, ",", "."); ?>
                    </strong>

                    <small>Huevos por carga</small>
                </article>

                <article class="tarjeta">
                    <div class="tarjeta-cabecera">
                        <span>Registros</span>
                        <span class="icono-tarjeta">📋</span>
                    </div>

                    <strong class="valor">
                        <?php echo $datosPeriodo["registros"]; ?>
                    </strong>

                    <small>Cargas realizadas</small>
                </article>

            </div>

        </section>

        <!-- ***** GRÁFICOS ***** -->

        <section id="estadisticas" class="bloque">

            <div class="titulo-seccion">
                <div>
                    <h2>Análisis de producción</h2>
                    <p>Gráficos generados con información de MySQL</p>
                </div>
            </div>

            <div class="panel-graficos">

                <div class="panel-grafico">
                    <h3>Evolución diaria</h3>
                    <p>Cantidad de huevos por fecha</p>

                    <div class="contenedor-chart">
                        <canvas id="graficoDiario"></canvas>
                    </div>
                </div>

                <div class="panel-grafico">
                    <h3>Producción mensual</h3>
                    <p>Comparación de huevos por mes</p>

                    <div class="contenedor-chart">
                        <canvas id="graficoMensual"></canvas>
                    </div>
                </div>

            </div>

        </section>

        <!-- ***** FORMULARIO DE REGISTRO ***** -->

        <section id="registro" class="bloque panel-formulario">

            <div class="titulo-seccion">
                <div>
                    <h2>Registrar producción diaria</h2>
                    <p>Ingresá un nuevo registro de producción</p>
                </div>

                <span class="etiqueta">NUEVO REGISTRO</span>
            </div>

            <!-- MENSAJE DE CONFIRMACIÓN -->

            <?php if (isset($_GET["guardado"]) && $_GET["guardado"] == "1"): ?>

                <div class="mensaje-exito">
                    <strong>✓ ¡Producción registrada correctamente!</strong>
                    <span>Los datos se guardaron en la base de datos.</span>
                </div>

            <?php endif; ?>

            <form action="guardar.php" method="POST">

                <div class="campos-formulario">

                    <div>
                        <label for="fecha">Fecha de producción</label>

                        <input
                            type="date"
                            id="fecha"
                            name="fecha"
                            required>
                    </div>

                    <div>
                        <label for="cantidad_huevos">Cantidad de huevos</label>

                        <input
                            type="number"
                            id="cantidad_huevos"
                            name="cantidad_huevos"
                            min="0"
                            required
                            placeholder="Ej.: 50">
                    </div>

                    <div class="campo-completo">
                        <label for="observaciones">Observaciones</label>

                        <textarea
                            id="observaciones"
                            name="observaciones"
                            placeholder="Detalles del registro..."></textarea>
                    </div>

                </div>

                <button type="submit">＋ Guardar producción</button>

            </form>

        </section>

        <!-- ***** HISTORIAL ***** -->

        <section id="historial" class="bloque">
                
            <div class="titulo-seccion">

            <?php if (isset($_GET["eliminado"]) && $_GET["eliminado"] == "1"): ?>

    <div class="mensaje-exito">
        <strong>✓ ¡Registro eliminado correctamente!</strong>
        <span>El registro se eliminó de la base de datos.</span>
    </div>

<?php elseif (isset($_GET["editado"]) && $_GET["editado"] == "1"): ?>

    <div class="mensaje-exito">
        <strong>✓ ¡Registro editado correctamente!</strong>
        <span>Los cambios se guardaron correctamente.</span>
    </div>

<?php endif; ?>
                <div>
                    <h2>Historial de producción</h2>
                    <p>Registros almacenados en la base de datos</p>
                </div>
            </div>

            <div class="panel-formulario tabla-contenedor">

                <table>

                    <thead>
                        <tr>
                            <th>N.º</th>
                            <th>Fecha</th>
                            <th>Cantidad de huevos</th>
                            <th>Observaciones</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($resultadoHistorial->num_rows > 0): ?>

                            <?php while ($registro = $resultadoHistorial->fetch_assoc()): ?>

                                <tr>

                                    <td>
                                        <?php echo (int) $registro["id"]; ?>
                                    </td>

                                    <td>
                                        <?php echo date("d/m/Y", strtotime($registro["fecha"])); ?>
                                    </td>

                                    <td>
                                        <?php echo number_format($registro["cantidad_huevos"], 0, ",", "."); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($registro["observaciones"] ?? "", ENT_QUOTES, "UTF-8"); ?>
                                    </td>

                                    <td class="acciones-tabla">

                                        <a
                                            class="boton-editar"
                                            href="editar.php?id=<?php echo (int) $registro["id"]; ?>">
                                            Editar
                                        </a>

                                        <form
                                            action="eliminar.php"
                                            method="POST"
                                            onsubmit="return confirm('¿Estás segura de que querés eliminar este registro? Esta acción no se puede deshacer.');">

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?php echo (int) $registro["id"]; ?>">

                                            <button type="submit" class="boton-eliminar">
                                                Eliminar
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5">
                                    No hay registros para el período seleccionado.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <footer class="pie">
            Sistema de Gestión de Producción Avícola
        </footer>

    </main>

</div>

<!-- ***** CONFIGURACIÓN DE GRÁFICOS ***** -->

<script>

const fechas = <?php echo json_encode($fechas); ?>;
const produccionDiaria = <?php echo json_encode($produccionDiaria); ?>;

const meses = <?php echo json_encode($meses); ?>;
const produccionMensual = <?php echo json_encode($produccionMensual); ?>;

// Gráfico de evolución diaria

new Chart(document.getElementById("graficoDiario"), {

    type: "line",

    data: {
        labels: fechas,

        datasets: [{
            label: "Huevos producidos",
            data: produccionDiaria,
            borderColor: "#278354",
            backgroundColor: "rgba(39, 131, 84, 0.12)",
            fill: true,
            tension: 0.35,
            borderWidth: 3,
            pointRadius: 5
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        scales: {
            y: {
                beginAtZero: true
            }
        }
    }

});

// Gráfico de producción mensual

new Chart(document.getElementById("graficoMensual"), {

    type: "bar",

    data: {
        labels: meses,

        datasets: [{
            label: "Huevos producidos",
            data: produccionMensual,
            backgroundColor: "#438b5e",
            borderRadius: 7
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        scales: {
            y: {
                beginAtZero: true
            }
        }
    }

});

</script>

</body>
</html>

<?php

$consultaHistorial->close();
$conexion->close();

?>
