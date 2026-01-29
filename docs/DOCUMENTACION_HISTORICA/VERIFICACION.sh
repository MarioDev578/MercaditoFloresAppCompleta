#!/bin/bash
# Script de verificación - MercaditoFlores MySQL Migration
# Uso: Ejecutar este script después de completar la instalación

echo "╔════════════════════════════════════════════════════════╗"
echo "║   VERIFICACIÓN - MIGRACIÓN MYSQL COMPLETA             ║"
echo "║   MercaditoFloresAppCompleta v1.0                     ║"
echo "╚════════════════════════════════════════════════════════╝"
echo ""

# Color codes
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

check_mark="${GREEN}✓${NC}"
cross_mark="${RED}✗${NC}"
warning="${YELLOW}!${NC}"

echo "1. VERIFICACIÓN DE BASE DE DATOS"
echo "═══════════════════════════════════════════════════════"
echo ""
echo "Abre PhpMyAdmin: http://localhost/phpmyadmin"
echo ""
echo -n "¿Existe la base de datos 'MercaditoFloresDB'? "
read respuesta
if [ "$respuesta" = "s" ] || [ "$respuesta" = "yes" ]; then
    echo -e "${check_mark} Base de datos creada"
else
    echo -e "${cross_mark} FALTA: Crear base de datos"
    echo "   Ir a: Nuevo > MercaditoFloresDB"
fi
echo ""

echo "2. VERIFICACIÓN DE TABLAS"
echo "═══════════════════════════════════════════════════════"
echo ""
echo "En PhpMyAdmin, en MercaditoFloresDB, verifica que existan:"
echo ""

tables=("Usuarios" "Categorias" "Productos" "Clientes" "Proveedores" "Ventas" "DetallesVenta" "Compras" "DetallesCompra")

for table in "${tables[@]}"; do
    echo -n "¿Existe tabla '$table'? (s/n): "
    read respuesta
    if [ "$respuesta" = "s" ] || [ "$respuesta" = "yes" ]; then
        echo -e "${check_mark} Tabla $table OK"
    else
        echo -e "${cross_mark} FALTA: Ejecutar crear_tablas.sql"
    fi
done
echo ""

echo "3. VERIFICACIÓN DE DATOS DE PRUEBA"
echo "═══════════════════════════════════════════════════════"
echo ""
echo "En PhpMyAdmin, en tabla 'Usuarios', verifica que existan:"
echo ""

users=("admin" "vendedor" "gerente")

for user in "${users[@]}"; do
    echo -n "¿Existe usuario '$user'? (s/n): "
    read respuesta
    if [ "$respuesta" = "s" ]; then
        echo -e "${check_mark} Usuario $user OK"
    else
        echo -e "${cross_mark} FALTA: Ejecutar insertar_datos.sql"
    fi
done
echo ""

echo "4. VERIFICACIÓN DE CARPETA EN XAMPP"
echo "═══════════════════════════════════════════════════════"
echo ""
echo -n "¿Está la carpeta en C:\\xampp\\htdocs\\MercaditoFloresAppCompleta? (s/n): "
read respuesta
if [ "$respuesta" = "s" ]; then
    echo -e "${check_mark} Carpeta copiada correctamente"
else
    echo -e "${cross_mark} FALTA: Copiar carpeta a C:\\xampp\\htdocs"
fi
echo ""

echo "5. VERIFICACIÓN DE ACCESO A LA APLICACIÓN"
echo "═══════════════════════════════════════════════════════"
echo ""
echo "Abre navegador: http://localhost/MercaditoFloresAppCompleta"
echo ""
echo -n "¿Se abre la página de Login? (s/n): "
read respuesta
if [ "$respuesta" = "s" ]; then
    echo -e "${check_mark} Acceso a Login OK"
else
    echo -e "${cross_mark} ERROR: Verifica Apache y rutas"
fi
echo ""

echo "6. VERIFICACIÓN DE LOGIN"
echo "═══════════════════════════════════════════════════════"
echo ""
echo "Usuario: admin"
echo "Contraseña: admin123"
echo ""
echo -n "¿Funciona el Login? (s/n): "
read respuesta
if [ "$respuesta" = "s" ]; then
    echo -e "${check_mark} Autenticación OK"
else
    echo -e "${cross_mark} ERROR: Verifica BD y conexión"
fi
echo ""

echo "7. VERIFICACIÓN DE MÓDULOS"
echo "═══════════════════════════════════════════════════════"
echo ""

modules=("Productos" "Categorías" "Clientes" "Proveedores" "Ventas" "Compras")

for module in "${modules[@]}"; do
    echo -n "¿Funciona módulo '$module'? (s/n): "
    read respuesta
    if [ "$respuesta" = "s" ]; then
        echo -e "${check_mark} Módulo $module OK"
    else
        echo -e "${cross_mark} ERROR: Revisar API para $module"
    fi
done
echo ""

echo "8. VERIFICACIÓN DE OPERACIONES CRUD"
echo "═══════════════════════════════════════════════════════"
echo ""
echo "Vé a Módulo > Productos"
echo ""
echo "Pruebas:"

crud=("Ver lista de productos" "Crear nuevo producto" "Editar producto" "Eliminar producto")

for test in "${crud[@]}"; do
    echo -n "¿Funciona: '$test'? (s/n): "
    read respuesta
    if [ "$respuesta" = "s" ]; then
        echo -e "${check_mark} CRUD: $test OK"
    else
        echo -e "${cross_mark} ERROR: Revisar api/productos.php"
    fi
done
echo ""

echo "╔════════════════════════════════════════════════════════╗"
echo "║              RESUMEN FINAL                             ║"
echo "╚════════════════════════════════════════════════════════╝"
echo ""
echo -e "${GREEN}✓ Si todas las pruebas pasaron: SISTEMA FUNCIONANDO${NC}"
echo ""
echo "Próximos pasos:"
echo "  1. Cambiar contraseñas en producción"
echo "  2. Configurar respaldos automáticos"
echo "  3. Activar logging de errores"
echo "  4. Implementar validaciones adicionales"
echo ""
echo "Documentación:"
echo "  • MIGRACION_MYSQL.md - Guía de instalación"
echo "  • GUIA_MYSQLI.md - Referencia técnica"
echo "  • RESUMEN_MIGRACION.txt - Este documento"
echo ""
echo "¡Sistema listo para usar!"
