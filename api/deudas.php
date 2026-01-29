<?php
/*
═══════════════════════════════════════════════════════════════════════
    API DEUDAS v3.0
    Gestión de deudas de clientes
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
        crearDeuda();
        break;
    
    case 'listar':
        listarDeudas();
        break;
    
    case 'obtener_cliente':
        obtenerDeudasCliente();
        break;
    
    case 'pagar':
        registrarPago();
        break;
    
    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
}

/**
 * CREAR DEUDA
 * POST: id_cliente, id_venta, monto, tipo
 */
function crearDeuda() {
    global $conn;
    
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $idCliente = intval($input['id_cliente'] ?? 0);
        $idVenta = intval($input['id_venta'] ?? 0);
        $monto = floatval($input['monto'] ?? 0);
        $tipo = $input['tipo'] ?? 'venta_credito';
        
        if ($idCliente <= 0 || $monto <= 0) {
            throw new Exception('Datos inválidos');
        }
        
        $stmt = $conn->prepare("
            INSERT INTO deudas (
                id_cliente,
                id_venta,
                monto,
                tipo,
                estado,
                fecha_registro
            ) VALUES (?, ?, ?, ?, 'pendiente', NOW())
        ");
        
        $stmt->bind_param('iids', $idCliente, $idVenta, $monto, $tipo);
        
        if (!$stmt->execute()) {
            throw new Exception('Error al crear deuda: ' . $stmt->error);
        }
        
        $deudaId = $conn->insert_id;
        $stmt->close();
        
        // Actualizar deuda total del cliente
        $stmtActualizar = $conn->prepare("
            UPDATE clientes 
            SET deuda_total = deuda_total + ? 
            WHERE id_cliente = ?
        ");
        
        $stmtActualizar->bind_param('di', $monto, $idCliente);
        $stmtActualizar->execute();
        $stmtActualizar->close();
        
        echo json_encode([
            'success' => true,
            'message' => 'Deuda registrada',
            'data' => ['id_deuda' => $deudaId]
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
 * LISTAR TODAS LAS DEUDAS
 * GET: ?action=listar&estado=pendiente|pagada&orden=monto|fecha
 */
function listarDeudas() {
    global $conn;
    
    try {
        $estado = $_GET['estado'] ?? 'pendiente';
        $orden = $_GET['orden'] ?? 'fecha DESC';
        
        $estados_validos = ['pendiente', 'pagada', 'parcial'];
        if (!in_array($estado, $estados_validos)) {
            $estado = 'pendiente';
        }
        
        $query = "
            SELECT 
                d.id_deuda,
                d.id_cliente,
                c.nombre_cliente,
                d.id_venta,
                d.monto,
                d.tipo,
                d.estado,
                d.fecha_registro,
                d.fecha_pago,
                d.monto_pagado,
                d.saldo
            FROM deudas d
            JOIN clientes c ON d.id_cliente = c.id_cliente
            WHERE d.estado = '$estado'
            ORDER BY $orden
            LIMIT 100
        ";
        
        $result = $conn->query($query);
        
        if (!$result) {
            throw new Exception('Error en consulta: ' . $conn->error);
        }
        
        $deudas = [];
        while ($row = $result->fetch_assoc()) {
            $deudas[] = $row;
        }
        
        echo json_encode([
            'success' => true,
            'data' => $deudas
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
 * OBTENER DEUDAS DE UN CLIENTE
 * GET: ?action=obtener_cliente&id_cliente=X&estado=pendiente
 */
function obtenerDeudasCliente() {
    global $conn;
    
    try {
        $idCliente = intval($_GET['id_cliente'] ?? 0);
        $estado = $_GET['estado'] ?? 'pendiente';
        
        if ($idCliente <= 0) {
            throw new Exception('ID de cliente requerido');
        }
        
        $where = 'd.id_cliente = ' . $idCliente;
        if ($estado !== 'todos') {
            $where .= " AND d.estado = '$estado'";
        }
        
        $query = "
            SELECT 
                d.id_deuda,
                d.monto,
                d.tipo,
                d.estado,
                d.fecha_registro,
                d.fecha_pago,
                d.monto_pagado,
                d.saldo,
                v.fecha_venta,
                (d.monto - COALESCE(d.monto_pagado, 0)) as balance
            FROM deudas d
            LEFT JOIN ventas v ON d.id_venta = v.id_venta
            WHERE $where
            ORDER BY d.fecha_registro DESC
        ";
        
        $result = $conn->query($query);
        
        if (!$result) {
            throw new Exception('Error en consulta: ' . $conn->error);
        }
        
        $deudas = [];
        $totalDeuda = 0;
        
        while ($row = $result->fetch_assoc()) {
            $deudas[] = $row;
            $totalDeuda += floatval($row['balance'] ?? 0);
        }
        
        echo json_encode([
            'success' => true,
            'data' => [
                'deudas' => $deudas,
                'total_deuda' => $totalDeuda,
                'cantidad' => count($deudas)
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

/**
 * REGISTRAR PAGO DE DEUDA
 * POST: id_deuda, monto_pago
 */
function registrarPago() {
    global $conn;
    
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $idDeuda = intval($input['id_deuda'] ?? 0);
        $montoPago = floatval($input['monto_pago'] ?? 0);
        
        if ($idDeuda <= 0 || $montoPago <= 0) {
            throw new Exception('Datos inválidos');
        }
        
        // Obtener deuda actual
        $stmtObtener = $conn->prepare("
            SELECT d.id_cliente, d.monto, d.monto_pagado 
            FROM deudas 
            WHERE id_deuda = ?
        ");
        
        $stmtObtener->bind_param('i', $idDeuda);
        $stmtObtener->execute();
        $deuda = $stmtObtener->get_result()->fetch_assoc();
        $stmtObtener->close();
        
        if (!$deuda) {
            throw new Exception('Deuda no encontrada');
        }
        
        $montoPagadoAnterior = floatval($deuda['monto_pagado'] ?? 0);
        $montoPagadoNuevo = $montoPagadoAnterior + $montoPago;
        $montoTotal = floatval($deuda['monto']);
        
        // Validar que no pague más de lo debido
        if ($montoPagadoNuevo > $montoTotal) {
            throw new Exception('Monto de pago excede la deuda');
        }
        
        // Determinar nuevo estado
        $nuevoEstado = 'pagada';
        if ($montoPagadoNuevo < $montoTotal) {
            $nuevoEstado = 'parcial';
        }
        
        // Actualizar deuda
        $stmt = $conn->prepare("
            UPDATE deudas 
            SET monto_pagado = monto_pagado + ?,
                saldo = ? - monto_pagado - ?,
                estado = ?,
                fecha_pago = NOW()
            WHERE id_deuda = ?
        ");
        
        $saldo = $montoTotal - $montoPagadoNuevo;
        $stmt->bind_param('ddisi', $montoPago, $montoTotal, $montoPago, $nuevoEstado, $idDeuda);
        
        if (!$stmt->execute()) {
            throw new Exception('Error al registrar pago: ' . $stmt->error);
        }
        
        $stmt->close();
        
        // Actualizar deuda total del cliente
        $stmtActualizar = $conn->prepare("
            UPDATE clientes 
            SET deuda_total = deuda_total - ? 
            WHERE id_cliente = ?
        ");
        
        $idCliente = $deuda['id_cliente'];
        $stmtActualizar->bind_param('di', $montoPago, $idCliente);
        $stmtActualizar->execute();
        $stmtActualizar->close();
        
        echo json_encode([
            'success' => true,
            'message' => 'Pago registrado exitosamente',
            'data' => [
                'id_deuda' => $idDeuda,
                'monto_pagado' => $montoPago,
                'saldo_restante' => $saldo,
                'estado' => $nuevoEstado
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
