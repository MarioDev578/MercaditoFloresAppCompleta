-- ========== USUARIOS ==========
INSERT INTO Usuarios (nombre_usuario, usuario, contraseña, rol, activo) VALUES
('Administrador', 'admin', 'admin123', 'Administrador', 1),
('Vendedor Principal', 'vendedor', 'vend123', 'Vendedor', 1),
('Gerente de Tienda', 'gerente', 'gerente123', 'Gerente', 1);

-- ========== CATEGORÍAS (10 items) ==========
INSERT INTO Categorias (nombre_categoria, descripcion_categoria) VALUES
('Bebidas', 'Refrescos, jugos y bebidas varias'),
('Lácteos', 'Leche, yogurt, queso y productos lácteos'),
('Panadería', 'Pan, pasteles y productos de panadería'),
('Despensa', 'Arroz, azúcar, aceite y básicos'),
('Embutidos', 'Jamón, salchicha, tocino'),
('Snacks', 'Galletas, papas fritas y botanas'),
('Condimentos', 'Sal, pimienta, salsas y especias'),
('Dulces', 'Chicles, caramelos y chocolates'),
('Frutas y Verduras', 'Frutas y verduras frescas'),
('Higiene Personal', 'Jabón, champú, pasta de dientes');

-- ========== PRODUCTOS (10 items) ==========
INSERT INTO Productos (nombre_producto, descripcion_producto, precio, stock, stock_minimo, id_categoria) VALUES
('Café Molido 500g', 'Café premium molido, medio oscuro', 5.99, 45, 10, 1),
('Coca Cola 2L', 'Refresco cola botella 2 litros', 3.50, 78, 15, 1),
('Leche Entera 1L', 'Leche fresca entera en cartón 1 litro', 2.50, 120, 20, 2),
('Pan Integral 500g', 'Pan integral recién horneado', 2.25, 65, 10, 3),
('Arroz Blanco 2kg', 'Arroz blanco grano largo premium', 3.75, 50, 15, 4),
('Jamón Serrano 250g', 'Jamón serrano en lonchas delgadas', 7.99, 32, 5, 5),
('Galletas Soda Pack', 'Pack de 12 paquetes galletas soda', 4.50, 88, 20, 6),
('Salsa Picante 350ml', 'Salsa picante tradicional, muy sabrosa', 2.99, 55, 10, 7),
('Chocolate Suizo 100g', 'Chocolate suizo con almendras', 3.25, 95, 25, 8),
('Manzanas Rojas kg', 'Manzanas rojas importadas premium', 4.99, 40, 10, 9);

-- ========== CLIENTES (10 items) ==========
INSERT INTO Clientes (nombre_cliente, apellido_cliente, correo, telefono, ciudad) VALUES
('Juan', 'García López', 'juan.garcia@email.com', '555-0101', 'San José'),
('María', 'Rodríguez Martín', 'maria.rodriguez@email.com', '555-0102', 'San José'),
('Carlos', 'Fernández Pérez', 'carlos.fernandez@email.com', '555-0103', 'Cartago'),
('Ana', 'Jiménez González', 'ana.jimenez@email.com', '555-0104', 'Heredia'),
('Roberto', 'López Ramírez', 'roberto.lopez@email.com', '555-0105', 'Alajuela'),
('Patricia', 'Morales Díaz', 'patricia.morales@email.com', '555-0106', 'Limón'),
('David', 'Suárez Castro', 'david.suarez@email.com', '555-0107', 'Puntarenas'),
('Sandra', 'Ríos Flores', 'sandra.rios@email.com', '555-0108', 'San José'),
('Miguel', 'Vargas Hernández', 'miguel.vargas@email.com', '555-0109', 'Cartago'),
('Lucía', 'Soto Navarro', 'lucia.soto@email.com', '555-0110', 'Heredia');

-- ========== PROVEEDORES (10 items) ==========
INSERT INTO Proveedores (nombre_proveedor, persona_contacto, telefono, correo, ciudad) VALUES
('Distribuidora Nacional', 'Felipe Montoya', '555-1001', 'ventas@dist-nacional.com', 'San José'),
('Bebidas Premium SA', 'Laura González', '555-1002', 'contacto@bebidas-premium.com', 'Cartago'),
('Lácteos de Costa Rica', 'Óscar Ramírez', '555-1003', 'pedidos@lacteos-cr.com', 'Alajuela'),
('Panificadora Central', 'Irene Castro', '555-1004', 'info@panificadora-central.com', 'San José'),
('Productos Secos del Trópico', 'Manuel Flores', '555-1005', 'compras@prod-secos.com', 'Heredia'),
('Importadora de Embutidos', 'Verónica López', '555-1006', 'ventas@embutidos-import.com', 'Cartago'),
('Fábrica de Galletas Rivera', 'Eduardo Silva', '555-1007', 'contacto@galletas-rivera.com', 'Puntarenas'),
('Especias y Condimentos del Mundo', 'Patricia Acosta', '555-1008', 'pedidos@especias-mundo.com', 'Limón'),
('Confitería Dulce Vida', 'Andrés Fuentes', '555-1009', 'ventas@dulce-vida.com', 'San José'),
('Frutas Frescas Importadas', 'Rosa María Vega', '555-1010', 'info@frutas-frescas.com', 'Cartago');

-- ========== VENTAS (5 transacciones de ejemplo) ==========
INSERT INTO Ventas (id_cliente, id_usuario, fecha_venta, total, estado) VALUES
(1, 1, '2024-11-12 10:30:00', 45.75, 'Completada'),
(2, 1, '2024-11-12 14:15:00', 32.50, 'Completada'),
(3, 2, '2024-11-13 09:45:00', 78.25, 'Completada'),
(4, 2, '2024-11-13 16:20:00', 55.00, 'Completada'),
(5, 1, '2024-11-14 11:00:00', 92.30, 'Completada');

-- ========== DETALLES DE VENTAS ==========
INSERT INTO DetallesVenta (id_venta, id_producto, cantidad, precio_unitario, subtotal) VALUES
(1, 1, 2, 5.99, 11.98),
(1, 3, 3, 2.50, 7.50),
(1, 6, 2, 7.99, 15.98),
(1, 8, 1, 2.99, 2.99),
(1, 10, 2, 4.99, 9.98),
(2, 2, 2, 3.50, 7.00),
(2, 4, 3, 2.25, 6.75),
(2, 7, 1, 4.50, 4.50),
(2, 9, 2, 3.25, 6.50),
(3, 1, 1, 5.99, 5.99),
(3, 2, 4, 3.50, 14.00),
(3, 5, 2, 3.75, 7.50),
(3, 3, 2, 2.50, 5.00),
(3, 6, 3, 7.99, 23.97),
(3, 10, 1, 4.99, 4.99),
(4, 4, 5, 2.25, 11.25),
(4, 8, 4, 2.99, 11.96),
(4, 7, 3, 4.50, 13.50),
(4, 9, 2, 3.25, 6.50),
(4, 1, 1, 5.99, 5.99),
(5, 2, 3, 3.50, 10.50),
(5, 5, 2, 3.75, 7.50),
(5, 3, 4, 2.50, 10.00),
(5, 6, 2, 7.99, 15.98),
(5, 10, 3, 4.99, 14.99);

-- ========== COMPRAS (5 transacciones de ejemplo) ==========
INSERT INTO Compras (id_proveedor, id_usuario, fecha_compra, total) VALUES
(1, 1, '2024-11-10 08:00:00', 350.00),
(2, 2, '2024-11-11 09:30:00', 275.50),
(3, 1, '2024-11-12 10:15:00', 425.75),
(4, 2, '2024-11-12 14:45:00', 198.60),
(5, 1, '2024-11-13 07:30:00', 512.40);

-- ========== DETALLES DE COMPRAS ==========
INSERT INTO DetallesCompra (id_compra, id_producto, cantidad, precio_unitario, subtotal) VALUES
(1, 1, 50, 4.50, 225.00),
(1, 2, 60, 2.00, 120.00),
(1, 3, 40, 1.50, 60.00),
(1, 4, 35, 1.75, 61.25),
(1, 5, 30, 2.80, 84.00),
(2, 2, 80, 2.25, 180.00),
(2, 6, 25, 5.50, 137.50),
(2, 7, 40, 3.00, 120.00),
(2, 8, 45, 1.80, 81.00),
(3, 3, 100, 1.95, 195.00),
(3, 5, 60, 3.00, 180.00),
(3, 9, 35, 2.50, 87.50),
(3, 10, 30, 3.25, 97.50),
(3, 1, 25, 4.80, 120.00),
(4, 4, 70, 1.80, 126.00),
(4, 7, 50, 1.45, 72.50),
(4, 9, 20, 2.80, 56.00),
(4, 2, 25, 2.10, 52.50),
(5, 1, 75, 5.00, 375.00),
(5, 6, 40, 6.50, 260.00),
(5, 8, 60, 2.00, 120.00),
(5, 10, 45, 3.50, 157.50);