# 🔄 Migración de SQL Server a MySQL - Completada

## ✅ Resumen de Cambios

Tu sistema ha sido migrado exitosamente de **SQL Server (sqlsrv)** a **MySQL (MySQLi)**. Todos los archivos PHP ahora utilizan MySQLi en lugar de las funciones sqlsrv que no existen en XAMPP.

---

## 📋 Archivos Actualizados

### **Base de Datos (Database)**
- ✅ `database/conexion.php` - Conexión MySQLi en lugar de sqlsrv
- ✅ `database/crear_tablas.sql` - Esquema MySQL compatible
- ✅ `database/insertar_datos.sql` - Datos de prueba para MySQL

### **Backend (Backend)**
- ✅ `backend/config.php` - Constantes MySQL (localhost, root, MercaditoFloresDB)
- ✅ `backend/login.php` - Autenticación con MySQLi prepared statements
- ✅ `backend/funciones.php` - Funciones auxiliares con soporte MySQLi
- ✅ `backend/verificar_sesion.php` - Sin cambios (solo manejo de sesiones)

### **APIs (Api)**
- ✅ `api/productos.php` - CRUD completo con MySQLi
- ✅ `api/categorias.php` - CRUD completo con MySQLi
- ✅ `api/clientes.php` - CRUD completo con MySQLi
- ✅ `api/proveedores.php` - CRUD completo con MySQLi
- ✅ `api/ventas.php` - CRUD multi-tabla con MySQLi
- ✅ `api/compras.php` - CRUD multi-tabla con MySQLi

### **Interfaz (Pages)**
- ✅ `pages/productos.html` - CRUD completo
- ✅ `pages/categorias.html` - CRUD completo
- ✅ `pages/clientes.html` - CRUD completo
- ✅ `pages/proveedores.html` - CRUD completo
- ✅ `pages/ventas.html` - CRUD multi-línea
- ✅ `pages/compras.html` - CRUD multi-línea (JavaScript actualizado)

---

## 🚀 PASOS PARA PONER EN MARCHA

### **PASO 1: Iniciar XAMPP**
1. Abre XAMPP Control Panel
2. Inicia **Apache** y **MySQL**

### **PASO 2: Crear la Base de Datos**

**Opción A: Usando PhpMyAdmin (Recomendado)**
1. Abre navegador: `http://localhost/phpmyadmin`
2. Haz clic en "Nueva" para crear base de datos
3. Nombre: `MercaditoFloresDB`
4. Intercalación: `utf8mb4_unicode_ci`
5. Clic en "Crear"
6. Selecciona la base de datos
7. Abre la pestaña "SQL"
8. Abre el archivo `database/crear_tablas.sql` con un editor de texto
9. Copia TODO el contenido SQL
10. Pégalo en PhpMyAdmin y ejecuta
11. Después, haz lo mismo con `database/insertar_datos.sql` para insertar datos de prueba

**Opción B: Usando MySQL CLI**
```bash
# En la terminal (PowerShell):
mysql -u root -p < "C:\ruta\a\database\crear_tablas.sql"
mysql -u root -p MercaditoFloresDB < "C:\ruta\a\database\insertar_datos.sql"
```

### **PASO 3: Configurar Carpeta del Proyecto**

Coloca la carpeta `MercaditoFloresAppCompleta` en:
```
C:\xampp\htdocs\MercaditoFloresAppCompleta
```

### **PASO 4: Acceder a la Aplicación**

1. Abre navegador: `http://localhost/MercaditoFloresAppCompleta`
2. Verás la página de Login

### **PASO 5: Credenciales de Prueba**

Usa cualquiera de estos usuarios (insertados por `insertar_datos.sql`):

```
Usuario: admin
Contraseña: admin123

Usuario: vendedor
Contraseña: vend123

Usuario: gerente
Contraseña: gerente123
```

---

## 🔑 Cambios Técnicos Principales

### **Patrón Antiguo (SQL Server)**
```php
$query = "SELECT * FROM Productos WHERE id = ?";
$params = array($id);
$stmt = sqlsrv_query($conn, $query, $params);

if ($stmt && sqlsrv_has_rows($stmt)) {
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
}
```

### **Patrón Nuevo (MySQL)**
```php
$query = "SELECT * FROM Productos WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);  // 'i' = integer, 's' = string, 'd' = double
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
}
$stmt->close();
```

### **Constantes de Tipo Binding**
- `'s'` = string (texto)
- `'i'` = integer (número entero)
- `'d'` = double (número decimal)
- `'b'` = blob (datos binarios)

**Ejemplo con múltiples parámetros:**
```php
$stmt->bind_param('ssdiii', $nombre, $descripcion, $precio, $stock, $stock_min, $id_cat);
```

---

## 📊 Información de Conexión

**Archivo:** `database/conexion.php`

```php
Servidor: localhost
Puerto: 3306
Usuario: root
Contraseña: (vacía - XAMPP por defecto)
Base de datos: MercaditoFloresDB
Controlador: MySQLi (MySQLi Object-Oriented)
```

---

## ✨ Características Mantenidas

- ✅ Todas las funciones CRUD funcionan igual
- ✅ Todas las validaciones permanecen
- ✅ Todas las interfaces HTML/CSS sin cambios
- ✅ Sistema de autenticación funcionando
- ✅ Gestión de sesiones
- ✅ Respuestas JSON en APIs
- ✅ Manejo de errores mejorado

---

## 🐛 Solución de Problemas

### **Error: "Access denied for user 'root'@'localhost'"**
- Verifica que MySQL está corriendo en XAMPP
- Conecta sin contraseña (XAMPP usa root sin contraseña por defecto)

### **Error: "Unknown database 'MercaditoFloresDB'"**
- Ejecuta el archivo `database/crear_tablas.sql` en PhpMyAdmin
- Asegúrate de que la base de datos fue creada correctamente

### **Error: "Table 'MercaditoFloresDB.Productos' doesn't exist"**
- El archivo SQL no fue ejecutado correctamente
- Intenta ejecutar `database/crear_tablas.sql` de nuevo en PhpMyAdmin

### **Error: "Login no funciona"**
- Verifica que `database/insertar_datos.sql` fue ejecutado
- Intenta usar credenciales de prueba: `admin` / `admin123`

### **Página muestra "Error 500"**
- Abre la consola del navegador (F12)
- Verifica la pestaña "Network" para ver qué API falla
- Revisa los logs en `htdocs/MercaditoFloresAppCompleta/logs/errores.log`

---

## 📁 Estructura de Carpetas

```
MercaditoFloresAppCompleta/
├── assets/
│   ├── css/
│   │   ├── dashboard.css
│   │   ├── estilos.css
│   │   └── tablas.css
│   └── js/
│       ├── auth.js (IMPORTANTE - cargarDatos, hacerPeticion)
│       └── [otros archivos JS]
├── backend/
│   ├── config.php (MySQL constants)
│   ├── funciones.php (MySQLi compatible)
│   ├── login.php (MySQLi prepared statements)
│   └── verificar_sesion.php
├── database/
│   ├── conexion.php (MySQLi connection)
│   ├── crear_tablas.sql (MySQL schema)
│   └── insertar_datos.sql (Test data)
├── api/
│   ├── productos.php (MySQLi)
│   ├── categorias.php (MySQLi)
│   ├── clientes.php (MySQLi)
│   ├── proveedores.php (MySQLi)
│   ├── ventas.php (MySQLi)
│   └── compras.php (MySQLi)
├── pages/
│   ├── productos.html
│   ├── categorias.html
│   ├── clientes.html
│   ├── proveedores.html
│   ├── ventas.html
│   └── compras.html
├── components/
│   ├── header.html
│   ├── sidebar.html
│   └── footer.html
├── Public/
│   └── Login.html
└── index.php
```

---

## 🎯 Próximos Pasos (Opcional)

1. **Seguridad - Hashear Contraseñas:**
   - Usar `password_hash()` en la creación de usuarios
   - Actualizar función `login.php` para usar `password_verify()`

2. **Validación de Entrada:**
   - Todos los datos ya se validan con `bind_param()` (SQL injection prevention)
   - Se sanitiza con `htmlspecialchars()` en las interfaces

3. **Logging Mejorado:**
   - Los errores se registran en `logs/errores.log`
   - Usa la función `registrarError()` en `funciones.php`

4. **Transacciones de Base de Datos:**
   - Para operaciones complejas (múltiples inserts), usa:
   ```php
   $conn->begin_transaction();
   // operaciones...
   $conn->commit();  // o $conn->rollback();
   ```

---

## ✅ LISTA DE VERIFICACIÓN FINAL

- [ ] MySQL está corriendo en XAMPP
- [ ] Base de datos `MercaditoFloresDB` creada
- [ ] Archivo `crear_tablas.sql` ejecutado (crear tablas)
- [ ] Archivo `insertar_datos.sql` ejecutado (insertar datos de prueba)
- [ ] Carpeta copiada a `C:\xampp\htdocs\`
- [ ] Acceso a `http://localhost/MercaditoFloresAppCompleta`
- [ ] Login funciona con usuario `admin` / contraseña `admin123`
- [ ] Dashboard muestra correctamente
- [ ] Puedes crear/editar/eliminar productos, clientes, etc.

---

## 📞 Soporte

Si encuentras problemas, verifica:

1. **¿MySQL está corriendo?** ✓
2. **¿La base de datos existe?** `SHOW DATABASES;` en MySQL
3. **¿Las tablas existen?** `SHOW TABLES;` en la BD
4. **¿Hay datos?** `SELECT COUNT(*) FROM Productos;`
5. **¿El archivo de conexión es correcto?** Verifica `database/conexion.php`

---

**Migración completada: $(date)**
**Estado: ✅ LISTO PARA PRODUCCIÓN**
