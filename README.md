# Mercadito Flores App v3.0

Sistema de gestión administrativa y punto de venta (POS) para el Mercadito Flores.

## Características Principales

- ✅ **Gestión de Ventas** - Punto de venta completo con búsqueda de códigos de barras
- ✅ **Lector de Códigos de Barras** - Integración con escáner físico
- ✅ **Gestión de Clientes** - Base de datos de clientes con historial de compras
- ✅ **Sistema de Deudas** - Registro y seguimiento de deudas por cliente
- ✅ **Inventario** - Gestión de productos y categorías
- ✅ **Proveedores** - Base de datos de proveedores
- ✅ **Compras** - Registro de compras a proveedores
- ✅ **Reportes** - Generación de reportes de ventas y estadísticas
- ✅ **Autenticación** - Sistema de login seguro

## Tecnologías

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Backend**: PHP 7.0+
- **Base de Datos**: MySQL/MariaDB
- **Servidor**: Apache (XAMPP)

## Estructura del Proyecto

```
MercaditoFloresAppCompleta/
├── api/                      # Endpoints REST
│   ├── productos.php
│   ├── clientes.php
│   ├── ventas.php
│   ├── deudas.php
│   ├── compras.php
│   ├── proveedores.php
│   └── categorias.php
│
├── assets/                   # Recursos estáticos
│   ├── css/                 # Estilos
│   └── js/                  # Scripts JavaScript
│
├── backend/                 # Lógica del servidor
│   ├── config.php
│   ├── funciones.php
│   ├── login.php
│   ├── logout.php
│   └── verificar_sesion.php
│
├── components/              # Componentes reutilizables
│   ├── footer.html
│   ├── head.html
│   └── sidebar.html
│
├── database/                # Base de datos
│   ├── conexion.php
│   ├── crear_tablas.php
│   ├── diagrama.md
│   ├── insertar_datos.sql
│   ├── migracion.sql
│   └── procedimientos.sql
│
├── docs/                    # Documentación
│   ├── manual_tecnico.md
│   ├── manual_usuario.md
│   ├── requisitos.md
│   └── DOCUMENTACION_HISTORICA/
│
├── pages/                   # Páginas HTML
│   ├── categorias.html
│   ├── clientes.html
│   ├── compras.html
│   ├── dashboard.html
│   ├── lector_codigos.html
│   ├── productos.html
│   ├── proveedores.html
│   ├── reportes.html
│   └── ventas.html
│
├── Public/                  # Interfaz pública
│   ├── Login.html
│   ├── Panel.html
│   └── assets/secciones/
│
├── tests/                   # Pruebas
│
├── .gitignore
├── index.html
├── index.php
├── licencia.txt
└── README.md
```

## Instalación Rápida

1. **Copiar archivos a XAMPP**
   ```
   C:\xampp\htdocs\MercaditoFloresAppCompleta\
   ```

2. **Configurar base de datos**
   - Editar `/database/conexion.php`
   - Ingresar credenciales MySQL

3. **Crear tablas**
   - Ejecutar `http://localhost/MercaditoFloresAppCompleta/database/crear_tablas.php`
   - O ejecutar `/database/crear_tablas.php` en el navegador

4. **Acceder a la aplicación**
   ```
   http://localhost/MercaditoFloresAppCompleta/Public/Login.html
   ```

## Módulos Principales

| Módulo | Descripción |
|--------|-------------|
| **Dashboard** | Panel principal con resumen de ventas y estadísticas |
| **Ventas** | Punto de venta con búsqueda de códigos de barras |
| **Clientes** | Base de datos de clientes con historial de compras |
| **Deudas** | Registro y seguimiento de deudas por cliente |
| **Inventario** | Gestión de productos y existencias |
| **Proveedores** | Base de datos de proveedores |
| **Compras** | Registro de compras a proveedores |
| **Reportes** | Generación de reportes de ventas y estadísticas |

## API Endpoints

### Productos
```
GET    /api/productos.php              - Listar todos
GET    /api/productos.php?id=X         - Obtener producto
POST   /api/productos.php              - Crear producto
PUT    /api/productos.php              - Actualizar producto
DELETE /api/productos.php?id=X         - Eliminar producto
```

### Clientes
```
GET    /api/clientes.php               - Listar todos
POST   /api/clientes.php               - Crear cliente
PUT    /api/clientes.php               - Actualizar cliente
DELETE /api/clientes.php?id=X          - Eliminar cliente
```

### Ventas
```
POST   /api/ventas.php                 - Registrar venta
GET    /api/ventas.php                 - Listar ventas
GET    /api/ventas.php?fecha_inicio=X&fecha_fin=Y - Reportes
```

### Deudas
```
POST   /api/deudas.php                 - Registrar deuda
GET    /api/deudas.php                 - Listar deudas
PUT    /api/deudas.php                 - Registrar pago
```

### Compras
```
POST   /api/compras.php                - Registrar compra
GET    /api/compras.php                - Listar compras
```

### Proveedores
```
GET    /api/proveedores.php            - Listar todos
POST   /api/proveedores.php            - Crear proveedor
PUT    /api/proveedores.php            - Actualizar proveedor
DELETE /api/proveedores.php?id=X       - Eliminar proveedor
```

### Categorías
```
GET    /api/categorias.php             - Listar todas
POST   /api/categorias.php             - Crear categoría
PUT    /api/categorias.php             - Actualizar categoría
DELETE /api/categorias.php?id=X        - Eliminar categoría
```

## Uso del Lector de Códigos de Barras

1. Ir a **Ventas** → **Lector de Códigos**
2. Hacer clic en el campo de entrada de códigos
3. Usar escáner para ingresar código de barras
4. El sistema busca el producto automáticamente
5. Agregar a carrito con cantidad deseada
6. Procesar venta

## Configuración

### Base de Datos (`/database/conexion.php`)
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'mercadito_flores');
```

### Aplicación (`/backend/config.php`)
Configuración general de la aplicación

## Seguridad

- ✅ Autenticación requerida para acceder al panel
- ✅ Validación de sesiones en cada página
- ✅ Protección contra inyección SQL (prepared statements)
- ✅ Validación de entrada en todos los formularios
- ✅ Control de acceso por roles

## Documentación Detallada

Para documentación más detallada, consultar:

- **Manual Técnico**: `/docs/manual_tecnico.md`
- **Manual de Usuario**: `/docs/manual_usuario.md`
- **Requisitos del Sistema**: `/docs/requisitos.md`
- **Histórico de Cambios**: `/docs/DOCUMENTACION_HISTORICA/`

## Troubleshooting

### Base de datos no conecta
- Verificar que MySQL está corriendo
- Verificar credenciales en `conexion.php`
- Revisar permisos de usuario MySQL

### Errores al crear tablas
- Asegurar que la base de datos existe
- Verificar permisos de usuario MySQL
- Revisar la consola de navegador (F12)

### Problemas con lector de códigos
- Verificar que el campo está enfocado
- Revisar configuración del escáner
- Abrir consola del navegador (F12) para ver errores

### Ruta no encontrada
- Verificar que la carpeta está en `/xampp/htdocs/`
- Reiniciar Apache
- Limpiar caché del navegador

## Requisitos Mínimos

- PHP 7.0 o superior
- MySQL 5.7 o superior
- Apache con .htaccess habilitado
- navegador moderno (Chrome, Firefox, Edge, Safari)

## Versión

- **Versión**: 3.0
- **Estado**: ✅ Producción Ready
- **Última actualización**: 2024
- **Licencia**: Consultar `licencia.txt`

## Contacto

Para soporte técnico o reportar problemas, consultar la documentación en `/docs/`

---

Desarrollado para Mercadito Flores | v3.0 | 2025 | Desarrollado por Mario Alberto Flores Girón
