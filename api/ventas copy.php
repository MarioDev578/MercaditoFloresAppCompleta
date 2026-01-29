<?php
/*
═══════════════════════════════════════════════════════════════════════
    API VENTAS v3.0
    Gestión completa de ventas con clientes y deudas
═══════════════════════════════════════════════════════════════════════
*/

header('Content-Type: application/json');
session_start();

require_once '../database/conexion.php';

// Verificar autenticación
if (!isset($_SESSION['usuario'])) {
    http_response_code(401);
    die(json_encode(['success' => false, 'message' => 'No autenticado']));
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'crear':
        crearVenta();
        break;
    
    case 'listar':
        listarVentas();
        break;
    
    case 'obtener':
        obtenerVenta();
        break;
    
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
}

/**
 * CREAR VENTA
 * POST: items[], total, tipo_venta, id_cliente (opcional)
 */
function crearVenta() {
    global $conn;
    
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Validar entrada
        if (!isset($input['items']) || !is_array($input['items']) || count($input['items']) === 0) {
            throw new Exception('Items vacíos');
        }
        
        if (!isset($input['total']) || floatval($input['total']) <= 0) {
            throw new Exception('Total inválido');
        }
        
        if (!isset($input['tipo_venta'])) {
            throw new Exception('Tipo de venta requerido');
        }
        
        $tipoVenta = $input['tipo_venta']; // 'contado' o 'credito'
        $idCliente = $input['id_cliente'] ?? null;
        $total = floatval($input['total']);
        
        // Validar que si es crédito, tiene cliente
        if ($tipoVenta === 'credito' && !$idCliente) {
            throw new Exception('Cliente requerido para venta a crédito');
        }
        
        // Iniciar transacción
        $conn->begin_transaction();
        
        try {
            // 1. Insertar venta
            $stmt = $conn->prepare("
                INSERT INTO ventas (
                    id_usuario,
                    id_cliente,
                    total,
                    tipo_venta,
                    estado,
                    fecha_venta
                ) VALUES (?, ?, ?, ?, ?, NOW())
            ");
            
            $usuarioId = $_SESSION['usuario_id'] ?? 1;
            $estado = 'completada';
            
            $stmt->bind_param(
                'iiiss',
                $usuarioId,
                $idCliente,
                $total,
                $tipoVenta,
                $estado
            );
            
            if (!$stmt->execute()) {
                throw new Exception('Error al insertar venta: ' . $stmt->error);
            }
            
            $ventaId = $conn->insert_id;
            $stmt->close();
            
            // 2. Insertar detalles de venta
            $stmtDetalle = $conn->prepare("
                INSERT INTO venta_detalles (
                    id_venta,
                    id_producto,
                    cantidad,
                    precio_unitario,
                    subtotal
                ) VALUES (?, ?, ?, ?, ?)
            ");
            
            foreach ($input['items'] as $item) {
                $idProducto = intval($item['id_producto']);
                $cantidad = intval($item['cantidad']);
                $precioUnitario = floatval($item['precio_unitario']);
                $subtotal = floatval($item['subtotal']);
                
                $stmtDetalle->bind_param(
                    'iiiii',
                    $ventaId,
                    $idProducto,
                    $cantidad,
                    $precioUnitario,
                    $subtotal
                );
                
                if (!$stmtDetalle->execute()) {
                    throw new Exception('Error al insertar detalle: ' . $stmtDetalle->error);
                }
                
                // Actualizar stock de producto
                $stmtStock = $conn->prepare("
                    UPDATE productos 
                    SET stock = stock - ? 
                    WHERE id_producto = ? AND stock >= ?
                ");
                
                $stmtStock->bind_param('iii', $cantidad, $idProducto, $cantidad);
                
                if (!$stmtStock->execute()) {
                    throw new Exception('Stock insuficiente para producto ID: ' . $idProducto);
                }
                
                $stmtStock->close();
            }
            
            $stmtDetalle->close();
            
            // 3. Si es crédito, registrar deuda
            if ($tipoVenta === 'credito' && $idCliente) {
                $stmtDeuda = $conn->prepare("
                    INSERT INTO deudas (
                        id_cliente,
                        id_venta,
                        monto,
                        tipo,
                        estado,
                        fecha_registro
                    ) VALUES (?, ?, ?, ?, ?, NOW())
                ");
                
                $tipo = 'venta_credito';
                $estado = 'pendiente';
                
                $stmtDeuda->bind_param(
                    'iiiss',
                    $idCliente,
                    $ventaId,
                    $total,
                    $tipo,
                    $estado
                );
                
                if (!$stmtDeuda->execute()) {
                    throw new Exception('Error al registrar deuda: ' . $stmtDeuda->error);
                }
                
                $stmtDeuda->close();
                
                // Actualizar deuda total del cliente
                $stmtActDeuda = $conn->prepare("
                    UPDATE clientes 
                    SET deuda_total = deuda_total + ? 
                    WHERE id_cliente = ?
                ");
                
                $stmtActDeuda->bind_param('di', $total, $idCliente);
                
                if (!$stmtActDeuda->execute()) {
                    throw new Exception('Error al actualizar deuda del cliente');
                }
                
                $stmtActDeuda->close();
            }
            
            // Confirmar transacción
            $conn->commit();
            
            echo json_encode([
                'success' => true,
                'message' => 'Venta registrada exitosamente',
                'data' => [
                    'id_venta' => $ventaId,
                    'total' => $total,
                    'tipo_venta' => $tipoVenta,
                    'id_cliente' => $idCliente,
                    'fecha' => date('Y-m-d H:i:s')
                ]
            ]);
            
        } catch (Exception $e) {
            $conn->rollback();
            throw $e;
        }
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}

/**
 * LISTAR VENTAS
 * GET: ?action=listar&filtro=hoy|semana|mes&id_cliente=X
 */
function listarVentas() {
    global $conn;
    
    try {
        $filtro = $_GET['filtro'] ?? 'todos';
        $idCliente = $_GET['id_cliente'] ?? null;
        
        $where = '1=1';
        
        if ($filtro === 'hoy') {
            $where .= " AND DATE(v.fecha_venta) = DATE(NOW())";
        } elseif ($filtro === 'semana') {
            $where .= " AND DATE(v.fecha_venta) >= DATE_SUB(DATE(NOW()), INTERVAL 7 DAY)";
        } elseif ($filtro === 'mes') {
            $where .= " AND MONTH(v.fecha_venta) = MONTH(NOW()) 
                     AND YEAR(v.fecha_venta) = YEAR(NOW())";
        }
        
        if ($idCliente) {
            $idCliente = intval($idCliente);
            $where .= " AND v.id_cliente = $idCliente";
        }
        
        $query = "
            SELECT 
                v.id_venta,
                v.id_cliente,
                c.nombre_cliente,
                v.total,
                v.tipo_venta,
                v.estado,
                v.fecha_venta
            FROM ventas v
            LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
            WHERE $where
            ORDER BY v.fecha_venta DESC
            LIMIT 100
        ";
        
        $result = $conn->query($query);
        
        if (!$result) {
            throw new Exception('Error en consulta: ' . $conn->error);
        }
        
        $ventas = [];
        while ($row = $result->fetch_assoc()) {
            $ventas[] = $row;
        }
        
        echo json_encode([
            'success' => true,
            'data' => $ventas
        ]);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}

/**
 * OBTENER VENTA ESPECÍFICA
 * GET: ?action=obtener&id=X
 */
function obtenerVenta() {
    global $conn;
    
    try {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            throw new Exception('ID de venta requerido');
        }
        
        $id = intval($id);
        
        // Obtener venta
        $query = "
            SELECT 
                v.id_venta,
                v.id_cliente,
                c.nombre_cliente,
                c.telefono,
                c.deuda_total,
                v.total,
                v.tipo_venta,
                v.estado,
                v.fecha_venta,
                u.nombre_usuario
            FROM ventas v
            LEFT JOIN clientes c ON v.id_cliente = c.id_cliente
            LEFT JOIN usuarios u ON v.id_usuario = u.id_usuario
            WHERE v.id_venta = ?
        ";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $venta = $stmt->get_result()->fetch_assoc();
        
        if (!$venta) {
            throw new Exception('Venta no encontrada');
        }
        
        $stmt->close();
        
        // Obtener detalles
        $queryDetalles = "
            SELECT 
                vd.id_producto,
                p.nombre_producto,
                p.codigo_barras,
                vd.cantidad,
                vd.precio_unitario,
                vd.subtotal
            FROM venta_detalles vd
            JOIN productos p ON vd.id_producto = p.id_producto
            WHERE vd.id_venta = ?
            ORDER BY vd.id_venta DESC
        ";
        
        $stmtDet = $conn->prepare($queryDetalles);
        $stmtDet->bind_param('i', $id);
        $stmtDet->execute();
        $detalles = $stmtDet->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmtDet->close();
        
        echo json_encode([
            'success' => true,
            'data' => [
                'venta' => $venta,
                'detalles' => $detalles
            ]
        ]);
        
    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}

?>
