/**
 * El archivo de validacion.js se encarga de validar en el navegador que el usuario haya respondido las 6 preguntas
 * de la encuesta antes de permitir el envío del formulario al servidor. La validación en el cliente mejora la experiencia de usuario, pero
 * guardar.php vuelve a validar en el servidor por temar de seguridad.*/

document.addEventListener("DOMContentLoaded", function () {
  const formulario = document.getElementById("formularioEncuesta");

  if (!formulario) {
    return;
  }

  formulario.addEventListener("submit", function (evento) {
    const formularioValido = validarFormularioEncuesta(formulario);

    if (!formularioValido) {
      evento.preventDefault();
    }
  });
});

/**
 * Recorre todas las preguntas del formulario y verifica que exista una opción seleccionada, en caso de que no sea asi envia un mensaje al usuario
 * con un mensaje abajo de la pregunta sin responder, tampoco permite avanzar sino se cumple esa condición.
 * @param {HTMLFormElement} formulario
 * @returns {boolean} true si todas las preguntas fueron respondidas
 */
function validarFormularioEncuesta(formulario) {
  const nombresPreguntas = obtenerNombresDePreguntas(formulario);
  let esValido = true;

  nombresPreguntas.forEach(function (nombrePregunta) {
    const respondida = existeOpcionSeleccionada(formulario, nombrePregunta);
    mostrarEstadoError(nombrePregunta, !respondida);

    if (!respondida) {
      esValido = false;
    }
  });

  return esValido;
}

/**
 * Aqui obtenermos sin duplicados los nombres de los grupos de radio/buttons presentes en el formulario.
 * @param {HTMLFormElement} formulario
 * @returns {string[]}
 */
function obtenerNombresDePreguntas(formulario) {
  const entradas = formulario.querySelectorAll('input[type="radio"]');
  const nombres = new Set();

  entradas.forEach(function (entrada) {
    nombres.add(entrada.name);
  });

  return Array.from(nombres);
}

/**
 * Este punto indica si dentro de un grupo de buttons, se marco una opción como seleccionada
 * @param {HTMLFormElement} formulario
 * @param {string} nombrePregunta
 * @returns {boolean}
 */
function existeOpcionSeleccionada(formulario, nombrePregunta) {
  const opciones = formulario.querySelectorAll(
    'input[name="' + nombrePregunta + '"]'
  );

  return Array.from(opciones).some(function (opcion) {
    return opcion.checked;
  });
}

/**
 * Muestra u oculta el mensaje de error asociado a una pregunta.
 * @param {string} nombrePregunta
 * @param {boolean} mostrarError
 */
function mostrarEstadoError(nombrePregunta, mostrarError) {
  const contenedorError = document.querySelector(
    '[data-error-para="' + nombrePregunta + '"]'
  );

  if (!contenedorError) {
    return;
  }

  contenedorError.textContent = mostrarError
    ? "Por favor selecciona una opción para continuar."
    : "";
}
