-- Script de Migración: Agregar campos de código de barra
-- Ejecutar si la tabla Productos ya existe

USE MercaditoFloresDB;

-- Agregar columnas si no existen
ALTER TABLE Productos 
ADD COLUMN IF NOT EXISTS sku VARCHAR(50) UNIQUE AFTER id_categoria;

ALTER TABLE Productos 
ADD COLUMN IF NOT EXISTS codigo_barras VARCHAR(50) UNIQUE AFTER sku;

-- Crear índices para búsquedas rápidas
CREATE INDEX IF NOT EXISTS idx_sku ON Productos(sku);
CREATE INDEX IF NOT EXISTS idx_codigo_barras ON Productos(codigo_barras);

-- Generar SKU y códigos de barra para productos existentes (opcional)
-- Descomenta si deseas generar automáticamente
/*
UPDATE Productos 
SET sku = CONCAT(SUBSTR(nombre_producto, 1, 4), '-', id_producto),
    codigo_barras = LPAD(id_producto, 12, '0')
WHERE sku IS NULL OR codigo_barras IS NULL;
*/

-- Verificar los cambios
SELECT id_producto, nombre_producto, sku, codigo_barras FROM Productos LIMIT 10;
