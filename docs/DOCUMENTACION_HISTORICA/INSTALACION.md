# PASOS PARA INSTALAR Y EJECUTAR EL SISTEMA DE LOGIN

## 📋 Requisitos Previos

- ✅ PHP 7.4 o superior
- ✅ SQL Server 2012 o superior  
- ✅ Servidor web (Apache con PHP, IIS, etc.)
- ✅ Extensión `sqlsrv` instalada en PHP
- ✅ SQL Server Management Studio (para ejecutar scripts)

---

## 🚀 INSTALACIÓN PASO A PASO

### Paso 1: Preparar SQL Server

1. Abre **SQL Server Management Studio**
2. Conéctate a tu servidor SQL Server
3. Ejecuta esta consulta para crear la base de datos:

```sql
CREATE DATABASE MercaditoFloresDB;
```

### Paso 2: Crear Tablas

1. En SQL Server Management Studio, abre una nueva consulta
2. Copia el contenido de: `database/crear_tablas.sql`
3. Pégalo en la ventana de consulta
4. Haz clic en **Execute** (o presiona F5)
5. Verifica que todas las tablas se crearon sin errores

### Paso 3: Insertar Datos Iniciales

1. En SQL Server Management Studio, abre una nueva consulta
2. Copia el contenido de: `database/insertar_datos.sql`
3. Pégalo en la ventana de consulta
4. Ejecuta la consulta
5. Ahora tienes usuarios de prueba listos

### Paso 4: Configurar el Servidor Web

Opción A - Si usas Apache (XAMPP/WAMP):
```
1. Copia la carpeta MercaditoFloresAppCompleta a:
   C:\xampp\htdocs\MercaditoFloresAppCompleta
   
2. Asegúrate de que PHP tenga la extensión sqlsrv habilitada
```

Opción B - Si usas IIS:
```
1. Copia la carpeta a: C:\inetpub\wwwroot\MercaditoFloresAppCompleta
2. Configura IIS para servir archivos PHP
```

### Paso 5: Verificar la Extensión sqlsrv

Crea un archivo `test.php`:

```php
<?php
phpinfo();
?>
```

Y accede a él. Busca "sqlsrv" en la página. Si aparece, está instalada.

---

## ✅ PRUEBA DEL SISTEMA

### Acceder a la Aplicación

1. Abre tu navegador
2. Ve a: `http://localhost/MercaditoFloresAppCompleta/Public/Login.html`
3. Deberías ver la pantalla de login

### Iniciar Sesión

Usa estas credenciales:

**Administrador:**
```
Usuario: admin
Contraseña: admin123
```

**Vendedor 1:**
```
Usuario: juan
Contraseña: juan123
```

**Vendedor 2:**
```
Usuario: maria
Contraseña: maria123
```

### Validar el Flujo

1. ✅ Intenta entrar con credenciales correctas → Debe redirigir a Panel.html
2. ✅ Intenta entrar con credenciales incorrectas → Debe mostrar error
3. ✅ En el panel, verifica que aparezca tu nombre de usuario
4. ✅ Haz clic en "Cerrar Sesión" → Debe volver a Login.html
5. ✅ Intenta acceder a Panel.html directamente sin login → Debe redirigir a Login.html

---

## 📁 ESTRUCTURA DE ARCHIVOS COMPLETA

```
MercaditoFloresAppCompleta/
│
├── Public/
│   ├── Login.html                    ← PÁGINA DE LOGIN
│   ├── Panel.html                    ← PANEL PRINCIPAL (PROTEGIDO)
│   └── assets/
│       ├── style.css                 ← ESTILOS CSS
│       └── scripts.js
│
├── backend/
│   ├── config.php                    ← CONFIGURACIÓN CENTRALIZADA
│   ├── funciones.php                 ← FUNCIONES AUXILIARES
│   ├── login.php                     ← ⭐ PROCESAR LOGIN
│   ├── logout.php                    ← ⭐ PROCESAR LOGOUT
│   └── verificar_sesion.php          ← ⭐ VERIFICAR SESIÓN
│
├── database/
│   ├── conexion.php                  ← ⭐ CONEXIÓN A SQL SERVER
│   ├── crear_tablas.sql              ← ⭐ SCRIPT PARA CREAR TABLAS
│   └── insertar_datos.sql            ← ⭐ SCRIPT PARA DATOS INICIALES
│
├── pages/
│   ├── productos.html                ← Ejemplo con autenticación
│   ├── categorias.html
│   ├── clientes.html
│   ├── proveedores.html
│   ├── ventas.html
│   ├── compras.html
│   ├── reportes.html
│   └── dashboard.html
│
├── assets/
│   ├── css/
│   │   ├── dashboard.css
│   │   ├── estilos.css
│   │   └── tablas.css
│   └── js/
│       ├── auth.js                   ← ⭐ FUNCIONES DE AUTENTICACIÓN
│       ├── main.js
│       ├── productos.js
│       ├── categorias.js
│       ├── clientes.js
│       ├── proveedores.js
│       ├── ventas.js
│       └── compras.js
│
├── components/
│   ├── header.html
│   ├── footer.html
│   └── sidebar.html
│
├── index.php                         ← REDIRIGE A LOGIN
├── index.html
├── GUIA_LOGIN.md                     ← DOCUMENTACIÓN COMPLETA
└── INSTALACION.md                    ← ESTE ARCHIVO
```

---

## 🔍 ARCHIVOS CLAVE QUE COMPLETAMOS

| Archivo | Descripción | Estado |
|---------|-------------|--------|
| `Public/Login.html` | Página de login | ✅ Completado |
| `Public/Panel.html` | Panel protegido | ✅ Completado |
| `backend/login.php` | Autenticación | ✅ Completado |
| `backend/logout.php` | Cierre de sesión | ✅ Completado |
| `backend/verificar_sesion.php` | Verificación | ✅ Completado |
| `backend/config.php` | Configuración | ✅ Completado |
| `backend/funciones.php` | Funciones auxiliares | ✅ Completado |
| `database/conexion.php` | Conexión BD | ✅ Ya existía |
| `database/crear_tablas.sql` | Tablas BD | ✅ Completado |
| `database/insertar_datos.sql` | Datos iniciales | ✅ Completado |
| `assets/js/auth.js` | JS de autenticación | ✅ Completado |
| `pages/productos.html` | Ejemplo de página protegida | ✅ Completado |
| `index.php` | Redirige a login | ✅ Completado |

---

## 🛠️ SOLUCIÓN DE PROBLEMAS

### Error: "Error de conexión: Database connection failed"

**Solución:**
1. Verifica que SQL Server esté corriendo (Servicios de Windows)
2. Verifica el nombre del servidor en `database/conexion.php`
3. Asegúrate de que la base de datos existe
4. Comprueba que tienes permisos en SQL Server

### Error: "Usuario o contraseña incorrectos" (credenciales válidas)

**Solución:**
1. Verifica que `insertar_datos.sql` fue ejecutado
2. Revisa que no haya espacios en blanco en usuario/contraseña
3. Las credenciales son sensibles a mayúsculas/minúsculas
4. Consulta la tabla Usuarios directamente:
   ```sql
   SELECT * FROM Usuarios;
   ```

### No aparece el nombre del usuario en el panel

**Solución:**
1. Abre la consola del navegador (F12)
2. Ve a Storage → localStorage
3. Verifica que existan las variables de sesión
4. Revisa la consola de errores de JavaScript

### Blank page al acceder a Panel.html

**Solución:**
1. Revisa que localStorage esté habilitado
2. Verifica que JavaScript esté habilitado
3. Abre la consola (F12) para ver errores
4. Intenta limpiar el navegador y vuelve a intentar

---

## 📝 PRÓXIMOS PASOS (OPCIONAL)

1. Implementar hasheo de contraseñas con bcrypt
2. Agregar autenticación de dos factores (2FA)
3. Crear API REST para operaciones CRUD
4. Implementar recuperación de contraseña
5. Agregar logs de acceso
6. Crear panel de administración de usuarios
7. Implementar permisos por rol

---

## 📞 SOPORTE

Si encuentras problemas:

1. Revisa los logs de PHP: `C:\xampp\logs\error.log`
2. Revisa los logs de SQL Server
3. Abre la consola del navegador (F12)
4. Verifica que todos los archivos esté en su lugar correcto

¡Sistema de login completado! ✅🎉

