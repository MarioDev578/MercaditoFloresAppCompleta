/*
═══════════════════════════════════════════════════════════════════════
    SCHEMA DE DEUDAS Y VENTAS v3.0
    Mercadito Flores - Sistema de Gestión de Ventas y Deudas
═══════════════════════════════════════════════════════════════════════
*/

-- ═══════════════════════════════════════════════════════════════════
-- TABLAS REQUERIDAS
-- ═══════════════════════════════════════════════════════════════════

/*
    TABLA: ventas
    Descripción: Registro de todas las ventas realizadas
*/
CREATE TABLE IF NOT EXISTS `ventas` (
    `id_venta` INT PRIMARY KEY AUTO_INCREMENT,
    `id_usuario` INT NOT NULL,
    `id_cliente` INT,
    `total` DECIMAL(10, 2) NOT NULL,
    `tipo_venta` ENUM('contado', 'credito') NOT NULL DEFAULT 'contado',
    `estado` ENUM('completada', 'cancelada', 'devuelta') NOT NULL DEFAULT 'completada',
    `fecha_venta` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_usuario (id_usuario),
    INDEX idx_cliente (id_cliente),
    INDEX idx_fecha (fecha_venta),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE RESTRICT,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*
    TABLA: venta_detalles
    Descripción: Detalles de productos en cada venta
*/
CREATE TABLE IF NOT EXISTS `venta_detalles` (
    `id_detalle` INT PRIMARY KEY AUTO_INCREMENT,
    `id_venta` INT NOT NULL,
    `id_producto` INT NOT NULL,
    `cantidad` INT NOT NULL,
    `precio_unitario` DECIMAL(10, 2) NOT NULL,
    `subtotal` DECIMAL(10, 2) NOT NULL,
    INDEX idx_venta (id_venta),
    INDEX idx_producto (id_producto),
    FOREIGN KEY (id_venta) REFERENCES ventas(id_venta) ON DELETE CASCADE,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*
    TABLA: deudas
    Descripción: Registro de deudas de clientes
*/
CREATE TABLE IF NOT EXISTS `deudas` (
    `id_deuda` INT PRIMARY KEY AUTO_INCREMENT,
    `id_cliente` INT NOT NULL,
    `id_venta` INT,
    `monto` DECIMAL(10, 2) NOT NULL,
    `monto_pagado` DECIMAL(10, 2) DEFAULT 0,
    `saldo` DECIMAL(10, 2) GENERATED ALWAYS AS (monto - COALESCE(monto_pagado, 0)) STORED,
    `tipo` VARCHAR(50) NOT NULL DEFAULT 'venta_credito',
    `estado` ENUM('pendiente', 'parcial', 'pagada') NOT NULL DEFAULT 'pendiente',
    `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `fecha_pago` DATETIME,
    INDEX idx_cliente (id_cliente),
    INDEX idx_venta (id_venta),
    INDEX idx_estado (estado),
    INDEX idx_fecha (fecha_registro),
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente) ON DELETE CASCADE,
    FOREIGN KEY (id_venta) REFERENCES ventas(id_venta) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*
    TABLA: pagos_deuda
    Descripción: Histórico de pagos realizados
*/
CREATE TABLE IF NOT EXISTS `pagos_deuda` (
    `id_pago` INT PRIMARY KEY AUTO_INCREMENT,
    `id_deuda` INT NOT NULL,
    `monto` DECIMAL(10, 2) NOT NULL,
    `metodo_pago` ENUM('efectivo', 'cheque', 'tarjeta', 'transferencia') NOT NULL DEFAULT 'efectivo',
    `referencia` VARCHAR(100),
    `fecha_pago` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `id_usuario` INT,
    `observaciones` TEXT,
    INDEX idx_deuda (id_deuda),
    INDEX idx_fecha (fecha_pago),
    FOREIGN KEY (id_deuda) REFERENCES deudas(id_deuda) ON DELETE CASCADE,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ═══════════════════════════════════════════════════════════════════
-- MODIFICACIONES A TABLAS EXISTENTES
-- ═══════════════════════════════════════════════════════════════════

-- Agregar columna deuda_total a clientes si no existe
ALTER TABLE `clientes` 
ADD COLUMN IF NOT EXISTS `deuda_total` DECIMAL(10, 2) DEFAULT 0,
ADD INDEX IF NOT EXISTS idx_deuda (deuda_total);

-- Agregar campo codigo_barras a productos si no existe
ALTER TABLE `productos` 
ADD COLUMN IF NOT EXISTS `codigo_barras` VARCHAR(50) UNIQUE,
ADD INDEX IF NOT EXISTS idx_codigo_barras (codigo_barras);

-- ═══════════════════════════════════════════════════════════════════
-- VISTAS ÚTILES
-- ═══════════════════════════════════════════════════════════════════

/*
    VISTA: resumen_ventas_hoy
    Descripción: Resumen de ventas de hoy
*/
CREATE OR REPLACE VIEW `resumen_ventas_hoy` AS
SELECT 
    DATE(v.fecha_venta) as fecha,
    COUNT(*) as cantidad_ventas,
    SUM(v.total) as total_vendido,
    SUM(CASE WHEN v.tipo_venta = 'contado' THEN v.total ELSE 0 END) as total_contado,
    SUM(CASE WHEN v.tipo_venta = 'credito' THEN v.total ELSE 0 END) as total_credito,
    COUNT(CASE WHEN v.tipo_venta = 'credito' THEN 1 END) as cantidad_creditos
FROM ventas v
WHERE DATE(v.fecha_venta) = DATE(NOW())
GROUP BY DATE(v.fecha_venta);

/*
    VISTA: clientes_con_deuda
    Descripción: Clientes que tienen deuda pendiente
*/
CREATE OR REPLACE VIEW `clientes_con_deuda` AS
SELECT 
    c.id_cliente,
    c.nombre_cliente,
    c.telefono,
    c.deuda_total,
    COUNT(d.id_deuda) as cantidad_deudas_pendientes,
    MAX(d.fecha_registro) as ultima_deuda,
    SUM(CASE WHEN d.estado = 'pendiente' THEN d.saldo ELSE 0 END) as deuda_pendiente,
    SUM(CASE WHEN d.estado = 'parcial' THEN d.saldo ELSE 0 END) as deuda_parcial
FROM clientes c
LEFT JOIN deudas d ON c.id_cliente = d.id_cliente
GROUP BY c.id_cliente, c.nombre_cliente, c.telefono, c.deuda_total;

-- ═══════════════════════════════════════════════════════════════════
-- PROCEDIMIENTOS ALMACENADOS
-- ═══════════════════════════════════════════════════════════════════

/*
    PROCEDIMIENTO: crear_venta_completa
    Descripción: Crea una venta con todos sus detalles en una transacción
*/
DELIMITER $$

CREATE PROCEDURE IF NOT EXISTS `crear_venta_completa`(
    IN p_id_usuario INT,
    IN p_id_cliente INT,
    IN p_tipo_venta VARCHAR(20),
    IN p_items_json JSON,
    OUT p_id_venta INT,
    OUT p_mensaje VARCHAR(255)
)
BEGIN
    DECLARE v_total DECIMAL(10, 2) DEFAULT 0;
    DECLARE v_idx INT DEFAULT 0;
    DECLARE v_count INT DEFAULT 0;
    DECLARE v_id_producto INT;
    DECLARE v_cantidad INT;
    DECLARE v_precio DECIMAL(10, 2);
    DECLARE v_subtotal DECIMAL(10, 2);
    
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET p_mensaje = 'Error al crear venta';
        SET p_id_venta = 0;
    END;
    
    START TRANSACTION;
    
    -- Validar tipo de venta
    IF p_tipo_venta NOT IN ('contado', 'credito') THEN
        SET p_mensaje = 'Tipo de venta inválido';
        SET p_id_venta = 0;
        LEAVE;
    END IF;
    
    -- Validar cliente para crédito
    IF p_tipo_venta = 'credito' AND p_id_cliente IS NULL THEN
        SET p_mensaje = 'Cliente requerido para venta a crédito';
        SET p_id_venta = 0;
        LEAVE;
    END IF;
    
    -- Insertar venta
    INSERT INTO ventas (id_usuario, id_cliente, tipo_venta, estado, fecha_venta)
    VALUES (p_id_usuario, p_id_cliente, p_tipo_venta, 'completada', NOW());
    
    SET p_id_venta = LAST_INSERT_ID();
    
    -- Procesar items
    SET v_count = JSON_LENGTH(p_items_json);
    SET v_idx = 0;
    
    WHILE v_idx < v_count DO
        SET v_id_producto = JSON_EXTRACT(p_items_json, CONCAT('$[', v_idx, '].id_producto'));
        SET v_cantidad = JSON_EXTRACT(p_items_json, CONCAT('$[', v_idx, '].cantidad'));
        SET v_precio = JSON_EXTRACT(p_items_json, CONCAT('$[', v_idx, '].precio'));
        SET v_subtotal = v_cantidad * v_precio;
        
        -- Insertar detalle
        INSERT INTO venta_detalles (id_venta, id_producto, cantidad, precio_unitario, subtotal)
        VALUES (p_id_venta, v_id_producto, v_cantidad, v_precio, v_subtotal);
        
        -- Actualizar stock
        UPDATE productos SET stock = stock - v_cantidad WHERE id_producto = v_id_producto;
        
        -- Acumular total
        SET v_total = v_total + v_subtotal;
        SET v_idx = v_idx + 1;
    END WHILE;
    
    -- Actualizar total en venta
    UPDATE ventas SET total = v_total WHERE id_venta = p_id_venta;
    
    -- Si es crédito, registrar deuda
    IF p_tipo_venta = 'credito' THEN
        INSERT INTO deudas (id_cliente, id_venta, monto, tipo, estado, fecha_registro)
        VALUES (p_id_cliente, p_id_venta, v_total, 'venta_credito', 'pendiente', NOW());
        
        UPDATE clientes SET deuda_total = deuda_total + v_total WHERE id_cliente = p_id_cliente;
    END IF;
    
    COMMIT;
    SET p_mensaje = 'Venta creada exitosamente';
    
END$$

DELIMITER ;

-- ═══════════════════════════════════════════════════════════════════
-- ÍNDICES ADICIONALES PARA OPTIMIZACIÓN
-- ═══════════════════════════════════════════════════════════════════

-- Índices para búsqueda rápida
CREATE INDEX IF NOT EXISTS idx_ventas_fecha_cliente 
ON ventas(fecha_venta, id_cliente);

CREATE INDEX IF NOT EXISTS idx_deudas_cliente_estado 
ON deudas(id_cliente, estado);

CREATE INDEX IF NOT EXISTS idx_productos_codigo 
ON productos(codigo_barras);

-- ═══════════════════════════════════════════════════════════════════
-- CONSULTAS ÚTILES PARA REPORTING
-- ═══════════════════════════════════════════════════════════════════

/*
    Resumen de ventas por período
*/
-- SELECT 
--     DATE(fecha_venta) as fecha,
--     tipo_venta,
--     COUNT(*) as cantidad,
--     SUM(total) as total
-- FROM ventas
-- WHERE fecha_venta >= DATE_SUB(NOW(), INTERVAL 30 DAY)
-- GROUP BY DATE(fecha_venta), tipo_venta
-- ORDER BY fecha DESC;

/*
    Clientes con mayor deuda
*/
-- SELECT 
--     c.nombre_cliente,
--     c.deuda_total,
--     COUNT(d.id_deuda) as cantidad_deudas,
--     SUM(CASE WHEN d.estado = 'pendiente' THEN 1 ELSE 0 END) as deudas_pendientes
-- FROM clientes c
-- LEFT JOIN deudas d ON c.id_cliente = d.id_cliente
-- WHERE c.deuda_total > 0
-- GROUP BY c.id_cliente
-- ORDER BY c.deuda_total DESC
-- LIMIT 20;

/*
    Productos más vendidos
*/
-- SELECT 
--     p.nombre_producto,
--     SUM(vd.cantidad) as cantidad_vendida,
--     SUM(vd.subtotal) as total_vendido
-- FROM venta_detalles vd
-- JOIN productos p ON vd.id_producto = p.id_producto
-- WHERE vd.id_venta IN (
--     SELECT id_venta FROM ventas 
--     WHERE fecha_venta >= DATE_SUB(NOW(), INTERVAL 30 DAY)
-- )
-- GROUP BY vd.id_producto
-- ORDER BY cantidad_vendida DESC
-- LIMIT 20;
