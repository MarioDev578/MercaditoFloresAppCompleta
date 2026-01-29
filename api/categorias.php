<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../database/conexion.php';
require_once '../backend/funciones.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'listar':
        listarCategorias($conn);
        break;
    case 'obtener':
        obtenerCategoria($conn);
        break;
    case 'crear':
        crearCategoria($conn);
        break;
    case 'actualizar':
        actualizarCategoria($conn);
        break;
    case 'eliminar':
        eliminarCategoria($conn);
        break;
    default:
        respuestaJSON(false, "Acción no válida");
}

function listarCategorias($conn) {
    $query = "SELECT id_categoria, nombre_categoria, descripcion_categoria, activo 
              FROM Categorias 
              WHERE activo = 1 
              ORDER BY nombre_categoria";
    
    $result = $conn->query($query);
    
    if (!$result) {
        respuestaJSON(false, "Error en la consulta: " . $conn->error);
    }
    
    $categorias = array();
    while ($row = $result->fetch_assoc()) {
        $categorias[] = $row;
    }
    
    respuestaJSON(true, "Categorías obtenidas", $categorias);
}

function obtenerCategoria($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        respuestaJSON(false, "ID inválido");
    }
    
    $query = "SELECT * FROM Categorias WHERE id_categoria = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        respuestaJSON(true, "Categoría obtenida", $row);
    } else {
        respuestaJSON(false, "Categoría no encontrada");
    }
    $stmt->close();
}

function crearCategoria($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nombre_categoria'])) {
        respuestaJSON(false, "Nombre requerido");
    }
    
    $nombre = $data['nombre_categoria'];
    $descripcion = $data['descripcion_categoria'] ?? '';
    
    $query = "INSERT INTO Categorias (nombre_categoria, descripcion_categoria, activo)
              VALUES (?, ?, 1)";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        respuestaJSON(false, "Error en la preparación: " . $conn->error);
    }
    
    $stmt->bind_param('ss', $nombre, $descripcion);
    
    if ($stmt->execute()) {
        respuestaJSON(true, "Categoría creada");
    } else {
        respuestaJSON(false, "Error al crear categoría: " . $stmt->error);
    }
    $stmt->close();
}

function actualizarCategoria($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        respuestaJSON(false, "ID requerido");
    }
    
    $nombre = $data['nombre_categoria'] ?? '';
    $descripcion = $data['descripcion_categoria'] ?? '';
    
    $query = "UPDATE Categorias SET 
              nombre_categoria = ?,
              descripcion_categoria = ?
              WHERE id_categoria = ?";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        respuestaJSON(false, "Error en la preparación: " . $conn->error);
    }
    
    $stmt->bind_param('ssi', $nombre, $descripcion, $id);
    
    if ($stmt->execute()) {
        respuestaJSON(true, "Categoría actualizada");
    } else {
        respuestaJSON(false, "Error al actualizar: " . $stmt->error);
    }
    $stmt->close();
}

function eliminarCategoria($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        respuestaJSON(false, "ID inválido");
    }
    
    $query = "DELETE FROM Categorias WHERE id_categoria = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        respuestaJSON(true, "Categoría eliminada");
    } else {
        respuestaJSON(false, "Error al eliminar: " . $stmt->error);
    }
    $stmt->close();
}
?>
              nombre_categoria = ?, 
              descripcion = ? 
              WHERE id_categoria = ?";
    
    $params = array(
        sanitizar($data['nombre_categoria'] ?? ''),
        sanitizar($data['descripcion'] ?? ''),
        intval($data['id_categoria'])
    );
    
    $stmt = sqlsrv_query($conn, $query, $params);
    
    if ($stmt === false) {
        respuestaJSON(false, "Error al actualizar");
    }
    
    respuestaJSON(true, "Categoría actualizada");
}

function eliminarCategoria($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        respuestaJSON(false, "ID inválido");
    }
    
    $query = "UPDATE Categorias SET activo = 0 WHERE id_categoria = ?";
    $params = array($id);
    $stmt = sqlsrv_query($conn, $query, $params);
    
    if ($stmt === false) {
        respuestaJSON(false, "Error al eliminar");
    }
    
    respuestaJSON(true, "Categoría eliminada");
}
?>
