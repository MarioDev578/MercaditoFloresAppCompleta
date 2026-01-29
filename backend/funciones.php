<?php
/**
 * funciones.php
 * Funciones auxiliares para la aplicación
 */

/**
 * Sanitizar entrada de usuario
 */
function sanitizar($entrada) {
    return htmlspecialchars(trim($entrada), ENT_QUOTES, 'UTF-8');
}

/**
 * Validar email
 */
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Hashear contraseña con bcrypt
 */
function hashearContraseña($contraseña) {
    return password_hash($contraseña, PASSWORD_BCRYPT, ['cost' => 10]);
}

/**
 * Verificar contraseña con hash
 */
function verificarContraseña($contraseña, $hash) {
    return password_verify($contraseña, $hash);
}

/**
 * Generar respuesta JSON
 */
function respuestaJSON($exito = true, $mensaje = '', $datos = null) {
    $respuesta = [
        'exito' => $exito,
        'mensaje' => $mensaje
    ];
    
    if ($datos !== null) {
        $respuesta['datos'] = $datos;
    }
    
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($respuesta);
    exit;
}

/**
 * Registrar error en log
 */
function registrarError($mensaje) {
    $archivo_log = dirname(__DIR__) . '/logs/errores.log';
    $directorio = dirname($archivo_log);
    
    if (!is_dir($directorio)) {
        mkdir($directorio, 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $linea = "[$timestamp] $mensaje\n";
    file_put_contents($archivo_log, $linea, FILE_APPEND);
}

/**
 * Obtener ID de usuario por nombre de usuario (usando MySQLi)
 */
function obtenerIdUsuario($conn, $usuario) {
    $query = "SELECT id_usuario FROM Usuarios WHERE usuario = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $usuario);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row['id_usuario'];
    }
    
    $stmt->close();
    return null;
}

/**
 * Obtener usuario por ID (usando MySQLi)
 */
function obtenerUsuarioPorId($conn, $id_usuario) {
    $query = "SELECT id_usuario, nombre_usuario, usuario, rol, activo FROM Usuarios WHERE id_usuario = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id_usuario);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row;
    }
    
    $stmt->close();
    return null;
}

/**
 * Contar intentos de login fallidos
 */
function contarIntentosFallidos($usuario) {
    $archivo = sys_get_temp_dir() . '/login_attempts_' . md5($usuario) . '.txt';
    
    if (file_exists($archivo)) {
        $datos = json_decode(file_get_contents($archivo), true);
        
        // Si pasó el tiempo de bloqueo, reiniciar
        if (time() - $datos['timestamp'] > 900) {
            unlink($archivo);
            return 0;
        }
        
        return $datos['intentos'];
    }
    
    return 0;
}

/**
 * Registrar intento de login fallido
 */
function registrarIntentoFallido($usuario) {
    $archivo = sys_get_temp_dir() . '/login_attempts_' . md5($usuario) . '.txt';
    $intentos = contarIntentosFallidos($usuario);
    
    file_put_contents($archivo, json_encode([
        'intentos' => $intentos + 1,
        'timestamp' => time()
    ]));
}

/**
 * Limpiar intentos de login fallidos
 */
function limpiarIntentosFallidos($usuario) {
    $archivo = sys_get_temp_dir() . '/login_attempts_' . md5($usuario) . '.txt';
    if (file_exists($archivo)) {
        unlink($archivo);
    }
}

/**
 * Verificar si el usuario está bloqueado
 */
function estaUsuarioBloqueado($usuario) {
    return contarIntentosFallidos($usuario) >= 5;
}

?>
