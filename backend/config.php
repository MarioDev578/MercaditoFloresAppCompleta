<?php
/**
 * config.php
 * Configuración centralizada de la aplicación
 */

// Define las rutas
define('APP_ROOT', dirname(dirname(__FILE__)));
define('BASE_URL', (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/MercaditoFloresAppCompleta');

// Configuración de la base de datos MySQL
define('DB_SERVER', 'localhost');
define('DB_NAME', 'MercaditoFloresDB');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configuración de sesión
define('SESSION_TIMEOUT', 3600); // 1 hora en segundos
define('SESSION_NAME', 'MERCADITO_FLORES');

// Configuración de seguridad
define('SALT_ROUNDS', 10); // Para bcrypt
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_TIME', 900); // 15 minutos en segundos

// Niveles de acceso
define('ROLE_ADMIN', 'Administrador');
define('ROLE_VENDEDOR', 'Vendedor');
define('ROLE_CLIENTE', 'Cliente');

// Mensajes de error
define('ERROR_DB_CONEXION', 'Error de conexión con la base de datos');
define('ERROR_CREDENCIALES', 'Usuario o contraseña incorrectos');
define('ERROR_NO_AUTENTICADO', 'No está autenticado');
define('ERROR_PERMISOS', 'Permisos insuficientes');

// Habilitar/Deshabilitar debug
define('DEBUG', true);

// Incluir funciones comunes
require_once APP_ROOT . '/backend/funciones.php';

?>
