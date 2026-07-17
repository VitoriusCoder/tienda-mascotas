<?php
/*esta parte se encarga de leer el archivo CSV donde se guardan las respuestas de la encuesta y calcula cuántas veces se eligió cada opción por pregunta y entrega
 * esos datos al front-end para que Chart.js dibuje los gráficos.
 */

declare(strict_types=1);

const RUTA_CSV = __DIR__ . '/data/resultados.csv';

const PREGUNTAS = [
    'tipo_mascota'      => '¿Qué tipo de mascota tienes?',
    'producto_interes'  => '¿Qué producto te gustaría que incorporáramos?',
    'frecuencia_compra' => '¿Con qué frecuencia compras productos para tu mascota?',
    'canal_preferido'   => '¿Qué canal prefieres para comprar?',
    'producto_organico' => '¿Pagarías más por productos naturales u orgánicos?',
    'presupuesto'       => '¿Cuál es tu presupuesto mensual aproximado?',
];

$respuestas = leerRespuestasDesdeCsv(RUTA_CSV);
$totalRespuestas = count($respuestas);
$conteosPorPregunta = calcularConteosPorPregunta($respuestas, array_keys(PREGUNTAS));

/**
 * esta parte se encarga de leey el archivo CSV de resultados y lo transforma en las respuestas,
 * donde cada elemento es un arreglo asociativo con las respuestas de un encuestado.
 * @param string $rutaCsv
 * @return array<int, array<string, string>>
 */
function leerRespuestasDesdeCsv(string $rutaCsv): array
{
    if (!file_exists($rutaCsv)) {
        return [];
    }

    $manejadorArchivo = fopen($rutaCsv, 'r');

    if ($manejadorArchivo === false) {
        return [];
    }

    $cabecera = fgetcsv($manejadorArchivo);
    $respuestas = [];

    while (($fila = fgetcsv($manejadorArchivo)) !== false) {
        if (count($fila) !== count($cabecera)) {
            continue; // Si se cumple se descartan filas corruptas o incompletas
        }

        $respuestas[] = array_combine($cabecera, $fila);
    }

    fclose($manejadorArchivo);

    return $respuestas;
}

/**
 * Este codigo cuenta cuántas veces aparece cada opción de respuesta para cada
 * una de las preguntas de la encuesta.
 *
 * @param array<int, array<string, string>> $respuestas
 * @param string[] $nombresPreguntas
 * @return array<string, array<string, int>>
 */
function calcularConteosPorPregunta(array $respuestas, array $nombresPreguntas): array
{
    $conteos = [];

    foreach ($nombresPreguntas as $nombrePregunta) {
        $conteos[$nombrePregunta] = [];
    }

    foreach ($respuestas as $respuesta) {
        foreach ($nombresPreguntas as $nombrePregunta) {
            $valor = $respuesta[$nombrePregunta] ?? 'Sin respuesta';

            if (!isset($conteos[$nombrePregunta][$valor])) {
                $conteos[$nombrePregunta][$valor] = 0;
            }

            $conteos[$nombrePregunta][$valor]++;
        }
    }

    return $conteos;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PetLand | Resultados de la encuesta</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

  <header class="encabezado">
    <div class="contenedor encabezado__contenido">
      <div class="marca">
        <span class="marca__icono" aria-hidden="true">🐾</span>
        <span class="marca__nombre">PetLand</span>
      </div>
      <p class="encabezado__eslogan">Resultados de la encuesta de nuevos productos</p>
    </div>
  </header>

  <main class="contenedor principal">

    <?php if ($totalRespuestas === 0): ?>

      <div class="aviso">
        <p>Todavía no hay respuestas registradas. ¡Sé el primero en responder la encuesta!</p>
        <p><a href="index.html">Ir a la encuesta</a></p>
      </div>

    <?php else: ?>

      <div class="resumen">
        <div class="resumen__dato">
          <span class="numero"><?= $totalRespuestas ?></span>
          <span>Encuestas respondidas</span>
        </div>
      </div>

      <div class="grafico-grid">
        <?php foreach (PREGUNTAS as $clave => $textoPregunta): ?>
          <div class="grafico-tarjeta">
            <h2><?= htmlspecialchars($textoPregunta, ENT_QUOTES, 'UTF-8') ?></h2>
            <canvas id="grafico_<?= $clave ?>"></canvas>
          </div>
        <?php endforeach; ?>
      </div>

    <?php endif; ?>

    <p class="enlace-resultados"><a href="index.html">&larr; Volver a la encuesta</a></p>

  </main>

  <footer class="pie">
    <div class="contenedor">
      <p>&copy; 2026 PetLand · Encuesta interna de satisfacción y nuevos productos</p>
    </div>
  </footer>

  <?php if ($totalRespuestas > 0): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      // Estos datos se calculan en PHP a partir del CSV, quedan ok para ser graficados
      const datosPorPregunta = <?= json_encode($conteosPorPregunta, JSON_UNESCAPED_UNICODE) ?>;
      const textoPreguntas = <?= json_encode(PREGUNTAS, JSON_UNESCAPED_UNICODE) ?>;
    </script>
    <script src="js/graficos.js"></script>
  <?php endif; ?>

</body>
</html>
