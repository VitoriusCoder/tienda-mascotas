<?php
/**
 * guardar.php
 * Recibe las respuestas de la encuesta enviadas por el archivo index.html, luego las valida en el servidor y las agrega como una nueva fila
 * al archivo CSV que sirve como base de datos de la encuesta (mejorable a DB si es posible a largo plazo si la información aumenta de forma considerable).
 */

declare(strict_types=1);

const RUTA_CSV = __DIR__ . '/data/resultados.csv';

const CABECERA_CSV = [
    'fecha_hora',
    'tipo_mascota',
    'producto_interes',
    'frecuencia_compra',
    'canal_preferido',
    'producto_organico',
    'presupuesto',
];

// Este IF solo debe aceptar el método POST que proviene del formulario de encuesta index.html
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$respuesta = validarRespuestaEncuesta($_POST);

if ($respuesta === null) {
    // Si no se cumple con la condición de responder todas las preguntas, hacemos que el usuario vuelva al formulario
    header('Location: index.html?error=incompleto');
    exit;
}

guardarRespuestaEnCsv($respuesta);

header('Location: gracias.html');
exit;

/**
 * Aqui validamos que todas las preguntas vengan presentes en el
 * arreglo recibido por POST y se limpiamos cada valor antes de ser utilido nuevamente.
 *
 * @param array $datosPost Aqui recibimos los datos del formulario
 * @return array|null Devuelve los datos si están ok o null si falta algo
 */
function validarRespuestaEncuesta(array $datosPost): ?array //                                     //
{
    $camposObligatorios = [
        'tipo_mascota',
        'producto_interes',
        'frecuencia_compra',
        'canal_preferido',
        'producto_organico',
        'presupuesto',
    ];

    $datosLimpios = [];

    foreach ($camposObligatorios as $campo) {
        if (empty($datosPost[$campo])) {
            return null;
        }

        $datosLimpios[$campo] = limpiarTexto((string) $datosPost[$campo]);
    }

    return $datosLimpios;
}

/**
 * Esta parte se encarga de limpiar espacios innecesarios y caracteres peligrosos de un texto
 * proveniente del usuario, evitando así inyección de código HTML, ideal tener en cuenta siempre la seguridad al momento de realizar cualquier codigo.
 *
 * @param string $texto
 * @return string
 */
function limpiarTexto(string $texto): string
{
    $texto = trim($texto);

    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

/**
 * Se agrega una nueva fila con la respuesta de la encuesta al archivo CSV.
 * En caso de que el archivo no exista, primero se escribe la fila de cabecera.
 *
 * @param array $respuesta \\Datos validados y listos para enviar al CSV
 * @return void
 */
function guardarRespuestaEnCsv(array $respuesta): void
{
    $archivoExiste = file_exists(RUTA_CSV);

    $manejadorArchivo = fopen(RUTA_CSV, 'a');

    if ($manejadorArchivo === false) {
        throw new RuntimeException('No fue posible abrir el archivo de resultados.');
    }

    if (!$archivoExiste) {
        fputcsv($manejadorArchivo, CABECERA_CSV);
    }

    $fila = [
        date('Y-m-d H:i:s'),
        $respuesta['tipo_mascota'],
        $respuesta['producto_interes'],
        $respuesta['frecuencia_compra'],
        $respuesta['canal_preferido'],
        $respuesta['producto_organico'],
        $respuesta['presupuesto'],
    ];

    fputcsv($manejadorArchivo, $fila);
    fclose($manejadorArchivo);
}
