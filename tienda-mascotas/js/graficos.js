/**
 El archivo graficos.js toma los conteos calculados en resultados.php y se encarga de dibujar un grafico
 *de barras por cada pregunta de la encuesta usando la libreria de chart.js
 */

document.addEventListener("DOMContentLoaded", function () {
  if (typeof datosPorPregunta === "undefined") {
    return;
  }

  Object.keys(datosPorPregunta).forEach(function (nombrePregunta) {
    dibujarGraficoDePregunta(nombrePregunta, datosPorPregunta[nombrePregunta]);
  });
});

/**
 * Dibuja un gráfico de barras dentro del <canvas> correspondiente a
 * una pregunta de la encuesta.
 * @param {string} nombrePregunta Clave de la pregunta
 * @param {Object<string, number>} conteoDeOpciones Opción -> cantidad de veces que fue elegida una opción
 */
function dibujarGraficoDePregunta(nombrePregunta, conteoDeOpciones) {
  const elementoCanvas = document.getElementById("grafico_" + nombrePregunta);

  if (!elementoCanvas) {
    return;
  }

  const etiquetas = Object.keys(conteoDeOpciones);
  const valores = Object.values(conteoDeOpciones);
  const coloresDeBarras = generarPaletaDeColores(etiquetas.length);

  new Chart(elementoCanvas, {
    type: "bar",
    data: {
      labels: etiquetas,
      datasets: [
        {
          label: "Respuestas",
          data: valores,
          backgroundColor: coloresDeBarras,
          borderRadius: 6,
        },
      ],
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { precision: 0 },
        },
      },
    },
  });
}

/**
 * aqui se defines los colores del grafico, estos son coherentes con la
 * identidad visual de la tienda(desde mi punto de vista son colores amigables para una tienda de mascotas), para diferenciar las barras del gráfico.
 * @param {number} cantidad Número de colores a generar
 * @returns {string[]}
 */
function generarPaletaDeColores(cantidad) {
  const paletaBase = ["#E97C40", "#4C7D5B", "#C9622D", "#8FB996", "#F2A65A", "#3F6A4C"];
  const colores = [];

  for (let indice = 0; indice < cantidad; indice++) {
    colores.push(paletaBase[indice % paletaBase.length]);
  }

  return colores;
}
