<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../database/conexion.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

// ========== LISTAR COMPRAS ==========
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'listar') {
    $query = "SELECT c.*, p.nombre_proveedor FROM Compras c
              LEFT JOIN Proveedores p ON c.id_proveedor = p.id_proveedor
              ORDER BY c.fecha_compra DESC";
    
    $result = $conn->query($query);
    
    if (!$result) {
        echo json_encode(array('exito' => false, 'mensaje' => 'Error: ' . $conn->error));
        exit;
    }
    
    $compras = array();
    while ($row = $result->fetch_assoc()) {
        $compras[] = $row;
    }
    
    echo json_encode(array('exito' => true, 'mensaje' => 'Compras obtenidas', 'datos' => $compras));
    exit;
}

// ========== OBTENER COMPRA ==========
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'obtener') {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        echo json_encode(array('exito' => false, 'mensaje' => 'ID inválido'));
        exit;
    }
    
    $query = "SELECT c.*, p.nombre_proveedor FROM Compras c
              LEFT JOIN Proveedores p ON c.id_proveedor = p.id_proveedor
              WHERE c.id_compra = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $compra = $result->fetch_assoc();
        echo json_encode(array('exito' => true, 'mensaje' => 'Compra obtenida', 'datos' => $compra));
    } else {
        echo json_encode(array('exito' => false, 'mensaje' => 'Compra no encontrada'));
    }
    $stmt->close();
    exit;
}

// ========== OBTENER DETALLES ==========
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'detalles') {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        echo json_encode(array('exito' => false, 'mensaje' => 'ID inválido'));
        exit;
    }
    
    $query = "SELECT dc.*, pr.nombre_producto FROM DetallesCompra dc
              LEFT JOIN Productos pr ON dc.id_producto = pr.id_producto
              WHERE dc.id_compra = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $detalles = array();
    while ($row = $result->fetch_assoc()) {
        $detalles[] = $row;
    }
    
    echo json_encode(array('exito' => true, 'mensaje' => 'Detalles obtenidos', 'datos' => $detalles));
    $stmt->close();
    exit;
}

// ========== CREAR COMPRA ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'crear') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id_proveedor']) || !isset($data['detalles']) || empty($data['detalles'])) {
        echo json_encode(array('exito' => false, 'mensaje' => 'Datos incompletos'));
        exit;
    }
    
    // Calcular total
    $total = 0;
    foreach ($data['detalles'] as $detalle) {
        $total += floatval($detalle['precio_unitario']) * intval($detalle['cantidad']);
    }
    
    // Preparar datos
    $id_proveedor = intval($data['id_proveedor']);
    $id_usuario = isset($_SESSION['id_usuario']) ? intval($_SESSION['id_usuario']) : 1;
    $fecha_compra = date('Y-m-d H:i:s');
    
    // Insertar compra
    $query = "INSERT INTO Compras (id_proveedor, id_usuario, fecha_compra, total)
              VALUES (?, ?, ?, ?)";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('iis d', $id_proveedor, $id_usuario, $fecha_compra, $total);
    
    if (!$stmt->execute()) {
        echo json_encode(array('exito' => false, 'mensaje' => 'Error al crear compra: ' . $conn->error));
        $stmt->close();
        exit;
    }
    
    $id_compra = $conn->insert_id;
    $stmt->close();
    
    // Insertar detalles
    $detalle_query = "INSERT INTO DetallesCompra (id_compra, id_producto, cantidad, precio_unitario, subtotal)
                      VALUES (?, ?, ?, ?, ?)";
    
    foreach ($data['detalles'] as $detalle) {
        $id_producto = intval($detalle['id_producto']);
        $cantidad = intval($detalle['cantidad']);
        $precio_unitario = floatval($detalle['precio_unitario']);
        $subtotal = $cantidad * $precio_unitario;
        
        $detalle_stmt = $conn->prepare($detalle_query);
        $detalle_stmt->bind_param('iiidd', $id_compra, $id_producto, $cantidad, $precio_unitario, $subtotal);
        
        if (!$detalle_stmt->execute()) {
            echo json_encode(array('exito' => false, 'mensaje' => 'Error al insertar detalles: ' . $conn->error));
            $detalle_stmt->close();
            exit;
        }
        $detalle_stmt->close();
    }
    
    echo json_encode(array('exito' => true, 'mensaje' => 'Compra creada exitosamente', 'datos' => array('id_compra' => $id_compra)));
    exit;
}

// ========== ACTUALIZAR COMPRA ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'actualizar') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id_compra']) || !isset($data['id_proveedor'])) {
        echo json_encode(array('exito' => false, 'mensaje' => 'Datos incompletos'));
        exit;
    }
    
    $id_compra = intval($data['id_compra']);
    $id_proveedor = intval($data['id_proveedor']);
    
    $query = "UPDATE Compras SET id_proveedor = ? WHERE id_compra = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ii', $id_proveedor, $id_compra);
    
    if ($stmt->execute()) {
        echo json_encode(array('exito' => true, 'mensaje' => 'Compra actualizada'));
    } else {
        echo json_encode(array('exito' => false, 'mensaje' => 'Error: ' . $conn->error));
    }
    $stmt->close();
    exit;
}

// ========== ELIMINAR COMPRA ==========
if ($_SERVER['REQUEST_METHOD'] === 'DELETE' || ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'eliminar')) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        echo json_encode(array('exito' => false, 'mensaje' => 'ID inválido'));
        exit;
    }
    
    // Eliminar detalles primero
    $detalle_query = "DELETE FROM DetallesCompra WHERE id_compra = ?";
    $stmt = $conn->prepare($detalle_query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    
    // Luego eliminar la compra
    $query = "DELETE FROM Compras WHERE id_compra = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        echo json_encode(array('exito' => true, 'mensaje' => 'Compra eliminada exitosamente'));
    } else {
        echo json_encode(array('exito' => false, 'mensaje' => 'Error: ' . $conn->error));
    }
    $stmt->close();
    exit;
}

echo json_encode(array('exito' => false, 'mensaje' => 'Acción no válida'));
?>