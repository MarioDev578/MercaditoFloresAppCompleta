<?php
session_start();

// Incluir la conexión a la base de datos
require_once '../database/conexion.php';

// Verificar que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Método no permitido.";
    exit;
}

// Obtener y sanitizar datos
$usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
$contraseña = isset($_POST['contraseña']) ? trim($_POST['contraseña']) : '';

// Validar que no estén vacíos
if (empty($usuario) || empty($contraseña)) {
    echo "Usuario o contraseña no pueden estar vacíos.";
    exit;
}

try {
    // Consulta para obtener el usuario
    $query = "SELECT id_usuario, nombre_usuario, usuario, rol FROM Usuarios WHERE usuario = ? AND contraseña = ? AND activo = 1";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("Error en la preparación: " . $conn->error);
    }
    
    // Bind parameters: 'ss' para dos strings
    $stmt->bind_param('ss', $usuario, $contraseña);
    
    // Ejecutar
    if (!$stmt->execute()) {
        die("Error en la ejecución: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    
    // Verificar si se encontró el usuario
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Crear la sesión
        $_SESSION['id_usuario'] = $row['id_usuario'];
        $_SESSION['nombre_usuario'] = $row['nombre_usuario'];
        $_SESSION['usuario'] = $row['usuario'];
        $_SESSION['rol'] = $row['rol'];
        $_SESSION['autenticado'] = true;
        
        echo "✓ Bienvenido, " . htmlspecialchars($row['nombre_usuario']) . "!";
    } else {
        echo "❌ Usuario o contraseña incorrectos.";
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

// Cerrar la conexión se hace automáticamente al final del script
?>
