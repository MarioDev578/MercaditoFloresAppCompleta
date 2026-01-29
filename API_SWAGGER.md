# 🔌 API DOCUMENTATION - MERCADITO FLORES

Documentación completa de todos los endpoints REST de la aplicación.

---

## 📋 Tabla de Contenidos

1. [Autenticación](#autenticación)
2. [Productos](#productos)
3. [Categorías](#categorías)
4. [Clientes](#clientes)
5. [Ventas](#ventas)
6. [Créditos](#créditos)
7. [Reportes](#reportes)
8. [Errores y Respuestas](#errores-y-respuestas)

---

## 🔐 Autenticación

Todos los endpoints requieren que el usuario esté autenticado (sesión válida).

### Endpoint: Login
```
POST /Public/login.php

Parámetros:
  usuario (string): Nombre de usuario
  password (string): Contraseña

Respuesta Exitosa (200):
{
  "success": true,
  "usuario": "admin",
  "rol": "administrador"
}

Respuesta Error (401):
{
  "success": false,
  "error": "Usuario o contraseña incorrectos"
}
```

### Verificar Sesión
```
GET /api/auth.php

Respuesta Exitosa (200):
{
  "autenticado": true,
  "usuario": "admin",
  "rol": "administrador"
}

Respuesta Error (401):
{
  "autenticado": false,
  "error": "No hay sesión activa"
}
```

---

## 📦 PRODUCTOS

### Listar Todos los Productos
```
GET /api/productos.php?action=listar

Respuesta Exitosa (200):
{
  "success": true,
  "datos": [
    {
      "id_producto": 1,
      "nombre_producto": "Rosa Roja",
      "id_categoria": 1,
      "precio": 50.00,
      "stock": 100,
      "stock_minimo": 10,
      "estado": "activo"
    },
    ...
  ]
}

Parámetros Opcionales:
  categoria_id (int): Filtrar por categoría
  estado (string): "activo" o "inactivo"
```

### Crear Producto
```
POST /api/productos.php?action=crear

Body (JSON):
{
  "nombre_producto": "Rosa Roja Premium",
  "id_categoria": 1,
  "precio": 75.00,
  "stock": 50,
  "stock_minimo": 10,
  "estado": "activo"
}

Respuesta Exitosa (201):
{
  "success": true,
  "mensaje": "Producto creado exitosamente",
  "id_producto": 42
}

Respuesta Error (400):
{
  "success": false,
  "error": "El nombre del producto es requerido"
}
```

### Actualizar Producto
```
PUT /api/productos.php?action=actualizar&id=1

Body (JSON):
{
  "nombre_producto": "Rosa Roja Premium",
  "precio": 75.00,
  "stock": 50
}

Respuesta Exitosa (200):
{
  "success": true,
  "mensaje": "Producto actualizado exitosamente"
}
```

### Eliminar Producto
```
DELETE /api/productos.php?action=eliminar&id=1

Respuesta Exitosa (200):
{
  "success": true,
  "mensaje": "Producto eliminado exitosamente"
}

Nota: Implementar eliminación lógica (soft delete)
```

### Buscar Producto
```
GET /api/productos.php?action=buscar&query=rosa

Body (POST alternativo):
{
  "query": "rosa",
  "tipo": "nombre"  // nombre, codigo, cualquier
}

Respuesta (200):
{
  "success": true,
  "datos": [
    {
      "id_producto": 1,
      "nombre_producto": "Rosa Roja",
      "precio": 50.00,
      "stock": 100
    },
    ...
  ]
}
```

---

## 🏷️ CATEGORÍAS

### Listar Categorías
```
GET /api/categorias.php?action=listar

Respuesta Exitosa (200):
{
  "success": true,
  "datos": [
    {
      "id_categoria": 1,
      "nombre_categoria": "Rosas",
      "descripcion": "Flores tipo rosa",
      "activo": 1
    },
    ...
  ]
}
```

### Crear Categoría
```
POST /api/categorias.php?action=crear

Body (JSON):
{
  "nombre_categoria": "Tulipanes",
  "descripcion": "Flores tipo tulipán"
}

Respuesta Exitosa (201):
{
  "success": true,
  "id_categoria": 5
}
```

### Actualizar Categoría
```
PUT /api/categorias.php?action=actualizar&id=1

Body (JSON):
{
  "nombre_categoria": "Rosas Premium"
}

Respuesta Exitosa (200):
{
  "success": true
}
```

---

## 👥 CLIENTES

### Listar Clientes
```
GET /api/clientes.php?action=listar

Respuesta Exitosa (200):
{
  "success": true,
  "datos": [
    {
      "id_cliente": 1,
      "nombre_cliente": "Juan",
      "apellido_cliente": "Pérez",
      "telefono": "99999999",
      "email": "juan@example.com",
      "tipo_cliente": "regular",
      "fecha_registro": "2025-12-01"
    },
    ...
  ]
}
```

### Crear Cliente
```
POST /api/clientes.php?action=crear

Body (JSON):
{
  "nombre_cliente": "María",
  "apellido_cliente": "González",
  "telefono": "88888888",
  "email": "maria@example.com",
  "tipo_cliente": "regular"
}

Respuesta Exitosa (201):
{
  "success": true,
  "id_cliente": 45
}
```

### Obtener Cliente por ID
```
GET /api/clientes.php?action=obtener&id=1

Respuesta Exitosa (200):
{
  "success": true,
  "datos": {
    "id_cliente": 1,
    "nombre_cliente": "Juan",
    "apellido_cliente": "Pérez",
    ...
  }
}
```

---

## 💰 VENTAS

### Crear Venta
```
POST /api/ventas.php?action=crear

Body (JSON):
{
  "id_cliente": 1,
  "tipo_venta": "contado",  // contado o credito
  "items": [
    {
      "id_producto": 1,
      "cantidad": 10,
      "precio_unitario": 50.00
    },
    {
      "id_producto": 2,
      "cantidad": 5,
      "precio_unitario": 75.00
    }
  ],
  "total": 1125.00,
  "forma_pago": "efectivo"  // efectivo, tarjeta, cheque
}

Respuesta Exitosa (201):
{
  "success": true,
  "id_venta": 523,
  "mensaje": "Venta registrada exitosamente"
}

Cambios en Stock:
- Se decrementa automáticamente el stock de cada producto
- Se verifica que haya suficiente stock
```

### Listar Ventas
```
GET /api/ventas.php?action=listar

Parámetros Opcionales:
  fecha_desde (date): YYYY-MM-DD
  fecha_hasta (date): YYYY-MM-DD
  tipo_venta (string): contado o credito
  id_cliente (int): Filtrar por cliente

Respuesta Exitosa (200):
{
  "success": true,
  "datos": [
    {
      "id_venta": 523,
      "id_cliente": 1,
      "fecha": "2026-01-03",
      "total": 1125.00,
      "tipo_venta": "contado",
      "forma_pago": "efectivo"
    },
    ...
  ]
}
```

### Obtener Venta por ID
```
GET /api/ventas.php?action=obtener&id=523

Respuesta Exitosa (200):
{
  "success": true,
  "datos": {
    "id_venta": 523,
    "id_cliente": 1,
    "fecha": "2026-01-03",
    "total": 1125.00,
    "items": [
      {
        "id_producto": 1,
        "nombre_producto": "Rosa Roja",
        "cantidad": 10,
        "precio_unitario": 50.00,
        "subtotal": 500.00
      }
    ]
  }
}
```

### Cancelar Venta
```
DELETE /api/ventas.php?action=cancelar&id=523

Notas:
- Revierte el stock de los productos
- Marca la venta como cancelada
- No elimina el registro (para auditoría)

Respuesta Exitosa (200):
{
  "success": true,
  "mensaje": "Venta cancelada exitosamente"
}
```

---

## 💳 CRÉDITOS

### Crear Crédito
```
POST /api/creditos.php?action=crear

Body (JSON):
{
  "id_venta": 523,
  "monto_total": 1125.00,
  "cuotas": 3,
  "fecha_vencimiento": "2026-04-03",
  "estado": "pendiente"
}

Respuesta Exitosa (201):
{
  "success": true,
  "id_credito": 45
}
```

### Obtener Créditos de Cliente
```
GET /api/creditos.php?action=listar_cliente&id_cliente=1

Respuesta Exitosa (200):
{
  "success": true,
  "datos": [
    {
      "id_credito": 45,
      "id_venta": 523,
      "monto_total": 1125.00,
      "monto_pagado": 375.00,
      "monto_pendiente": 750.00,
      "cuotas": 3,
      "fecha_vencimiento": "2026-04-03",
      "estado": "pendiente"
    }
  ]
}
```

### Realizar Pago
```
POST /api/creditos.php?action=pagar

Body (JSON):
{
  "id_credito": 45,
  "monto_pago": 375.00,
  "fecha_pago": "2026-01-20",
  "forma_pago": "efectivo"
}

Respuesta Exitosa (200):
{
  "success": true,
  "mensaje": "Pago registrado exitosamente",
  "monto_pendiente": 750.00
}
```

### Listar Créditos Vencidos
```
GET /api/creditos.php?action=vencidos

Respuesta Exitosa (200):
{
  "success": true,
  "datos": [
    {
      "id_credito": 45,
      "cliente": "Juan Pérez",
      "monto_pendiente": 750.00,
      "fecha_vencimiento": "2025-12-31",
      "dias_vencido": 3
    }
  ]
}
```

---

## 📊 REPORTES

### Reporte de Ventas
```
GET /api/reportes.php?action=ventas

Parámetros:
  fecha_desde (date): YYYY-MM-DD
  fecha_hasta (date): YYYY-MM-DD
  tipo_venta (string): contado, credito, ambos
  id_cliente (int): Opcional

Respuesta Exitosa (200):
{
  "success": true,
  "resumen": {
    "total_ventas": 15200.00,
    "cantidad_transacciones": 45,
    "promedio_venta": 337.78,
    "contado": 8500.00,
    "credito": 6700.00
  },
  "datos": [
    {
      "fecha": "2026-01-03",
      "total": 1125.00,
      "tipo": "contado",
      "cliente": "Juan Pérez"
    }
  ]
}
```

### Reporte de Productos Más Vendidos
```
GET /api/reportes.php?action=productos_vendidos

Parámetros:
  fecha_desde (date)
  fecha_hasta (date)
  limite (int): Top N productos (default: 10)

Respuesta Exitosa (200):
{
  "success": true,
  "datos": [
    {
      "id_producto": 1,
      "nombre": "Rosa Roja",
      "cantidad_vendida": 250,
      "ingresos": 12500.00,
      "posicion": 1
    }
  ]
}
```

### Reporte de Stock
```
GET /api/reportes.php?action=stock

Respuesta Exitosa (200):
{
  "success": true,
  "resumen": {
    "total_productos": 50,
    "stock_bajo": 5,
    "productos_agotados": 2,
    "stock_total_valor": 45000.00
  },
  "datos": [
    {
      "id_producto": 1,
      "nombre": "Rosa Roja",
      "stock": 5,
      "stock_minimo": 10,
      "estado": "BAJO"
    }
  ]
}
```

### Reporte de Créditos
```
GET /api/reportes.php?action=creditos

Respuesta Exitosa (200):
{
  "success": true,
  "resumen": {
    "total_creditos": 50000.00,
    "pagado": 30000.00,
    "pendiente": 20000.00,
    "vencidos": 5000.00
  },
  "datos": [...]
}
```

---

## ⚠️ ERRORES Y RESPUESTAS

### Códigos de Estado HTTP

```
200 OK                  → Solicitud exitosa
201 Created            → Recurso creado exitosamente
400 Bad Request        → Error en los parámetros
401 Unauthorized       → No autenticado
403 Forbidden          → No tiene permisos
404 Not Found          → Recurso no encontrado
409 Conflict           → Error de conflicto (ej: producto ya existe)
422 Unprocessable      → Validación fallida
500 Server Error       → Error interno del servidor
```

### Respuesta de Error Estándar

```json
{
  "success": false,
  "error": "Descripción del error",
  "codigo_error": 400,
  "timestamp": "2026-01-03T10:30:00Z"
}
```

### Ejemplos Comunes

#### Falta de Autenticación
```
GET /api/productos.php

Respuesta (401):
{
  "success": false,
  "error": "No hay sesión activa",
  "codigo_error": 401
}
```

#### Validación Fallida
```
POST /api/productos.php?action=crear

Body: { "nombre_producto": "" }

Respuesta (422):
{
  "success": false,
  "error": "El nombre del producto no puede estar vacío",
  "codigo_error": 422,
  "campos_invalidos": ["nombre_producto"]
}
```

#### Stock Insuficiente
```
POST /api/ventas.php?action=crear

Body: { cantidad: 1000, stock_disponible: 50 }

Respuesta (409):
{
  "success": false,
  "error": "Stock insuficiente para Rosa Roja (pedido: 1000, disponible: 50)",
  "codigo_error": 409
}
```

---

## 🧪 Testing de Endpoints

### Usando cURL (Linux/Mac/Windows)

```bash
# Obtener todos los productos
curl -X GET http://localhost/mercadito-flores/api/productos.php

# Crear producto
curl -X POST http://localhost/mercadito-flores/api/productos.php \
  -H "Content-Type: application/json" \
  -d '{"nombre_producto":"Rosa","id_categoria":1,"precio":50}'

# Obtener un cliente específico
curl -X GET "http://localhost/mercadito-flores/api/clientes.php?action=obtener&id=1"
```

### Usando Postman

1. Abre Postman
2. Crear nueva Request
3. Method: GET/POST/PUT/DELETE
4. URL: http://localhost/mercadito-flores/api/productos.php
5. Headers: Content-Type: application/json
6. Body: JSON con los datos
7. Send

### Usando JavaScript (Fetch)

```javascript
// GET
fetch('http://localhost/mercadito-flores/api/productos.php')
  .then(res => res.json())
  .then(data => console.log(data));

// POST
fetch('http://localhost/mercadito-flores/api/productos.php?action=crear', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    nombre_producto: 'Rosa',
    id_categoria: 1,
    precio: 50
  })
})
.then(res => res.json())
.then(data => console.log(data));
```

---

**Documentación API v1.0 - Enero 2026**
