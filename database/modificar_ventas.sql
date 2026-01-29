-- Script para permitir NULL en id_cliente para ventas de contado
-- Ejecutar en la base de datos mercaditoflores

-- 1. Eliminar la constraint existente
ALTER TABLE `Ventas` DROP FOREIGN KEY `ventas_id_fk_FOREIGN KEY`;

-- 2. Modificar la columna id_cliente para permitir NULL
ALTER TABLE `Ventas` MODIFY `id_cliente` INT NULL;

-- 3. Agregar nuevamente la constraint pero con ON DELETE SET NULL
ALTER TABLE `Ventas` ADD CONSTRAINT `ventas_id_cliente_fk` 
FOREIGN KEY (`id_cliente`) REFERENCES `Clientes` (`id_cliente`) ON DELETE SET NULL;

-- Verificar la estructura de la tabla
DESCRIBE `Ventas`;
