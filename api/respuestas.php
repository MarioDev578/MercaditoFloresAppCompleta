<?php
// ============================================
// FUNCIONES DE RESPUESTA JSON
// ============================================

function respuestaExito($mensaje, $datos = null) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'exito' => true,
        'mensaje' => $mensaje,
        'datos' => $datos
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

function respuestaError($mensaje) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(400);
    echo json_encode([
        'exito' => false,
        'mensaje' => $mensaje
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

function respuestaNotFound($mensaje = 'No encontrado') {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(404);
    echo json_encode([
        'exito' => false,
        'mensaje' => $mensaje
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

// ============================================
// MANEJO DE ERRORES GLOBAL
// ============================================

set_error_handler(function($errno, $errstr, $errfile, $errline) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode([
        'exito' => false,
        'mensaje' => 'Error del servidor: ' . $errstr,
        'linea' => $errline,
        'archivo' => $errfile
    ], JSON_UNESCAPED_UNICODE);
    exit();
});

?>
