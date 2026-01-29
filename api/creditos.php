<?php
// LIMPIAR CUALQUIER BUFFER ANTERIOR
while (ob_get_level()) {
    ob_end_clean();
}

// INICIAR SESIÓN Y HEADERS
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// CONTROL DE ERRORES
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// REQUERIR ARCHIVOS
require_once '../database/conexion.php';
require_once 'respuestas.php';

// VERIFICAR CONEXIÓN
if (!$conn || $conn->connect_error) {
    respuestaError('Error de conexión a BD: ' . ($conn ? $conn->connect_error : 'Conexión nula'));
}

// OBTENER ACCIÓN
$action = isset($_GET['action']) ? $_GET['action'] : '';

// PROCESAR
switch ($action) {
    case 'listar':
        listarCreditos($conn);
        break;
    case 'listar-historial':
        listarHistorialCreditos($conn);
        break;
    case 'obtener':
        obtenerCredito($conn);
        break;
    case 'detalles':
        obtenerDetallesCredito($conn);
        break;
    case 'crear':
        crearCredito($conn);
        break;
    case 'actualizar':
        actualizarCredito($conn);
        break;
    case 'pagar':
        pagarCredito($conn);
        break;
    case 'eliminar':
        eliminarCredito($conn);
        break;
    default:
        respuestaError('Acción no válida: ' . $action);
}

// ========== LISTAR CRÉDITOS PENDIENTES ==========
function listarCreditos($conn) {
    // Mostrar solo créditos PENDIENTES (estado = 'Pendiente')
    $query = "SELECT cr.id_credito, cr.id_cliente, c.nombre_cliente, c.apellido_cliente, 
              cr.monto_total, cr.monto_pagado, cr.saldo_pendiente, cr.fecha_creacion, cr.estado
              FROM Creditos cr
              JOIN Clientes c ON cr.id_cliente = c.id_cliente
              WHERE cr.estado = 'Pendiente'
              ORDER BY cr.fecha_creacion DESC";
    
    $result = $conn->query($query);
    
    if (!$result) {
        respuestaError('Error al listar créditos: ' . $conn->error);
    }
    
    $creditos = array();
    while ($row = $result->fetch_assoc()) {
        $creditos[] = $row;
    }
    
    respuestaExito('Créditos pendientes obtenidos', $creditos);
}

// ========== LISTAR HISTORIAL DE CRÉDITOS PAGADOS ==========
function listarHistorialCreditos($conn) {
    // Mostrar créditos PAGADOS (estado = 'Pagado')
    $query = "SELECT cr.id_credito, cr.id_cliente, c.nombre_cliente, c.apellido_cliente, 
              cr.monto_total, cr.monto_pagado, cr.saldo_pendiente, cr.fecha_creacion, cr.fecha_actualizacion, cr.estado
              FROM Creditos cr
              JOIN Clientes c ON cr.id_cliente = c.id_cliente
              WHERE cr.estado = 'Pagado'
              ORDER BY cr.fecha_actualizacion DESC";
    
    $result = $conn->query($query);
    
    if (!$result) {
        respuestaError('Error al listar historial: ' . $conn->error);
    }
    
    $creditos = array();
    while ($row = $result->fetch_assoc()) {
        $creditos[] = $row;
    }
    
    respuestaExito('Historial de créditos pagados obtenido', $creditos);
}

// ========== OBTENER DETALLES DE UN CRÉDITO (PRODUCTOS) ==========
function obtenerDetallesCredito($conn) {
    $id_credito = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id_credito <= 0) {
        respuestaError('ID de crédito inválido');
    }
    
    // Obtener info del crédito PRIMERO (incluyendo id_venta)
    $query = "SELECT cr.*, c.nombre_cliente, c.apellido_cliente, c.telefono, c.correo
              FROM Creditos cr
              JOIN Clientes c ON cr.id_cliente = c.id_cliente
              WHERE cr.id_credito = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id_credito);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        respuestaError('Crédito no encontrado');
    }
    
    $credito = $result->fetch_assoc();
    $stmt->close();
    
    // Obtener detalles de los productos (usando el id_venta del crédito)
    $detalles = array();
    
    if($credito['id_venta'] && $credito['id_venta'] != null) {
        $id_venta = intval($credito['id_venta']);
        
        $query = "SELECT dv.id_detalle, dv.id_producto, p.nombre_producto, dv.cantidad, 
                  dv.precio_unitario, dv.subtotal, v.fecha_venta, v.tipo_venta
                  FROM DetallesVenta dv
                  JOIN Productos p ON dv.id_producto = p.id_producto
                  JOIN Ventas v ON dv.id_venta = v.id_venta
                  WHERE dv.id_venta = ?
                  ORDER BY v.fecha_venta DESC";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $id_venta);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $detalles[] = $row;
        }
        
        $stmt->close();
    }
    
    respuestaExito('Detalles obtenidos', array(
        'credito' => $credito,
        'productos' => $detalles
    ));
}

// ========== OBTENER CRÉDITO ==========
function obtenerCredito($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        echo json_encode(array('exito' => false, 'mensaje' => 'ID inválido'));
        return;
    }
    
    $query = "SELECT cr.*, c.nombre_cliente, c.apellido_cliente, c.telefono, c.correo
              FROM Creditos cr
              JOIN Clientes c ON cr.id_cliente = c.id_cliente
              WHERE cr.id_credito = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode(array('exito' => true, 'mensaje' => 'Crédito obtenido', 'datos' => $row));
    } else {
        echo json_encode(array('exito' => false, 'mensaje' => 'Crédito no encontrado'));
    }
    $stmt->close();
}

// ========== CREAR CRÉDITO ==========
function crearCredito($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id_cliente']) || !isset($data['monto_total'])) {
        echo json_encode(array('exito' => false, 'mensaje' => 'Datos incompletos'));
        return;
    }
    
    $id_cliente = intval($data['id_cliente']);
    $monto_total = floatval($data['monto_total']);
    $monto_pagado = isset($data['monto_pagado']) ? floatval($data['monto_pagado']) : 0;
    $saldo_pendiente = isset($data['saldo_pendiente']) ? floatval($data['saldo_pendiente']) : $monto_total;
    $estado = isset($data['estado']) ? $data['estado'] : 'Pendiente';
    $fecha_creacion = date('Y-m-d H:i:s');
    
    $query = "INSERT INTO Creditos (id_cliente, monto_total, monto_pagado, saldo_pendiente, estado, fecha_creacion)
              VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('idddss', $id_cliente, $monto_total, $monto_pagado, $saldo_pendiente, $estado, $fecha_creacion);
    
    if (!$stmt->execute()) {
        echo json_encode(array('exito' => false, 'mensaje' => 'Error al crear crédito: ' . $conn->error));
        $stmt->close();
        return;
    }
    
    $id_credito = $conn->insert_id;
    $stmt->close();
    
    echo json_encode(array('exito' => true, 'mensaje' => 'Crédito creado', 'datos' => array('id_credito' => $id_credito)));
}

// ========== PAGAR CRÉDITO ==========
function pagarCredito($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id_credito']) || !isset($data['monto_pago'])) {
        echo json_encode(array('exito' => false, 'mensaje' => 'Datos incompletos'));
        return;
    }
    
    $id_credito = intval($data['id_credito']);
    $monto_pago = floatval($data['monto_pago']);
    
    // Obtener crédito actual
    $query = "SELECT monto_pagado, saldo_pendiente FROM Creditos WHERE id_credito = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id_credito);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(array('exito' => false, 'mensaje' => 'Crédito no encontrado'));
        $stmt->close();
        return;
    }
    
    $credito = $result->fetch_assoc();
    $nuevo_pagado = $credito['monto_pagado'] + $monto_pago;
    $nuevo_saldo = $credito['saldo_pendiente'] - $monto_pago;
    $nuevo_estado = $nuevo_saldo <= 0 ? 'Pagado' : 'Pendiente';
    $stmt->close();
    
    // Actualizar crédito
    $query = "UPDATE Creditos SET monto_pagado = ?, saldo_pendiente = ?, estado = ? WHERE id_credito = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ddsi', $nuevo_pagado, $nuevo_saldo, $nuevo_estado, $id_credito);
    
    if (!$stmt->execute()) {
        echo json_encode(array('exito' => false, 'mensaje' => 'Error al actualizar crédito: ' . $conn->error));
        $stmt->close();
        return;
    }
    
    $stmt->close();
    echo json_encode(array('exito' => true, 'mensaje' => 'Crédito actualizado', 'datos' => array('saldo_pendiente' => $nuevo_saldo)));
}

// ========== ACTUALIZAR CRÉDITO ==========
function actualizarCredito($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id_credito'])) {
        echo json_encode(array('exito' => false, 'mensaje' => 'ID inválido'));
        return;
    }
    
    $id_credito = intval($data['id_credito']);
    $estado = isset($data['estado']) ? $data['estado'] : 'Pendiente';
    
    $query = "UPDATE Creditos SET estado = ? WHERE id_credito = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('si', $estado, $id_credito);
    
    if (!$stmt->execute()) {
        echo json_encode(array('exito' => false, 'mensaje' => 'Error: ' . $conn->error));
        $stmt->close();
        return;
    }
    
    $stmt->close();
    echo json_encode(array('exito' => true, 'mensaje' => 'Crédito actualizado'));
}

// ========== ELIMINAR CRÉDITO ==========
function eliminarCredito($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        echo json_encode(array('exito' => false, 'mensaje' => 'ID inválido'));
        return;
    }
    
    $query = "DELETE FROM Creditos WHERE id_credito = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    
    if (!$stmt->execute()) {
        echo json_encode(array('exito' => false, 'mensaje' => 'Error: ' . $conn->error));
        $stmt->close();
        return;
    }
    
    $stmt->close();
    echo json_encode(array('exito' => true, 'mensaje' => 'Crédito eliminado'));
}
?>
