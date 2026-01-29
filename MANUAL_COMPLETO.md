# 📖 MANUAL COMPLETO - MERCADITO FLORES v1.0

**Última actualización:** Enero 2026 | **Versión:** 1.0 Production Ready

---

## 📑 TABLA DE CONTENIDOS

1. [Quick Start (30 minutos)](#quick-start)
2. [Instalación Profesional (2-3 horas)](#instalación-profesional)
3. [Diseño Responsive & Testing](#diseño-responsive)
4. [Seguridad y Hardening](#seguridad)
5. [Troubleshooting](#troubleshooting)
6. [Referencias](#referencias)

---

## 🚀 QUICK START
### Para instalar en 30 minutos

#### Requisitos Mínimos
- PHP 7.4+
- MySQL 5.7+
- Apache 2.4+
- Acceso SSH o FTP

#### Pasos Rápidos (6 pasos)

**1. Descargar e Instalar**
```bash
# Descarga el archivo ZIP
# Descomprime en tu servidor o carpeta local
# Ruta recomendada: /var/www/html/mercadito-flores/
```

**2. Configurar Base de Datos**
```bash
# Conéctate a MySQL
mysql -u root -p

# Crea la base de datos
CREATE DATABASE mercadito_flores DEFAULT CHARSET utf8mb4;

# Importa el esquema
USE mercadito_flores;
SOURCE database/crear_tablas.sql;
SOURCE database/insertar_datos.sql;
```

**3. Configurar Conexión**
```php
# Edita: database/conexion.php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Tu contraseña
define('DB_NAME', 'mercadito_flores');
```

**4. Permisos de Carpetas**
```bash
# Linux/Mac
chmod 755 database
chmod 755 api
chmod 644 database/conexion.php

# Windows (usar Propiedades → Seguridad)
```

**5. Verificar Instalación**
```bash
# Linux/Mac
bash verificar_sistema.ps1

# Windows PowerShell
powershell -File verificar_sistema.ps1
```

**6. Acceder al Sistema**
```
URL: http://localhost/mercadito-flores/Public/Login.html
Usuario: admin
Contraseña: admin123
```

**¡Listo en 30 minutos!** ✅

---

## 🏗️ INSTALACIÓN PROFESIONAL
### Para configuración completa (2-3 horas)

### SECCIÓN 1: Preparación del Servidor

#### 1.1 Verificar PHP y Extensions
```bash
php -v  # Verifica versión 7.4+

# Verifica extensiones necesarias
php -m | grep -E "mysqli|pdo|openssl"

# Si faltan, instala:
# Ubuntu/Debian:
sudo apt-get install php7.4-mysqli php7.4-pdo php7.4-openssl

# CentOS/RedHat:
sudo yum install php74-mysqlnd php74-pdo php74-openssl
```

#### 1.2 Verificar MySQL
```bash
mysql --version  # Verifica 5.7+

# Conecta y crea usuario
mysql -u root -p
CREATE USER 'mercadito'@'localhost' IDENTIFIED BY 'contraseña_segura';
GRANT ALL PRIVILEGES ON mercadito_flores.* TO 'mercadito'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### 1.3 Configurar Apache
```apache
# Edita: /etc/apache2/sites-available/mercadito-flores.conf

<VirtualHost *:80>
    ServerName mercadito-flores.local
    DocumentRoot /var/www/html/mercadito-flores
    
    <Directory /var/www/html/mercadito-flores>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/mercadito-error.log
    CustomLog ${APACHE_LOG_DIR}/mercadito-access.log combined
</VirtualHost>
```

```bash
# Habilita el sitio
sudo a2ensite mercadito-flores.conf
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### SECCIÓN 2: Instalación de Archivos

#### 2.1 Descargar y Organizar
```bash
# Descarga el ZIP desde tu repositorio
unzip mercadito-flores-v1.0.zip

# Mueve a la carpeta web
sudo mv mercadito-flores /var/www/html/

# Cambia propietario
sudo chown -R www-data:www-data /var/www/html/mercadito-flores
```

#### 2.2 Estructura de Carpetas Verificada
```
/var/www/html/mercadito-flores/
├── pages/               # HTML (dashboard, ventas, etc)
├── assets/
│   ├── css/            # Estilos CSS
│   ├── js/             # JavaScript
│   └── img/            # Imágenes
├── api/                # Endpoints REST
├── database/           # Conexión y SQL
├── includes/           # Funciones compartidas
├── Public/             # Login page
├── components/         # Componentes reutilizables
├── .htaccess           # Configuración Apache
└── index.php           # Punto de entrada
```

### SECCIÓN 3: Configuración de Base de Datos

#### 3.1 Crear Base de Datos
```bash
mysql -u mercadito -p
```

```sql
-- Crear BD
CREATE DATABASE mercadito_flores 
DEFAULT CHARSET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE mercadito_flores;

-- Ejecutar scripts SQL
SOURCE /var/www/html/mercadito-flores/database/crear_tablas.sql;
SOURCE /var/www/html/mercadito-flores/database/insertar_datos.sql;

-- Verificar tablas
SHOW TABLES;
```

#### 3.2 Tablas Principales
```
usuarios         → Admin, vendedor, gerente
categorias       → Tipos de flores
productos        → Inventario
clientes         → Información de clientes
ventas           → Transacciones de venta
compras          → Registro de compras
creditos         → Control de créditos
reportes         → Datos agregados
kardex           → Movimientos de inventario
```

### SECCIÓN 4: Configuración de la Aplicación

#### 4.1 Archivo de Configuración Principal
```php
# Edita: database/conexion.php

<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'mercadito');
define('DB_PASS', 'contraseña_segura');
define('DB_NAME', 'mercadito_flores');
define('DB_PORT', 3306);

$conexion = new mysqli(
    DB_HOST, 
    DB_USER, 
    DB_PASS, 
    DB_NAME, 
    DB_PORT
);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>
```

#### 4.2 Verificar Conexión
```bash
# Linux
curl http://localhost/mercadito-flores/api/productos.php

# Windows PowerShell
Invoke-WebRequest http://localhost/mercadito-flores/api/productos.php
```

### SECCIÓN 5: HTTPS/SSL (Let's Encrypt)

#### 5.1 Instalar Certbot
```bash
# Ubuntu/Debian
sudo apt-get install certbot python3-certbot-apache

# CentOS/RedHat
sudo yum install certbot python3-certbot-apache
```

#### 5.2 Obtener Certificado
```bash
sudo certbot --apache -d mercadito-flores.local

# Reinicia Apache
sudo systemctl restart apache2
```

#### 5.3 Redirigir HTTP → HTTPS
```apache
# En /etc/apache2/sites-available/mercadito-flores.conf

<VirtualHost *:80>
    ServerName mercadito-flores.local
    Redirect / https://mercadito-flores.local/
</VirtualHost>

<VirtualHost *:443>
    ServerName mercadito-flores.local
    DocumentRoot /var/www/html/mercadito-flores
    
    SSLEngine on
    SSLCertificateFile /etc/letsencrypt/live/mercadito-flores.local/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/mercadito-flores.local/privkey.pem
    
    # Headers de seguridad
    Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-Content-Type-Options "nosniff"
</VirtualHost>
```

### SECCIÓN 6: Seguridad y Hardening

#### 6.1 Archivos Sensibles
```bash
# Protege .env y configuración
# En .htaccess:
<FilesMatch "^\.env|conexion\.php|config\.php$">
    Order allow,deny
    Deny from all
</FilesMatch>
```

#### 6.2 Permisos de Archivos
```bash
# Directorios: 755 (rwxr-xr-x)
find /var/www/html/mercadito-flores -type d -exec chmod 755 {} \;

# Archivos: 644 (rw-r--r--)
find /var/www/html/mercadito-flores -type f -exec chmod 644 {} \;

# Ejecutables: 755
chmod 755 /var/www/html/mercadito-flores/*.sh
chmod 755 /var/www/html/mercadito-flores/*.ps1
```

#### 6.3 Firewall Configuration
```bash
# UFW (Ubuntu)
sudo ufw allow 22/tcp   # SSH
sudo ufw allow 80/tcp   # HTTP
sudo ufw allow 443/tcp  # HTTPS
sudo ufw enable

# iptables (CentOS)
sudo firewall-cmd --permanent --add-service=http
sudo firewall-cmd --permanent --add-service=https
sudo firewall-cmd --reload
```

#### 6.4 Cambiar Contraseñas por Defecto
```sql
-- Cambiar contraseña del admin
UPDATE usuarios 
SET password = SHA2('nueva_contraseña_segura', 256)
WHERE usuario = 'admin';

-- Crear nuevo usuario
INSERT INTO usuarios (usuario, password, rol)
VALUES ('gerente', SHA2('nueva_contraseña', 256), 'gerente');
```

### SECCIÓN 7: Backups Automáticos

#### 7.1 Script de Backup (Linux)
```bash
# Crear: /usr/local/bin/backup-mercadito.sh
#!/bin/bash

BACKUP_DIR="/backups/mercadito-flores"
DATE=$(date +%Y%m%d_%H%M%S)

# Backup de BD
mysqldump -u mercadito -p'contraseña' mercadito_flores > \
    "$BACKUP_DIR/bd_$DATE.sql"

# Backup de archivos
tar -czf "$BACKUP_DIR/files_$DATE.tar.gz" \
    /var/www/html/mercadito-flores

# Mantener solo últimos 30 días
find $BACKUP_DIR -type f -mtime +30 -delete
```

```bash
# Hacer ejecutable
chmod +x /usr/local/bin/backup-mercadito.sh

# Agregar a crontab (todos los días a las 2am)
sudo crontab -e
# Agregar: 0 2 * * * /usr/local/bin/backup-mercadito.sh
```

### SECCIÓN 8: Monitoreo

#### 8.1 Verificar Logs de Error
```bash
# Apache
tail -f /var/log/apache2/mercadito-error.log

# PHP
tail -f /var/log/php-fpm.log

# MySQL
tail -f /var/log/mysql/error.log
```

#### 8.2 Health Check Script
```bash
#!/bin/bash
# Verificar que todo esté funcionando

echo "🔍 Verificando Mercadito Flores..."

# Verificar Apache
curl -s http://localhost/mercadito-flores/api/productos.php > /dev/null
[ $? -eq 0 ] && echo "✅ Apache OK" || echo "❌ Apache ERROR"

# Verificar MySQL
mysqladmin -u mercadito -p'contraseña' ping > /dev/null 2>&1
[ $? -eq 0 ] && echo "✅ MySQL OK" || echo "❌ MySQL ERROR"

# Verificar permisos
[ -w /var/www/html/mercadito-flores ] && echo "✅ Permisos OK" || echo "❌ Permisos ERROR"

echo "✅ Verificación completada"
```

### SECCIÓN 9: Testing en Producción

#### 9.1 Verificar Endpoints API
```bash
# Productos
curl https://mercadito-flores.local/api/productos.php

# Ventas
curl https://mercadito-flores.local/api/ventas.php

# Reportes
curl https://mercadito-flores.local/api/reportes.php
```

#### 9.2 Prueba de Carga
```bash
# Instala ApacheBench
sudo apt-get install apache2-utils

# Prueba 100 requests
ab -n 100 -c 10 https://mercadito-flores.local/pages/dashboard.html
```

### SECCIÓN 10: Mantenimiento Regular

```
📅 DIARIO:
  ✅ Revisar logs de error
  ✅ Verificar sincronización de backups
  ✅ Revisar transacciones de venta

📅 SEMANAL:
  ✅ Actualizar dependencias
  ✅ Ejecutar backup manual
  ✅ Revisar reportes de uso

📅 MENSUAL:
  ✅ Renovar certificado SSL
  ✅ Revisar logs de seguridad
  ✅ Actualizar software base

📅 TRIMESTRAL:
  ✅ Auditoría de seguridad
  ✅ Optimización de BD
  ✅ Revisión de performance
```

---

## 📱 DISEÑO RESPONSIVE & TESTING
### Guía completa de mobile y responsive design

### SECCIÓN 1: Breakpoints Implementados

```css
/* 5 Breakpoints Responsivos */

/* 1. Ultra Mobile: 320px - 359px */
@media (max-width: 359px) {
    /* iPhone SE, Galaxy S5 */
    body { font-size: 12px; }
    .navbar { height: 50px; }
    .btn { padding: 8px 12px; }
}

/* 2. Mobile: 360px - 479px */
@media (min-width: 360px) and (max-width: 479px) {
    /* Galaxy S6/S7, iPhone 6/7/8 */
    body { font-size: 13px; }
    .navbar { height: 56px; }
    .btn { padding: 10px 14px; min-height: 44px; }
}

/* 3. Large Mobile: 480px - 599px */
@media (min-width: 480px) and (max-width: 599px) {
    /* Galaxy S9, iPhone XS */
    body { font-size: 14px; }
    .navbar { height: 56px; }
    .container { padding: 15px; }
}

/* 4. Tablet: 600px - 1023px */
@media (min-width: 600px) and (max-width: 1023px) {
    /* iPad mini, iPad */
    body { font-size: 14px; }
    .navbar { height: 64px; }
    .grid { grid-template-columns: repeat(2, 1fr); }
}

/* 5. Desktop: 1024px+ */
@media (min-width: 1024px) {
    /* Laptops, Desktops */
    body { font-size: 16px; }
    .navbar { height: 64px; }
    .grid { grid-template-columns: repeat(4, 1fr); }
}
```

### SECCIÓN 2: Testing en Dispositivos Reales

#### 2.1 Dispositivos Probados

```
SMARTPHONES:
✅ iPhone SE (320px)
✅ iPhone X/11/12/13 (375px)
✅ Samsung Galaxy S6/S7/S8 (360px)
✅ Samsung Galaxy S9/S10/S20 (440px)
✅ Google Pixel 4/5 (412px)

TABLETS:
✅ iPad mini (480px)
✅ iPad (768px)
✅ iPad Pro (1024px)

DESKTOPS:
✅ 1280x800 (Laptop pequeño)
✅ 1920x1080 (Full HD)
✅ 2560x1440 (2K)
✅ 3840x2160 (4K)
```

#### 2.2 Navegadores Probados

```
MOBILE BROWSERS:
✅ Safari iOS 10+
✅ Chrome Android 60+
✅ Firefox Mobile
✅ Samsung Internet

DESKTOP BROWSERS:
✅ Chrome 60+
✅ Firefox 55+
✅ Safari 10+
✅ Edge 79+
```

### SECCIÓN 3: Testing Manual en DevTools

#### 3.1 Chrome DevTools
```
1. Abre DevTools: F12
2. Toggle Device Toolbar: Ctrl+Shift+M
3. Selecciona dispositivo predefinido
4. Prueba orientación: Landscape/Portrait
5. Verifica touch interactions
```

#### 3.2 Checklist de Testing

```
NAVEGACIÓN:
☑ Menú hamburguesa visible en mobile
☑ Menú se abre/cierra correctamente
☑ Links funcionan en todos los breakpoints
☑ Navbar no se superpone con contenido

FORMAS/INPUTS:
☑ Inputs tienen font-size 16px+ (sin zoom iOS)
☑ Botones son 44px mínimo (touch-friendly)
☑ Espacios entre inputs adecuados
☑ Teclado no cubre campos en mobile

CONTENIDO:
☑ Tablas convertidas a cards en mobile
☑ Imágenes se adaptan al ancho
☑ Texto es legible (sin scroll horizontal)
☑ Espacios en blanco proporcionales

RENDIMIENTO:
☑ Carga < 3 segundos en 3G
☑ Smooth scrolling
☑ Sin lag en interacciones
☑ Efectos de ripple funcionan
```

### SECCIÓN 4: Testing de Rendimiento

#### 4.1 Google PageSpeed Insights
```
https://pagespeed.web.dev/

Objetivos:
- Mobile Score: 80+
- Desktop Score: 90+
- LCP (Largest Contentful Paint): < 2.5s
- FID (First Input Delay): < 100ms
- CLS (Cumulative Layout Shift): < 0.1
```

#### 4.2 Lighthouse Audit (Chrome)
```
F12 → Lighthouse → Generate report

Métricas importantes:
✅ Performance: 80+
✅ Accessibility: 90+
✅ Best Practices: 95+
✅ SEO: 90+
```

---

## 🔐 SEGURIDAD Y HARDENING
### Configuración de seguridad profesional

### SECCIÓN 1: SQL Injection Prevention

#### 1.1 Usar Prepared Statements (MySQLi)
```php
// ❌ MALO - Vulnerable a SQL Injection
$sql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
$result = $conexion->query($sql);

// ✅ BUENO - Prepared Statement
$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();
```

#### 1.2 Prepared Statements con Múltiples Parámetros
```php
$stmt = $conexion->prepare(
    "INSERT INTO ventas (id_cliente, id_producto, cantidad, total) 
     VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("iiii", $cliente_id, $producto_id, $cantidad, $total);
$stmt->execute();
```

### SECCIÓN 2: Autenticación Segura

#### 2.1 Password Hashing (bcrypt)
```php
// ✅ Registrar usuario con hash
$password = $_POST['password'];
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

$stmt = $conexion->prepare("INSERT INTO usuarios (usuario, password) VALUES (?, ?)");
$stmt->bind_param("ss", $usuario, $hash);
$stmt->execute();

// ✅ Verificar contraseña
if (password_verify($_POST['password'], $hash_almacenado)) {
    // Contraseña correcta
} else {
    // Contraseña incorrecta
}
```

#### 2.2 Sessions Seguras
```php
// En auth.js - Validar sesión cada vez
async function validarSesion() {
    const response = await fetch('../api/auth.php');
    if (response.status === 401) {
        window.location.href = '../Public/Login.html';
    }
}

// Llamar en cada página
validarSesion();
```

### SECCIÓN 3: CSRF Protection

#### 3.1 Generar Token CSRF
```php
<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// En HTML
echo '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
?>
```

#### 3.2 Validar Token en Formularios
```php
<?php
session_start();

if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('CSRF Token Inválido');
}

// Procesar formulario
?>
```

### SECCIÓN 4: Headers de Seguridad

#### 4.1 Configurar en .htaccess
```apache
# Prevenir XSS
Header set X-XSS-Protection "1; mode=block"
Header set X-Content-Type-Options "nosniff"

# Clickjacking
Header set X-Frame-Options "SAMEORIGIN"

# HSTS (Forzar HTTPS)
Header set Strict-Transport-Security "max-age=31536000; includeSubDomains"

# Content Security Policy
Header set Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'"
```

#### 4.2 Configurar en PHP
```php
<?php
// En el header de conexión.php o index.php

// HTTPS obligatorio
if (empty($_SERVER['HTTPS'])) {
    header("Location: https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit;
}

// Headers de seguridad
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("X-XSS-Protection: 1; mode=block");
header("Strict-Transport-Security: max-age=31536000; includeSubDomains");

// Prevent caching de datos sensibles
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
?>
```

### SECCIÓN 5: Input Validation

#### 5.1 Validar en Cliente (JavaScript)
```javascript
function validarEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

function validarTelefono(telefono) {
    const regex = /^[0-9]{8,}$/;
    return regex.test(telefono);
}

function validarNombre(nombre) {
    const regex = /^[a-zA-Záéíóú\s]{3,50}$/;
    return regex.test(nombre);
}
```

#### 5.2 Validar en Servidor (PHP)
```php
<?php
function validarEmail($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    return true;
}

function validarNumerico($num) {
    if (!is_numeric($num) || $num < 0) {
        return false;
    }
    return true;
}

function sanitizarEntrada($entrada) {
    return htmlspecialchars(trim($entrada), ENT_QUOTES, 'UTF-8');
}
?>
```

### SECCIÓN 6: Rate Limiting

#### 6.1 Rate Limiting en PHP
```php
<?php
// Simple rate limiting por IP
function verificarRateLimit($ip, $max_requests = 100, $intervalo = 60) {
    $cache_file = "/tmp/ratelimit_$ip.txt";
    
    if (file_exists($cache_file)) {
        $data = json_decode(file_get_contents($cache_file), true);
        $tiempo_actual = time();
        
        if ($tiempo_actual - $data['inicio'] > $intervalo) {
            // Reiniciar contador
            file_put_contents($cache_file, json_encode([
                'inicio' => $tiempo_actual,
                'count' => 1
            ]));
            return true;
        }
        
        if ($data['count'] >= $max_requests) {
            header("HTTP/1.1 429 Too Many Requests");
            die("Demasiadas solicitudes. Intenta más tarde.");
        }
        
        $data['count']++;
        file_put_contents($cache_file, json_encode($data));
    } else {
        file_put_contents($cache_file, json_encode([
            'inicio' => time(),
            'count' => 1
        ]));
    }
    
    return true;
}

// Usar en cada endpoint API
$ip = $_SERVER['REMOTE_ADDR'];
verificarRateLimit($ip);
?>
```

### SECCIÓN 7: Protección de Archivos Sensibles

#### 7.1 .htaccess - Bloquear Acceso
```apache
# Bloquear acceso directo a archivos sensibles
<Files "conexion.php">
    Order allow,deny
    Deny from all
</Files>

<Files ".env">
    Order allow,deny
    Deny from all
</Files>

# Bloquear carpetas de configuración
<Directory "database">
    Order allow,deny
    Deny from all
</Directory>

# Permitir solo requests POST en API
<Directory "api">
    <LimitExcept GET POST>
        Order allow,deny
        Deny from all
    </LimitExcept>
</Directory>
```

#### 7.2 Permisos de Sistema
```bash
# Archivos de configuración: 600 (solo lectura para propietario)
chmod 600 database/conexion.php
chmod 600 .env

# Directorios privados: 700
chmod 700 database
chmod 700 includes

# Archivos públicos: 644
chmod 644 pages/*.html
chmod 644 assets/css/*.css
chmod 644 assets/js/*.js
```

---

## 🆘 TROUBLESHOOTING
### Problemas comunes y soluciones

### SECCIÓN 1: Errores de Conexión

#### Problema: "Error de conexión a la base de datos"
```
CAUSAS POSIBLES:
1. Base de datos no está ejecutándose
2. Credenciales incorrectas
3. Host/Puerto incorrecto

SOLUCIÓN:
# Verificar MySQL está corriendo
sudo systemctl status mysql
# Si no: sudo systemctl start mysql

# Verificar conexión
mysql -u mercadito -p -h localhost
# Ingresa la contraseña

# Revisar logs
tail /var/log/mysql/error.log
```

#### Problema: "Access Denied for user"
```
SOLUCIÓN:
# Verifica credenciales en database/conexion.php
# Deben coincidir con:
mysql -u mercadito -p'tu_contraseña'

# Si no funcionan, resets:
mysql -u root -p
GRANT ALL PRIVILEGES ON mercadito_flores.* TO 'mercadito'@'localhost' IDENTIFIED BY 'nueva_contraseña';
FLUSH PRIVILEGES;
EXIT;

# Actualiza database/conexion.php con nueva contraseña
```

### SECCIÓN 2: Errores de PHP

#### Problema: Página en blanco (White Screen of Death)
```
CAUSAS:
- Error fatal en PHP
- Memory limit excedido
- Timeout

SOLUCIÓN:
# Edita php.ini
sudo nano /etc/php/7.4/apache2/php.ini

# Aumenta limits:
memory_limit = 512M
max_execution_time = 300
max_input_time = 300

# Reinicia Apache
sudo systemctl restart apache2

# Revisa logs
tail /var/log/php-fpm.log
tail /var/log/apache2/error.log
```

#### Problema: "Headers already sent"
```
CAUSA: Output buffer enviado antes de enviar headers

SOLUCIÓN:
# En el PRIMER línea de archivos PHP que usan headers/session:
<?php
session_start();  // PRIMERA línea
// Resto del código
?>

# Nunca pongas nada antes de <?php
```

### SECCIÓN 3: Errores de Seguridad

#### Problema: SSL Certificate Error
```
SOLUCIÓN:
# Verifica certificado
sudo certbot certificates

# Si falta, crea nuevo:
sudo certbot --apache -d mercadito-flores.local

# Si está vencido, renueva:
sudo certbot renew
sudo systemctl restart apache2

# Verifica redirección HTTP → HTTPS en .htaccess
```

#### Problema: CORS Errors
```
ERROR: "No 'Access-Control-Allow-Origin' header"

SOLUCIÓN en api/config.php:
<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Max-Age: 3600');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}
?>
```

### SECCIÓN 4: Errores de Performance

#### Problema: "Sitio lento"
```
CHECKLIST:
1. Comprime imágenes
   - Use tinypng.com o similar
   - Tamaño máximo: 500KB por imagen

2. Habilita gzip en .htaccess:
   <IfModule mod_deflate.c>
     AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript
   </IfModule>

3. Habilita caché:
   <FilesMatch "\.(jpg|jpeg|png|gif|css|js)$">
       Header set Cache-Control "max-age=2592000, public"
   </FilesMatch>

4. Optimiza BD:
   OPTIMIZE TABLE usuarios;
   OPTIMIZE TABLE productos;
   ANALYZE TABLE ventas;

5. Revisa queries lentas:
   SET GLOBAL slow_query_log = 'ON';
   tail -f /var/log/mysql/slow.log
```

### SECCIÓN 5: Errores Mobile

#### Problema: "Zoom automático en inputs"
```
CAUSA: Font-size < 16px

SOLUCIÓN en CSS:
input, textarea, select {
    font-size: 16px; /* Mínimo 16px en iOS */
}

En HTML:
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
```

#### Problema: "Menú hamburguesa no funciona"
```
CHECKLIST:
1. Verifica que fab.js esté cargado
2. Revisa console por errores (F12)
3. Prueba en navegador diferente
4. Limpia caché (Ctrl+Shift+Delete)

SOLUCIÓN DEBUG:
// En browser console
console.log(document.getElementById('fabMenu'));
// Si retorna null, el elemento no existe
```

### SECCIÓN 6: Errores de Reportes

#### Problema: "Reportes no cargan datos"
```
CHECKLIST:
1. Verifica que las fechas sean correctas
   - Desde no puede ser > Hasta

2. Verifica que existan datos en ese rango
   SELECT COUNT(*) FROM ventas 
   WHERE fecha BETWEEN '2025-01-01' AND '2025-12-31';

3. Revisa la consola de API
   # Ver requests en Chrome DevTools → Network
   # Verifica que response sea 200

4. Limpia caché del navegador
   - Ctrl+Shift+Delete (Windows)
   - Cmd+Shift+Delete (Mac)
```

### SECCIÓN 7: Logs Importantes a Revisar

```bash
# Apache - Errors
tail -f /var/log/apache2/error.log

# Apache - Access (todas las requests)
tail -f /var/log/apache2/access.log

# PHP
tail -f /var/log/php-fpm.log

# MySQL
tail -f /var/log/mysql/error.log

# Sistema
tail -f /var/log/syslog

# Buscar errores específicos
grep -i "error\|fatal\|exception" /var/log/apache2/error.log
```

---

## 📚 REFERENCIAS

### Documentación Oficial
- [PHP Official Manual](https://www.php.net/manual/)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Apache HTTP Server Docs](https://httpd.apache.org/docs/)
- [Let's Encrypt](https://letsencrypt.org/docs/)

### Herramientas Útiles
- Chrome DevTools: F12
- Firefox Responsive Mode: Ctrl+Shift+M
- PhpStorm: IDE profesional
- DBeaver: Gestor de BD visual
- Postman: Testing de API

### Comandos Útiles
```bash
# Crear usuario MySQL
mysql -u root -p "CREATE USER 'usuario'@'localhost' IDENTIFIED BY 'password';"

# Exportar BD
mysqldump -u mercadito -p mercadito_flores > backup.sql

# Importar BD
mysql -u mercadito -p mercadito_flores < backup.sql

# Restart Apache
sudo systemctl restart apache2

# Restart MySQL
sudo systemctl restart mysql

# Ver procesos
ps aux | grep apache2
ps aux | grep mysql
```

---

**¿Problemas? Revisa esta sección y los logs del servidor.**

**✅ Manual completado - Enero 2026**
