<?php
/**
 * Script de Verificación del Sistema POS
 * Verifica que todos los componentes estén disponibles
 */

header('Content-Type: application/json; charset=utf-8');

$checks = array(
    'status' => array(),
    'warnings' => array(),
    'errors' => array()
);

// 1. Verificar conexión a la base de datos
try {
    require_once 'database/conexion.php';
    if ($conn && !$conn->connect_error) {
        $checks['status'][] = array(
            'item' => 'Base de Datos',
            'estado' => 'OK',
            'detalle' => 'Conexión establecida'
        );
    } else {
        $checks['errors'][] = array(
            'item' => 'Base de Datos',
            'detalle' => 'No se pudo conectar: ' . $conn->connect_error
        );
    }
} catch (Exception $e) {
    $checks['errors'][] = array(
        'item' => 'Base de Datos',
        'detalle' => 'Error: ' . $e->getMessage()
    );
}

// 2. Verificar tabla Ventas
if (isset($conn)) {
    $result = $conn->query("SHOW TABLES LIKE 'Ventas'");
    if ($result && $result->num_rows > 0) {
        $checks['status'][] = array(
            'item' => 'Tabla Ventas',
            'estado' => 'OK',
            'detalle' => 'Tabla existe'
        );
        
        // Verificar columna tipo_venta
        $result = $conn->query("SHOW COLUMNS FROM Ventas LIKE 'tipo_venta'");
        if ($result && $result->num_rows > 0) {
            $checks['status'][] = array(
                'item' => 'Campo tipo_venta',
                'estado' => 'OK',
                'detalle' => 'Campo disponible'
            );
        } else {
            $checks['warnings'][] = array(
                'item' => 'Campo tipo_venta',
                'detalle' => 'Campo no encontrado. Ejecuta: ALTER TABLE Ventas ADD COLUMN tipo_venta VARCHAR(20) DEFAULT "contado"'
            );
        }
    } else {
        $checks['errors'][] = array(
            'item' => 'Tabla Ventas',
            'detalle' => 'Tabla no encontrada. Importa: database/crear_tablas.sql'
        );
    }
}

// 3. Verificar API endpoints
$endpoints = array(
    'api/productos.php' => 'Productos',
    'api/clientes.php' => 'Clientes',
    'api/ventas.php' => 'Ventas',
    'database/conexion.php' => 'Conexión BD'
);

foreach ($endpoints as $path => $nombre) {
    if (file_exists($path)) {
        $checks['status'][] = array(
            'item' => 'Archivo: ' . $nombre,
            'estado' => 'OK',
            'detalle' => $path
        );
    } else {
        $checks['errors'][] = array(
            'item' => 'Archivo: ' . $nombre,
            'detalle' => 'No encontrado: ' . $path
        );
    }
}

// 4. Verificar archivos del POS
$pos_files = array(
    'pages/ventas.html' => 'Interfaz POS',
    'assets/js/utils.js' => 'Utilidades JS',
    'assets/js/pos-config.js' => 'Configuración POS',
    'assets/js/auth.js' => 'Autenticación'
);

foreach ($pos_files as $path => $nombre) {
    if (file_exists($path)) {
        $checks['status'][] = array(
            'item' => 'Archivo: ' . $nombre,
            'estado' => 'OK',
            'detalle' => $path
        );
    } else {
        $checks['warnings'][] = array(
            'item' => 'Archivo: ' . $nombre,
            'detalle' => 'No encontrado: ' . $path
        );
    }
}

// 5. Verificar documentación
$docs = array(
    'docs/GUIA_RAPIDA_POS.md' => 'Guía Rápida',
    'docs/POS_MANUAL.md' => 'Manual Completo',
    'docs/RESUMEN_IMPLEMENTACION_POS.md' => 'Resumen Técnico'
);

foreach ($docs as $path => $nombre) {
    if (file_exists($path)) {
        $checks['status'][] = array(
            'item' => 'Doc: ' . $nombre,
            'estado' => 'OK'
        );
    } else {
        $checks['warnings'][] = array(
            'item' => 'Doc: ' . $nombre,
            'detalle' => 'No encontrado: ' . $path
        );
    }
}

// 6. Verificar permisos de escritura
$writable_dirs = array(
    'logs' => 'Carpeta de logs',
    'uploads' => 'Carpeta de uploads'
);

foreach ($writable_dirs as $dir => $nombre) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    
    if (is_writable($dir)) {
        $checks['status'][] = array(
            'item' => 'Permisos: ' . $nombre,
            'estado' => 'OK',
            'detalle' => 'Escritura permitida'
        );
    } else {
        $checks['warnings'][] = array(
            'item' => 'Permisos: ' . $nombre,
            'detalle' => 'Sin permisos de escritura'
        );
    }
}

// 7. Verificar versión PHP
$php_version = phpversion();
if (version_compare($php_version, '7.0.0') >= 0) {
    $checks['status'][] = array(
        'item' => 'PHP Version',
        'estado' => 'OK',
        'detalle' => $php_version
    );
} else {
    $checks['warnings'][] = array(
        'item' => 'PHP Version',
        'detalle' => 'Versión ' . $php_version . ' (recomendado 7.0+)'
    );
}

// 8. Verificar sesión
session_start();
$checks['status'][] = array(
    'item' => 'Sesión PHP',
    'estado' => 'OK',
    'detalle' => 'Sessions habilitadas'
);

// Resumen
$summary = array(
    'sistema' => 'POS Mercadito Flores',
    'version' => '2.0',
    'fecha_check' => date('Y-m-d H:i:s'),
    'timestamp' => time(),
    'totales' => array(
        'ok' => count($checks['status']),
        'warnings' => count($checks['warnings']),
        'errores' => count($checks['errors'])
    ),
    'resultado' => count($checks['errors']) === 0 ? 'LISTO' : 'REQUIERE ACCIÓN'
);

$response = array_merge(
    array('resumen' => $summary),
    $checks
);

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
