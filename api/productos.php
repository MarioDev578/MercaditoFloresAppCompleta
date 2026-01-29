<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../database/conexion.php';
require_once '../backend/funciones.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'listar':
        listarProductos($conn);
        break;
    case 'obtener':
        obtenerProducto($conn);
        break;
    case 'crear':
        crearProducto($conn);
        break;
    case 'actualizar':
        actualizarProducto($conn);
        break;
    case 'eliminar':
        eliminarProducto($conn);
        break;
    default:
        respuestaJSON(false, "Acción no válida");
}

function listarProductos($conn) {
    $query = "SELECT p.id_producto, p.nombre_producto, p.descripcion, p.precio, p.stock, p.stock_minimo,
              c.id_categoria, c.nombre_categoria, p.activo, p.codigo_barras
              FROM Productos p
              JOIN Categorias c ON p.id_categoria = c.id_categoria
              WHERE p.activo = 1
              ORDER BY p.nombre_producto";
    
    $result = $conn->query($query);
    
    if (!$result) {
        respuestaJSON(false, "Error en la consulta: " . $conn->error);
    }
    
    $productos = array();
    while ($row = $result->fetch_assoc()) {
        $productos[] = $row;
    }
    
    respuestaJSON(true, "Productos obtenidos", $productos);
}

function obtenerProducto($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        respuestaJSON(false, "ID inválido");
    }
    
    $query = "SELECT * FROM Productos WHERE id_producto = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        respuestaJSON(true, "Producto obtenido", $row);
    } else {
        respuestaJSON(false, "Producto no encontrado");
    }
    $stmt->close();
}

function crearProducto($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nombre_producto']) || !isset($data['precio']) || !isset($data['id_categoria'])) {
        respuestaJSON(false, "Datos incompletos");
    }
    
    $nombre = $data['nombre_producto'];
    $descripcion = $data['descripcion'] ?? '';
    $precio = floatval($data['precio']);
    $stock = intval($data['stock'] ?? 0);
    $stock_minimo = intval($data['stock_minimo'] ?? 10);
    $id_categoria = intval($data['id_categoria']);
    $codigo_barras = $data['codigo_barras'] ?? null;
    
    $query = "INSERT INTO Productos (nombre_producto, descripcion, precio, stock, stock_minimo, id_categoria, codigo_barras, activo)
              VALUES (?, ?, ?, ?, ?, ?, ?, 1)";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        respuestaJSON(false, "Error en la preparación: " . $conn->error);
    }
    
    $stmt->bind_param('ssdiiis', $nombre, $descripcion, $precio, $stock, $stock_minimo, $id_categoria, $codigo_barras);
    
    if ($stmt->execute()) {
        respuestaJSON(true, "Producto creado exitosamente");
    } else {
        respuestaJSON(false, "Error al crear producto: " . $stmt->error);
    }
    $stmt->close();
}

function actualizarProducto($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        respuestaJSON(false, "ID requerido");
    }
    
    $nombre = $data['nombre_producto'] ?? '';
    $descripcion = $data['descripcion'] ?? '';
    $precio = floatval($data['precio'] ?? 0);
    $stock = intval($data['stock'] ?? 0);
    $stock_minimo = intval($data['stock_minimo'] ?? 10);
    $id_categoria = intval($data['id_categoria'] ?? 0);
    $codigo_barras = $data['codigo_barras'] ?? null;
    
    $query = "UPDATE Productos SET 
              nombre_producto = ?, 
              descripcion = ?, 
              precio = ?, 
              stock = ?, 
              stock_minimo = ?,
              id_categoria = ?,
              codigo_barras = ?
              WHERE id_producto = ?";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        respuestaJSON(false, "Error en la preparación: " . $conn->error);
    }
    
    $stmt->bind_param('ssdiiisi', $nombre, $descripcion, $precio, $stock, $stock_minimo, $id_categoria, $codigo_barras, $id);
    
    if ($stmt->execute()) {
        respuestaJSON(true, "Producto actualizado");
    } else {
        respuestaJSON(false, "Error al actualizar: " . $stmt->error);
    }
    $stmt->close();
}

function eliminarProducto($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        respuestaJSON(false, "ID inválido");
    }
    
    $query = "DELETE FROM Productos WHERE id_producto = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        respuestaJSON(true, "Producto eliminado");
    } else {
        respuestaJSON(false, "Error al eliminar: " . $stmt->error);
    }
    $stmt->close();
}
?>
