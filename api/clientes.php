<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../database/conexion.php';
require_once '../backend/funciones.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'listar':
        listarClientes($conn);
        break;
    case 'obtener':
        obtenerCliente($conn);
        break;
    case 'crear':
        crearCliente($conn);
        break;
    case 'actualizar':
        actualizarCliente($conn);
        break;
    case 'eliminar':
        eliminarCliente($conn);
        break;
    default:
        respuestaJSON(false, "Acción no válida");
}

function listarClientes($conn) {
    $query = "SELECT id_cliente, nombre_cliente, apellido_cliente, correo, telefono, ciudad, activo
              FROM Clientes 
              WHERE activo = 1 
              ORDER BY nombre_cliente";
    
    $result = $conn->query($query);
    
    if (!$result) {
        respuestaJSON(false, "Error en la consulta: " . $conn->error);
    }
    
    $clientes = array();
    while ($row = $result->fetch_assoc()) {
        $clientes[] = $row;
    }
    
    respuestaJSON(true, "Clientes obtenidos", $clientes);
}

function obtenerCliente($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        respuestaJSON(false, "ID inválido");
    }
    
    $query = "SELECT * FROM Clientes WHERE id_cliente = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        respuestaJSON(true, "Cliente obtenido", $row);
    } else {
        respuestaJSON(false, "Cliente no encontrado");
    }
    $stmt->close();
}

function crearCliente($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nombre_cliente'])) {
        respuestaJSON(false, "Nombre requerido");
    }
    
    $nombre = $data['nombre_cliente'];
    $apellido = $data['apellido_cliente'] ?? '';
    $correo = $data['correo'] ?? '';
    $telefono = $data['telefono'] ?? '';
    $ciudad = $data['ciudad'] ?? '';
    
    $query = "INSERT INTO Clientes (nombre_cliente, apellido_cliente, correo, telefono, ciudad, activo)
              VALUES (?, ?, ?, ?, ?, 1)";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        respuestaJSON(false, "Error en la preparación: " . $conn->error);
    }
    
    $stmt->bind_param('sssss', $nombre, $apellido, $correo, $telefono, $ciudad);
    
    if ($stmt->execute()) {
        respuestaJSON(true, "Cliente creado");
    } else {
        respuestaJSON(false, "Error al crear cliente: " . $stmt->error);
    }
    $stmt->close();
}

function actualizarCliente($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        respuestaJSON(false, "ID requerido");
    }
    
    $nombre = $data['nombre_cliente'] ?? '';
    $apellido = $data['apellido_cliente'] ?? '';
    $correo = $data['correo'] ?? '';
    $telefono = $data['telefono'] ?? '';
    $ciudad = $data['ciudad'] ?? '';
    
    $query = "UPDATE Clientes SET 
              nombre_cliente = ?,
              apellido_cliente = ?,
              correo = ?,
              telefono = ?,
              ciudad = ?
              WHERE id_cliente = ?";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        respuestaJSON(false, "Error en la preparación: " . $conn->error);
    }
    
    $stmt->bind_param('sssssi', $nombre, $apellido, $correo, $telefono, $ciudad, $id);
    
    if ($stmt->execute()) {
        respuestaJSON(true, "Cliente actualizado");
    } else {
        respuestaJSON(false, "Error al actualizar: " . $stmt->error);
    }
    $stmt->close();
}

function eliminarCliente($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        respuestaJSON(false, "ID inválido");
    }
    
    $query = "DELETE FROM Clientes WHERE id_cliente = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        respuestaJSON(true, "Cliente eliminado");
    } else {
        respuestaJSON(false, "Error al eliminar: " . $stmt->error);
    }
    $stmt->close();
}
?>

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'listar':
        listarClientes($conn);
        break;
    case 'obtener':
        obtenerCliente($conn);
        break;
    case 'crear':
        crearCliente($conn);
        break;
    case 'actualizar':
        actualizarCliente($conn);
        break;
    case 'eliminar':
        eliminarCliente($conn);
        break;
    default:
        respuestaJSON(false, "Acción no válida");
}

function listarClientes($conn) {
    $query = "SELECT id_cliente, nombre_cliente, apellido_cliente, correo, telefono, ciudad, activo
              FROM Clientes 
              WHERE activo = 1 
              ORDER BY nombre_cliente";
    
    $stmt = sqlsrv_query($conn, $query);
    
    if ($stmt === false) {
        respuestaJSON(false, "Error en la consulta");
    }
    
    $clientes = array();
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $clientes[] = $row;
    }
    
    respuestaJSON(true, "Clientes obtenidos", $clientes);
}

function obtenerCliente($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        respuestaJSON(false, "ID inválido");
    }
    
    $query = "SELECT * FROM Clientes WHERE id_cliente = ?";
    $params = array($id);
    $stmt = sqlsrv_query($conn, $query, $params);
    
    if ($stmt && sqlsrv_has_rows($stmt)) {
        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        respuestaJSON(true, "Cliente obtenido", $row);
    } else {
        respuestaJSON(false, "Cliente no encontrado");
    }
}

function crearCliente($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nombre_cliente'])) {
        respuestaJSON(false, "Nombre requerido");
    }
    
    $query = "INSERT INTO Clientes (nombre_cliente, apellido_cliente, correo, telefono, direccion, ciudad, activo)
              VALUES (?, ?, ?, ?, ?, ?, 1)";
    
    $params = array(
        sanitizar($data['nombre_cliente']),
        sanitizar($data['apellido_cliente'] ?? ''),
        sanitizar($data['correo'] ?? ''),
        sanitizar($data['telefono'] ?? ''),
        sanitizar($data['direccion'] ?? ''),
        sanitizar($data['ciudad'] ?? '')
    );
    
    $stmt = sqlsrv_query($conn, $query, $params);
    
    if ($stmt === false) {
        respuestaJSON(false, "Error al crear cliente");
    }
    
    respuestaJSON(true, "Cliente creado");
}

function actualizarCliente($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id_cliente'])) {
        respuestaJSON(false, "ID requerido");
    }
    
    $query = "UPDATE Clientes SET 
              nombre_cliente = ?, 
              apellido_cliente = ?, 
              correo = ?, 
              telefono = ?, 
              direccion = ?, 
              ciudad = ? 
              WHERE id_cliente = ?";
    
    $params = array(
        sanitizar($data['nombre_cliente'] ?? ''),
        sanitizar($data['apellido_cliente'] ?? ''),
        sanitizar($data['correo'] ?? ''),
        sanitizar($data['telefono'] ?? ''),
        sanitizar($data['direccion'] ?? ''),
        sanitizar($data['ciudad'] ?? ''),
        intval($data['id_cliente'])
    );
    
    $stmt = sqlsrv_query($conn, $query, $params);
    
    if ($stmt === false) {
        respuestaJSON(false, "Error al actualizar");
    }
    
    respuestaJSON(true, "Cliente actualizado");
}

function eliminarCliente($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        respuestaJSON(false, "ID inválido");
    }
    
    $query = "UPDATE Clientes SET activo = 0 WHERE id_cliente = ?";
    $params = array($id);
    $stmt = sqlsrv_query($conn, $query, $params);
    
    if ($stmt === false) {
        respuestaJSON(false, "Error al eliminar");
    }
    
    respuestaJSON(true, "Cliente eliminado");
}
?>
