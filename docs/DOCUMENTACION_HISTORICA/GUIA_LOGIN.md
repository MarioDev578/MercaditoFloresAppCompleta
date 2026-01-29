# Sistema de Login - Mercadito Flores

## Descripción
Sistema completo de autenticación para la aplicación Mercadito Flores con frontend HTML/CSS/JavaScript y backend PHP con SQL Server.

---

## Estructura de Archivos

```
MercaditoFloresAppCompleta/
├── Public/
│   ├── Login.html              ← Página de login
│   ├── Panel.html              ← Panel principal (protegido)
│   └── assets/
│       └── style.css           ← Estilos CSS
├── backend/
│   ├── login.php               ← Procesar autenticación
│   ├── logout.php              ← Cerrar sesión
│   └── verificar_sesion.php    ← Verificar sesión activa
├── database/
│   ├── conexion.php            ← Conexión a SQL Server
│   ├── crear_tablas.sql        ← Script para crear tablas
│   └── insertar_datos.sql      ← Datos iniciales
```

---

## Configuración Inicial

### 1. Crear la Base de Datos en SQL Server

```sql
CREATE DATABASE MercaditoFloresDB;
```

### 2. Ejecutar el Script de Tablas

Ejecuta el contenido de `database/crear_tablas.sql` en SQL Server para crear todas las tablas.

### 3. Insertar Datos Iniciales

Ejecuta el contenido de `database/insertar_datos.sql` para insertar usuarios de prueba y datos de ejemplo.

---

## Credenciales de Prueba

Después de ejecutar los scripts, puedes usar estas credenciales:

| Usuario | Contraseña | Rol             |
|---------|-----------|-----------------|
| admin   | admin123  | Administrador   |
| juan    | juan123   | Vendedor        |
| maria   | maria123  | Vendedor        |

---

## Configuración del Servidor

### Requisitos
- PHP 7.4 o superior
- SQL Server 2012 o superior
- Extensión `sqlsrv` para PHP instalada
- Servidor web (Apache, IIS, etc.)

### Archivo `conexion.php`

Este archivo contiene la configuración de la base de datos. Verifica que los siguientes datos sean correctos:

```php
$serverName = "DESKTOP-3Q9L69H\SQLEXPRESS01"; // Tu servidor SQL Server
$connectionOptions = [
    "Database" => "MercaditoFloresDB",        // Nombre de la BD
    "TrustServerCertificate" => true,
    "Authentication" => SQLSRV_AUTHENTICATION_WINDOWS
];
```

**Nota:** Si usas autenticación SQL Server en lugar de Windows Authentication, modifica:

```php
$connectionOptions = [
    "Database" => "MercaditoFloresDB",
    "uid" => "tu_usuario",
    "pwd" => "tu_contraseña"
];
```

---

## Flujo de Autenticación

### 1. **Login (Login.html)**
   - El usuario ingresa usuario y contraseña
   - JavaScript valida que no estén vacíos
   - Se envía una petición POST a `login.php`

### 2. **Verificación (login.php)**
   - PHP valida las credenciales en la base de datos
   - Si son correctas, crea una sesión
   - Devuelve un mensaje de éxito

### 3. **Almacenamiento (Frontend)**
   - JavaScript recibe la respuesta
   - Guarda los datos en `localStorage`
   - Redirige a `Panel.html`

### 4. **Panel Protegido (Panel.html)**
   - Verifica si existe sesión en `localStorage`
   - Si no existe, redirige a `Login.html`
   - Muestra información del usuario

### 5. **Logout (logout.php)**
   - Destruye la sesión del servidor
   - Limpia `localStorage` del navegador
   - Redirige a `Login.html`

---

## Archivos Principales

### `Public/Login.html`
- Interfaz de login responsiva
- Validación del lado del cliente
- Petición AJAX al backend
- Almacenamiento de datos en localStorage

### `Public/Panel.html`
- Panel de control principal
- Sidebar con navegación
- Información del usuario actual
- Botón de cerrar sesión
- Verificación de autenticación

### `backend/login.php`
- Recibe usuario y contraseña via POST
- Consulta la base de datos
- Valida credenciales
- Crea sesión $_SESSION
- Devuelve mensaje de éxito o error

### `backend/logout.php`
- Destruye la sesión del servidor
- Limpia cookies
- Redirige a login

### `backend/verificar_sesion.php`
- Verifica si el usuario tiene sesión activa
- Incluir en páginas protegidas
- Proporciona funciones auxiliares

### `database/conexion.php`
- Conexión a SQL Server
- Configuración centralizada
- Utiliza extensión `sqlsrv`

### `database/crear_tablas.sql`
- Crea tabla `Usuarios` con campos:
  - id_usuario (PK, Identity)
  - nombre_usuario
  - usuario (unique)
  - contraseña
  - rol
  - activo
  - fecha_creacion
  - fecha_actualizacion
- También crea otras tablas del sistema

### `database/insertar_datos.sql`
- Inserta 3 usuarios de prueba
- Inserta categorías, productos
- Inserta clientes y proveedores de ejemplo

---

## Cómo Usar

### Paso 1: Configurar la Base de Datos
```bash
# 1. Abre SQL Server Management Studio
# 2. Crea la base de datos MercaditoFloresDB
# 3. Ejecuta crear_tablas.sql
# 4. Ejecuta insertar_datos.sql
```

### Paso 2: Copiar Archivos al Servidor
```bash
# Copia toda la carpeta MercaditoFloresAppCompleta al directorio raíz del servidor web
# Ejemplo: C:\xampp\htdocs\MercaditoFloresAppCompleta
```

### Paso 3: Acceder a la Aplicación
```
http://localhost/MercaditoFloresAppCompleta/Public/Login.html
```

### Paso 4: Iniciar Sesión
```
Usuario: admin
Contraseña: admin123
```

---

## Seguridad

### Mejoras Recomendadas para Producción

1. **Hashear Contraseñas**
   ```php
   // En login.php, usar password_hash y password_verify
   $hash = password_hash($contraseña, PASSWORD_BCRYPT);
   
   // En la BD, almacenar el hash
   if (password_verify($contraseña_ingresada, $hash_en_bd)) {
       // Login válido
   }
   ```

2. **HTTPS**
   - Siempre usar conexión segura en producción

3. **CSRF Protection**
   - Agregar tokens CSRF a los formularios

4. **SQL Injection Prevention**
   - Usar prepared statements (ya implementado con parámetros)

5. **Rate Limiting**
   - Limitar intentos de login fallidos

6. **2FA (Autenticación de Dos Factores)**
   - Implementar verificación por correo o SMS

---

## Troubleshooting

### Error: "Error de conexión: Database connection failed"
- Verifica que SQL Server esté corriendo
- Verifica el nombre del servidor en `conexion.php`
- Verifica que la base de datos exista

### Error: "Usuario o contraseña incorrectos" (login válido no funciona)
- Asegúrate de haber ejecutado `insertar_datos.sql`
- Verifica que los datos coincidan exactamente (mayúsculas/minúsculas)
- Revisa los logs de PHP en el servidor

### El Panel no muestra al usuario
- Verifica que localStorage esté habilitado en el navegador
- Abre la consola de desarrollador (F12) y revisa localStorage

### No se puede cerrar sesión
- Verifica que `logout.php` exista
- Revisa los permisos de archivo en la carpeta `backend`

---

## Próximos Pasos

1. Implementar CRUD para cada módulo (Productos, Clientes, etc.)
2. Agregar validación más robusta en backend
3. Implementar hasheo de contraseñas con bcrypt
4. Crear API REST para las operaciones CRUD
5. Agregar dashboard con datos en tiempo real
6. Implementar reportes

---

## Autor
Sistema creado para Mercadito Flores

## Licencia
Ver archivo `licencia.txt`

