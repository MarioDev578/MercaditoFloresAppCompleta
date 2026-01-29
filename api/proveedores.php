<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../database/conexion.php';
require_once '../backend/funciones.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'listar':
        listarProveedores($conn);
        break;
    case 'obtener':
        obtenerProveedor($conn);
        break;
    case 'crear':
        crearProveedor($conn);
        break;
    case 'actualizar':
        actualizarProveedor($conn);
        break;
    case 'eliminar':
        eliminarProveedor($conn);
        break;
    default:
        respuestaJSON(false, "Acción no válida");
}

function listarProveedores($conn) {
    $query = "SELECT id_proveedor, nombre_proveedor, persona_contacto, telefono, correo, ciudad, activo
              FROM Proveedores 
              WHERE activo = 1 
              ORDER BY nombre_proveedor";
    
    $result = $conn->query($query);
    
    if (!$result) {
        respuestaJSON(false, "Error en la consulta: " . $conn->error);
    }
    
    $proveedores = array();
    while ($row = $result->fetch_assoc()) {
        $proveedores[] = $row;
    }
    
    respuestaJSON(true, "Proveedores obtenidos", $proveedores);
}

function obtenerProveedor($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        respuestaJSON(false, "ID inválido");
    }
    
    $query = "SELECT * FROM Proveedores WHERE id_proveedor = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        respuestaJSON(true, "Proveedor obtenido", $row);
    } else {
        respuestaJSON(false, "Proveedor no encontrado");
    }
    $stmt->close();
}

function crearProveedor($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nombre_proveedor'])) {
        respuestaJSON(false, "Nombre requerido");
    }
    
    $nombre = $data['nombre_proveedor'];
    $contacto = $data['persona_contacto'] ?? '';
    $telefono = $data['telefono'] ?? '';
    $correo = $data['correo'] ?? '';
    $ciudad = $data['ciudad'] ?? '';
    
    $query = "INSERT INTO Proveedores (nombre_proveedor, persona_contacto, telefono, correo, ciudad, activo)
              VALUES (?, ?, ?, ?, ?, 1)";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        respuestaJSON(false, "Error en la preparación: " . $conn->error);
    }
    
    $stmt->bind_param('sssss', $nombre, $contacto, $telefono, $correo, $ciudad);
    
    if ($stmt->execute()) {
        respuestaJSON(true, "Proveedor creado");
    } else {
        respuestaJSON(false, "Error al crear proveedor: " . $stmt->error);
    }
    $stmt->close();
}

function actualizarProveedor($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        respuestaJSON(false, "ID requerido");
    }
    
    $nombre = $data['nombre_proveedor'] ?? '';
    $contacto = $data['persona_contacto'] ?? '';
    $telefono = $data['telefono'] ?? '';
    $correo = $data['correo'] ?? '';
    $ciudad = $data['ciudad'] ?? '';
    
    $query = "UPDATE Proveedores SET 
              nombre_proveedor = ?,
              persona_contacto = ?,
              telefono = ?,
              correo = ?,
              ciudad = ?
              WHERE id_proveedor = ?";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        respuestaJSON(false, "Error en la preparación: " . $conn->error);
    }
    
    $stmt->bind_param('sssssi', $nombre, $contacto, $telefono, $correo, $ciudad, $id);
    
    if ($stmt->execute()) {
        respuestaJSON(true, "Proveedor actualizado");
    } else {
        respuestaJSON(false, "Error al actualizar: " . $stmt->error);
    }
    $stmt->close();
}

function eliminarProveedor($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        respuestaJSON(false, "ID inválido");
    }
    
    $query = "DELETE FROM Proveedores WHERE id_proveedor = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        respuestaJSON(true, "Proveedor eliminado");
    } else {
        respuestaJSON(false, "Error al eliminar: " . $stmt->error);
    }
    $stmt->close();
}
?>
