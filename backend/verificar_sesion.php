<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
    header("Location: ../Public/Login.html");
    exit;
}

// Función para verificar permisos por rol
function verificar_rol($rol_requerido) {
    if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== $rol_requerido) {
        header("HTTP/1.0 403 Forbidden");
        die("Acceso denegado. Permisos insuficientes.");
    }
}

// Función para obtener información del usuario actual
function obtener_usuario_actual() {
    return array(
        'id' => $_SESSION['id_usuario'],
        'nombre' => $_SESSION['nombre_usuario'],
        'usuario' => $_SESSION['usuario'],
        'rol' => $_SESSION['rol']
    );
}
?>
