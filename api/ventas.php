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
        listarVentas($conn);
        break;
    case 'obtener':
        obtenerVenta($conn);
        break;
    case 'crear':
        crearVenta($conn);
        break;
    case 'detalles':
        obtenerDetallesVenta($conn);
        break;
    case 'actualizar':
        actualizarVenta($conn);
        break;
    case 'eliminar':
        eliminarVenta($conn);
        break;
    default:
        respuestaError('Acción no válida: ' . $action);
}

// ========== LISTAR VENTAS ==========
function listarVentas($conn) {
    // Verificar si se pide solo ventas de hoy
    $soloHoy = isset($_GET['hoy']) && $_GET['hoy'] === '1';
    
    $query = "SELECT v.id_venta, IFNULL(c.nombre_cliente, 'Mostrador') as nombre_cliente, u.nombre_usuario, v.fecha_venta, v.total, v.estado, v.tipo_venta
              FROM Ventas v
              LEFT JOIN Clientes c ON v.id_cliente = c.id_cliente
              JOIN Usuarios u ON v.id_usuario = u.id_usuario";
    
    // Si se pide solo hoy, filtrar por fecha actual
    if ($soloHoy) {
        $query .= " WHERE DATE(v.fecha_venta) = CURDATE()";
    }
    
    $query .= " ORDER BY v.fecha_venta DESC";
    
    $result = $conn->query($query);
    
    if (!$result) {
        echo json_encode(array('exito' => false, 'mensaje' => 'Error: ' . $conn->error));
        return;
    }
    
    $ventas = array();
    while ($row = $result->fetch_assoc()) {
        $ventas[] = $row;
    }
    
    echo json_encode(array('exito' => true, 'mensaje' => 'Ventas obtenidas', 'datos' => $ventas));
}

// ========== OBTENER VENTA ==========
function obtenerVenta($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        echo json_encode(array('exito' => false, 'mensaje' => 'ID inválido'));
        return;
    }
    
    $query = "SELECT v.*, IFNULL(c.nombre_cliente, 'Mostrador') as nombre_cliente, u.nombre_usuario 
              FROM Ventas v
              LEFT JOIN Clientes c ON v.id_cliente = c.id_cliente
              JOIN Usuarios u ON v.id_usuario = u.id_usuario
              WHERE v.id_venta = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode(array('exito' => true, 'mensaje' => 'Venta obtenida', 'datos' => $row));
    } else {
        echo json_encode(array('exito' => false, 'mensaje' => 'Venta no encontrada'));
    }
    $stmt->close();
}

// ========== CREAR VENTA ==========
function crearVenta($conn) {
    try {
        // Obtener y validar datos
        $input = file_get_contents('php://input');
        
        // LOG PARA DEBUGGING
        error_log('DEBUG: Entrada recibida: ' . $input);
        error_log('DEBUG: Content-Type: ' . (isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : 'No definido'));
        
        if (empty($input)) {
            error_log('DEBUG: Input vacío');
            respuestaError('No hay datos en la petición');
        }
        
        $data = json_decode($input, true);
        if ($data === null) {
            error_log('DEBUG: JSON inválido. Error: ' . json_last_error_msg());
            respuestaError('Formato JSON inválido: ' . json_last_error_msg());
        }
        
        if (!isset($data['detalles']) || empty($data['detalles'])) {
            respuestaError('Falta detalles o está vacío');
        }
        
        // Calcular total
        $total = 0;
        foreach ($data['detalles'] as $detalle) {
            $cantidad = floatval($detalle['cantidad'] ?? 0);
            $precio = floatval($detalle['precio_unitario'] ?? 0);
            $total += $cantidad * $precio;
        }
        
        // Preparar datos
        $id_cliente = isset($data['id_cliente']) && !empty($data['id_cliente']) ? intval($data['id_cliente']) : NULL;
        $id_usuario = isset($_SESSION['id_usuario']) ? intval($_SESSION['id_usuario']) : 1;
        $fecha_venta = date('Y-m-d H:i:s');
        $tipo_venta = isset($data['tipo_venta']) && !empty($data['tipo_venta']) ? (string)$data['tipo_venta'] : 'contado';
        $estado = ($tipo_venta === 'credito') ? 'Pendiente' : 'Completada';
        
        // Validar que tipo_venta sea válido
        if (!in_array($tipo_venta, ['contado', 'credito'])) {
            $tipo_venta = 'contado';
        }
        
        error_log('DEBUG: Preparando inserción - id_cliente=' . $id_cliente . ', tipo_venta=' . $tipo_venta . ', estado=' . $estado);
        
        // Insertar venta
        $query = "INSERT INTO Ventas (id_cliente, id_usuario, fecha_venta, total, tipo_venta, estado)
                  VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            respuestaError('Error al preparar query: ' . $conn->error);
        }
        
        // Usar 'i' para NULL en id_cliente, 'i' para id_usuario, 's' para fecha, 'd' para total, 's' para tipo_venta y estado
        $stmt->bind_param('iisdss', $id_cliente, $id_usuario, $fecha_venta, $total, $tipo_venta, $estado);
        
        if (!$stmt->execute()) {
            respuestaError('Error al insertar venta: ' . $conn->error);
        }
        
        $id_venta = $conn->insert_id;
        $stmt->close();
        
        // Insertar detalles
        $detalle_query = "INSERT INTO DetallesVenta (id_venta, id_producto, cantidad, precio_unitario, subtotal)
                          VALUES (?, ?, ?, ?, ?)";
        
        foreach ($data['detalles'] as $detalle) {
            $id_producto = intval($detalle['id_producto'] ?? 0);
            $cantidad = intval($detalle['cantidad'] ?? 0);
            $precio_unitario = floatval($detalle['precio_unitario'] ?? 0);
            $subtotal = $cantidad * $precio_unitario;
            
            $detalle_stmt = $conn->prepare($detalle_query);
            if (!$detalle_stmt) {
                respuestaError('Error al preparar detalle: ' . $conn->error);
            }
            
            $detalle_stmt->bind_param('iiidd', $id_venta, $id_producto, $cantidad, $precio_unitario, $subtotal);
            
            if (!$detalle_stmt->execute()) {
                respuestaError('Error al insertar detalle: ' . $conn->error);
            }
            $detalle_stmt->close();
            
            // ACTUALIZAR STOCK DEL PRODUCTO
            $stock_query = "UPDATE Productos SET stock = stock - ? WHERE id_producto = ?";
            $stock_stmt = $conn->prepare($stock_query);
            if (!$stock_stmt) {
                respuestaError('Error al preparar actualización de stock: ' . $conn->error);
            }
            
            $stock_stmt->bind_param('ii', $cantidad, $id_producto);
            if (!$stock_stmt->execute()) {
                respuestaError('Error al actualizar stock del producto ' . $id_producto . ': ' . $conn->error);
            }
            $stock_stmt->close();
            
            error_log('DEBUG: Stock actualizado - Producto: ' . $id_producto . ', Cantidad restada: ' . $cantidad);
        }
        
        respuestaExito('Venta creada exitosamente', array('id_venta' => $id_venta, 'total' => $total));
        
    } catch (Exception $e) {
        respuestaError('Excepción en crearVenta: ' . $e->getMessage());
    }
}

// ========== OBTENER DETALLES VENTA ==========
function obtenerDetallesVenta($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        echo json_encode(array('exito' => false, 'mensaje' => 'ID inválido'));
        return;
    }
    
    $query = "SELECT dv.*, p.nombre_producto 
              FROM DetallesVenta dv
              JOIN Productos p ON dv.id_producto = p.id_producto
              WHERE dv.id_venta = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if (!$result) {
        echo json_encode(array('exito' => false, 'mensaje' => 'Error: ' . $conn->error));
        $stmt->close();
        return;
    }
    
    $detalles = array();
    while ($row = $result->fetch_assoc()) {
        $detalles[] = $row;
    }
    
    echo json_encode(array('exito' => true, 'mensaje' => 'Detalles obtenidos', 'datos' => $detalles));
    $stmt->close();
}

// ========== ACTUALIZAR VENTA ==========
function actualizarVenta($conn) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id_venta']) || !isset($data['id_cliente'])) {
        echo json_encode(array('exito' => false, 'mensaje' => 'Datos incompletos'));
        return;
    }
    
    $id_venta = intval($data['id_venta']);
    $id_cliente = intval($data['id_cliente']);
    $estado = isset($data['estado']) ? $data['estado'] : 'Completada';
    
    $query = "UPDATE Ventas SET id_cliente = ?, estado = ? WHERE id_venta = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('isi', $id_cliente, $estado, $id_venta);
    
    if ($stmt->execute()) {
        echo json_encode(array('exito' => true, 'mensaje' => 'Venta actualizada'));
    } else {
        echo json_encode(array('exito' => false, 'mensaje' => 'Error: ' . $conn->error));
    }
    $stmt->close();
}

// ========== ELIMINAR VENTA ==========
function eliminarVenta($conn) {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        echo json_encode(array('exito' => false, 'mensaje' => 'ID inválido'));
        return;
    }
    
    // Eliminar detalles primero
    $detalle_query = "DELETE FROM DetallesVenta WHERE id_venta = ?";
    $stmt = $conn->prepare($detalle_query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    
    // Luego eliminar la venta
    $query = "DELETE FROM Ventas WHERE id_venta = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        echo json_encode(array('exito' => true, 'mensaje' => 'Venta eliminada'));
    } else {
        echo json_encode(array('exito' => false, 'mensaje' => 'Error: ' . $conn->error));
    }
    $stmt->close();
}
?>
