# 🚀 GUÍA COMPLETA DE INSTALACIÓN A PRODUCCIÓN
## Sistema Mercadito Flores App

**Última actualización**: Diciembre 2024  
**Versión**: 1.0 - Producción  
**Tiempo estimado**: 2-3 horas

---

## 📋 TABLA DE CONTENIDOS

1. [Requisitos Previos](#requisitos-previos)
2. [Preparación del Servidor](#preparación-del-servidor)
3. [Instalación de Dependencias](#instalación-de-dependencias)
4. [Configuración de la Base de Datos](#configuración-de-la-base-de-datos)
5. [Deployment del Código](#deployment-del-código)
6. [Seguridad y Hardening](#seguridad-y-hardening)
7. [SSL y HTTPS](#ssl-y-https)
8. [Testing Pre-Producción](#testing-pre-producción)
9. [Monitoreo y Mantenimiento](#monitoreo-y-mantenimiento)
10. [Troubleshooting](#troubleshooting)

---

## 1. REQUISITOS PREVIOS

### Hardware Mínimo Recomendado
- **CPU**: 2 cores (4+ recomendado)
- **RAM**: 4GB (8GB+ recomendado)
- **Almacenamiento**: 50GB SSD
- **Ancho de banda**: 10Mbps

### Software Requerido
- **Servidor Web**: Apache 2.4+ o Nginx 1.18+
- **PHP**: 7.4 o 8.0+ (8.1+ recomendado)
- **MySQL/MariaDB**: 5.7+ o 8.0+
- **Certificado SSL**: Mínimo TLS 1.2
- **Opcional**: Node.js para tareas adicionales

### Acceso Requerido
- Acceso SSH o RDP al servidor
- Acceso administrativo (sudo/root)
- Acceso a panel de control de dominio
- Acceso a panel hosting/VPS

---

## 2. PREPARACIÓN DEL SERVIDOR

### Paso 2.1: Actualizar Sistema Operativo

**En Linux (Ubuntu/Debian)**:
```bash
sudo apt-get update
sudo apt-get upgrade -y
sudo apt-get install -y curl wget git unzip nano
```

**En Windows Server**:
```powershell
# Asegurarse de tener las últimas actualizaciones de Windows
powershell -Command "Install-WindowsUpdate -AcceptAll"
```

### Paso 2.2: Crear Usuario Dedicado para la Aplicación

**En Linux**:
```bash
# Crear usuario sin shell
sudo useradd -r -s /bin/false www-mercadito

# Crear directorio home
sudo mkdir -p /var/www/mercadito
sudo chown www-mercadito:www-mercadito /var/www/mercadito
sudo chmod 755 /var/www/mercadito
```

**En Windows**:
```powershell
# Crear cuenta local para el servicio
$Password = ConvertTo-SecureString "PasswordSeguro123!" -AsPlainText -Force
New-LocalUser -Name "mercadito-svc" -Password $Password -FullName "Mercadito Service" -Description "User for Mercadito Flores App"
```

### Paso 2.3: Configurar Firewall

**En Linux**:
```bash
# Habilitar firewall
sudo ufw enable

# Abrir puertos necesarios
sudo ufw allow 22/tcp      # SSH
sudo ufw allow 80/tcp      # HTTP
sudo ufw allow 443/tcp     # HTTPS
sudo ufw allow 3306/tcp    # MySQL (solo si está en otra máquina)

# Verificar reglas
sudo ufw status
```

**En Windows**:
```powershell
# Abrir puertos en Windows Firewall
New-NetFirewallRule -DisplayName "HTTP" -Direction Inbound -Action Allow -Protocol TCP -LocalPort 80
New-NetFirewallRule -DisplayName "HTTPS" -Direction Inbound -Action Allow -Protocol TCP -LocalPort 443
New-NetFirewallRule -DisplayName "MySQL" -Direction Inbound -Action Allow -Protocol TCP -LocalPort 3306
```

---

## 3. INSTALACIÓN DE DEPENDENCIAS

### Paso 3.1: Instalar Apache (Linux)

```bash
# Instalar Apache
sudo apt-get install -y apache2

# Habilitar módulos necesarios
sudo a2enmod rewrite
sudo a2enmod ssl
sudo a2enmod headers
sudo a2enmod deflate
sudo a2enmod expires

# Iniciar servicio
sudo systemctl start apache2
sudo systemctl enable apache2

# Verificar estado
sudo systemctl status apache2
```

### Paso 3.2: Instalar PHP

**Linux**:
```bash
# Agregar repositorio PHP (si es necesario)
sudo add-apt-repository ppa:ondrej/php -y
sudo apt-get update

# Instalar PHP 8.1 con extensiones requeridas
sudo apt-get install -y php8.1 \
    php8.1-cli \
    php8.1-common \
    php8.1-curl \
    php8.1-gd \
    php8.1-intl \
    php8.1-json \
    php8.1-mbstring \
    php8.1-mysql \
    php8.1-xml \
    php8.1-zip \
    php8.1-opcache \
    libapache2-mod-php8.1

# Reiniciar Apache
sudo systemctl restart apache2

# Verificar instalación
php -v
```

**Windows**:
Usar XAMPP completo o descargar PHP desde:
- https://windows.php.net/download/

### Paso 3.3: Instalar MySQL/MariaDB

**Linux**:
```bash
# Instalar MySQL Server
sudo apt-get install -y mysql-server

# Ejecutar script de seguridad
sudo mysql_secure_installation

# Iniciar servicio
sudo systemctl start mysql
sudo systemctl enable mysql
```

**Windows**:
- Si usas XAMPP, MySQL está incluido
- O descargar desde: https://dev.mysql.com/downloads/mysql/

### Paso 3.4: Instalar Herramientas Adicionales

```bash
# Linux
sudo apt-get install -y git composer imagemagick

# Verificar instalaciones
git --version
composer --version
php -m | grep mysql
```

---

## 4. CONFIGURACIÓN DE LA BASE DE DATOS

### Paso 4.1: Crear Base de Datos

```sql
-- Conectar a MySQL
mysql -u root -p

-- Crear base de datos
CREATE DATABASE mercadito_flores 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Crear usuario específico
CREATE USER 'mercadito_user'@'localhost' 
IDENTIFIED BY 'PasswordSeguro123!';

-- Otorgar permisos
GRANT ALL PRIVILEGES ON mercadito_flores.* 
TO 'mercadito_user'@'localhost';

-- Recargar permisos
FLUSH PRIVILEGES;

-- Verificar
SHOW GRANTS FOR 'mercadito_user'@'localhost';
```

### Paso 4.2: Importar Estructura de Base de Datos

```bash
# Conectar y crear tablas
mysql -u mercadito_user -p mercadito_flores < database/estructura.sql
```

**Si no tienes archivo de estructura**, crear con este SQL:

```sql
-- Tabla Usuarios
CREATE TABLE Usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'vendedor', 'gerente') DEFAULT 'vendedor',
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_usuario (nombre_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla Categorías
CREATE TABLE Categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre_categoria VARCHAR(100) UNIQUE NOT NULL,
    descripcion TEXT,
    activa BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_nombre (nombre_categoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla Productos
CREATE TABLE Productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre_producto VARCHAR(150) NOT NULL,
    codigo_barras VARCHAR(50) UNIQUE,
    id_categoria INT NOT NULL,
    precio_costo DECIMAL(10, 2),
    precio_venta DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_categoria) REFERENCES Categorias(id_categoria),
    INDEX idx_codigo (codigo_barras),
    INDEX idx_nombre (nombre_producto),
    INDEX idx_stock (stock)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla Clientes
CREATE TABLE Clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre_cliente VARCHAR(150) NOT NULL,
    numero_documento VARCHAR(20) UNIQUE,
    telefono VARCHAR(20),
    email VARCHAR(100),
    direccion TEXT,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_documento (numero_documento),
    INDEX idx_nombre (nombre_cliente)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla Ventas
CREATE TABLE Ventas (
    id_venta INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_usuario INT NOT NULL,
    tipo_pago ENUM('contado', 'credito') DEFAULT 'contado',
    monto_total DECIMAL(10, 2) NOT NULL,
    fecha_venta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('completada', 'cancelada') DEFAULT 'completada',
    FOREIGN KEY (id_cliente) REFERENCES Clientes(id_cliente),
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id_usuario),
    INDEX idx_fecha (fecha_venta),
    INDEX idx_cliente (id_cliente)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla Detalles Venta
CREATE TABLE DetallesVenta (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_venta INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_venta) REFERENCES Ventas(id_venta),
    FOREIGN KEY (id_producto) REFERENCES Productos(id_producto),
    INDEX idx_venta (id_venta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla Créditos
CREATE TABLE Creditos (
    id_credito INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_venta INT NOT NULL,
    monto_total DECIMAL(10, 2) NOT NULL,
    monto_pagado DECIMAL(10, 2) DEFAULT 0,
    estado ENUM('pendiente', 'pagado', 'vencido') DEFAULT 'pendiente',
    fecha_vencimiento DATE NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cliente) REFERENCES Clientes(id_cliente),
    FOREIGN KEY (id_venta) REFERENCES Ventas(id_venta),
    INDEX idx_estado (estado),
    INDEX idx_cliente (id_cliente)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Paso 4.3: Crear Backup Automático

**Linux**:
```bash
# Crear script de backup
sudo nano /usr/local/bin/backup-mercadito.sh

#!/bin/bash
BACKUP_DIR="/backups/mercadito"
DATE=$(date +%Y%m%d_%H%M%S)
mkdir -p $BACKUP_DIR

# Backup de base de datos
mysqldump -u mercadito_user -p'PasswordSeguro123!' mercadito_flores > $BACKUP_DIR/db_$DATE.sql

# Backup de archivos
tar -czf $BACKUP_DIR/app_$DATE.tar.gz /var/www/mercadito

# Mantener solo los últimos 30 días
find $BACKUP_DIR -name "db_*.sql" -mtime +30 -delete
find $BACKUP_DIR -name "app_*.tar.gz" -mtime +30 -delete

echo "Backup completado: $DATE" >> /var/log/mercadito-backup.log

# Dar permisos de ejecución
sudo chmod +x /usr/local/bin/backup-mercadito.sh

# Agregar a cron para ejecutar diariamente a las 2 AM
sudo crontab -e
# Agregar esta línea:
# 0 2 * * * /usr/local/bin/backup-mercadito.sh
```

---

## 5. DEPLOYMENT DEL CÓDIGO

### Paso 5.1: Transferir Archivos al Servidor

**Opción 1 - Git (Recomendado)**:
```bash
cd /var/www
sudo git clone https://turepositorio.git mercadito
sudo chown -R www-data:www-data mercadito
```

**Opción 2 - SCP/SFTP**:
```bash
# Desde tu máquina local
scp -r ./MercaditoFloresAppCompleta/* usuario@servidor:/var/www/mercadito/
```

**Opción 3 - ZIP**:
```bash
# En el servidor
cd /var/www
unzip mercadito.zip
sudo chown -R www-data:www-data mercadito
```

### Paso 5.2: Crear Archivo de Configuración

```bash
# Crear archivo .env
sudo nano /var/www/mercadito/.env
```

Contenido del `.env`:
```
# Configuración de Base de Datos
DB_HOST=localhost
DB_USER=mercadito_user
DB_PASSWORD=PasswordSeguro123!
DB_NAME=mercadito_flores

# Configuración de Aplicación
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tudominio.com

# Configuración de Email (opcional)
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USER=tu-email@gmail.com
MAIL_PASSWORD=tu-app-password

# Timezone
TIMEZONE=America/Bogota
```

### Paso 5.3: Crear Archivo de Conexión Seguro

```bash
sudo nano /var/www/mercadito/database/conexion.php
```

Contenido seguro:
```php
<?php
// Cargar configuración desde .env
$env_file = __DIR__ . '/../.env';
$env_vars = [];

if (file_exists($env_file)) {
    $lines = file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            [$key, $value] = explode('=', $line, 2);
            $env_vars[trim($key)] = trim($value);
        }
    }
}

// Configuración de conexión
$host = $env_vars['DB_HOST'] ?? 'localhost';
$usuario = $env_vars['DB_USER'] ?? '';
$password = $env_vars['DB_PASSWORD'] ?? '';
$base_datos = $env_vars['DB_NAME'] ?? '';

// Crear conexión
$conn = new mysqli($host, $usuario, $password, $base_datos);

// Verificar conexión
if ($conn->connect_error) {
    error_log("Error de conexión: " . $conn->connect_error);
    die("Error de conexión a la base de datos");
}

// Configurar charset
$conn->set_charset("utf8mb4");

// Modo producción
if ($env_vars['APP_ENV'] === 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
}

// Timezone
date_default_timezone_set($env_vars['TIMEZONE'] ?? 'UTC');

?>
```

### Paso 5.4: Configurar Permisos

```bash
# Configurar permisos correctos
cd /var/www/mercadito

# Directorios: 755 (rwxr-xr-x)
sudo find . -type d -exec chmod 755 {} \;

# Archivos: 644 (rw-r--r--)
sudo find . -type f -exec chmod 644 {} \;

# Directorios de escritura: 775
sudo chmod 775 database/
sudo chmod 775 logs/ (si existe)

# Propietario correcto
sudo chown -R www-data:www-data /var/www/mercadito
```

### Paso 5.5: Configurar Virtual Host en Apache

```bash
sudo nano /etc/apache2/sites-available/mercadito.conf
```

Contenido:
```apache
<VirtualHost *:80>
    ServerName tudominio.com
    ServerAlias www.tudominio.com
    ServerAdmin admin@tudominio.com

    DocumentRoot /var/www/mercadito

    <Directory /var/www/mercadito>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted

        <IfModule mod_rewrite.c>
            RewriteEngine On
            RewriteBase /
            RewriteCond %{REQUEST_FILENAME} !-f
            RewriteCond %{REQUEST_FILENAME} !-d
            RewriteRule ^(.*)$ index.php?/$1 [QSA,L]
        </IfModule>
    </Directory>

    # Logs
    ErrorLog ${APACHE_LOG_DIR}/mercadito_error.log
    CustomLog ${APACHE_LOG_DIR}/mercadito_access.log combined

    # Comprensión GZIP
    <IfModule mod_deflate.c>
        AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript
    </IfModule>

    # Cache
    <IfModule mod_expires.c>
        ExpiresActive On
        ExpiresByType image/jpeg "access plus 30 days"
        ExpiresByType image/gif "access plus 30 days"
        ExpiresByType image/png "access plus 30 days"
        ExpiresByType text/css "access plus 7 days"
        ExpiresByType application/javascript "access plus 7 days"
    </IfModule>

    # Redirigir HTTP a HTTPS
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</VirtualHost>
```

### Paso 5.6: Habilitar Virtual Host

```bash
sudo a2ensite mercadito.conf
sudo a2dissite 000-default.conf
sudo apache2ctl configtest
sudo systemctl restart apache2
```

---

## 6. SEGURIDAD Y HARDENING

### Paso 6.1: Proteger Archivos Sensibles

```bash
# Crear .htaccess para proteger archivos
sudo nano /var/www/mercadito/.htaccess
```

Contenido:
```apache
# Proteger archivos .env
<FilesMatch "^\.env">
    Deny from all
</FilesMatch>

# Proteger archivos .git
<FilesMatch "\.git">
    Deny from all
</FilesMatch>

# Proteger archivos PHP en ciertos directorios
<Directory "/var/www/mercadito/assets">
    php_flag engine off
</Directory>

# Prevenir acceso a directorios vacíos
Options -Indexes

# Seguridad de headers
Header set X-Content-Type-Options "nosniff"
Header set X-Frame-Options "SAMEORIGIN"
Header set X-XSS-Protection "1; mode=block"
Header set Referrer-Policy "strict-origin-when-cross-origin"
```

### Paso 6.2: Configurar PHP de Forma Segura

```bash
sudo nano /etc/php/8.1/apache2/php.ini
```

Cambios importantes:
```ini
; Desactivar funciones peligrosas
disable_functions = exec,passthru,shell_exec,system,proc_open,popen,curl_exec,curl_multi_exec,parse_ini_file,show_source

; Seguridad de sesión
session.cookie_httponly = On
session.cookie_secure = On
session.cookie_samesite = Strict

; Límites
post_max_size = 50M
upload_max_filesize = 50M
max_execution_time = 300
memory_limit = 256M

; Mostrar errores solo en logs
display_errors = Off
log_errors = On
error_log = /var/log/php_error.log

; Ocultar versión de PHP
expose_php = Off
```

### Paso 6.3: Crear Script de Validación de Entrada

```bash
nano /var/www/mercadito/includes/security.php
```

Contenido:
```php
<?php
// Función para sanitizar input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Función para validar email
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Función para validar número
function validate_number($num) {
    return is_numeric($num) && $num >= 0;
}

// Prevención de CSRF
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return hash_equals($_SESSION['csrf_token'] ?? '', $token ?? '');
}

// Rate limiting
function check_rate_limit($identifier, $limit = 10, $window = 60) {
    $key = "rate_limit_" . md5($identifier);
    $attempts = apcu_fetch($key) ?? 0;
    
    if ($attempts >= $limit) {
        http_response_code(429);
        die("Demasiados intentos. Intenta más tarde.");
    }
    
    apcu_store($key, $attempts + 1, $window);
}

// Validar referer
function validate_referer($expected_host = null) {
    $host = parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_HOST);
    $expected_host = $expected_host ?? $_SERVER['HTTP_HOST'];
    
    return $host === $expected_host;
}

?>
```

### Paso 6.4: Configurar Logging

```bash
sudo mkdir -p /var/log/mercadito
sudo chown www-data:www-data /var/log/mercadito
sudo chmod 755 /var/log/mercadito

# Crear archivo de configuración de logging
sudo nano /var/www/mercadito/includes/logger.php
```

---

## 7. SSL Y HTTPS

### Paso 7.1: Obtener Certificado SSL (Let's Encrypt)

```bash
# Instalar Certbot
sudo apt-get install -y certbot python3-certbot-apache

# Obtener certificado
sudo certbot certonly --apache -d tudominio.com -d www.tudominio.com

# Verificar certificado
sudo certbot certificates

# Renovación automática (instalado por defecto)
sudo systemctl status certbot.timer
```

### Paso 7.2: Actualizar Configuración Apache

```bash
sudo nano /etc/apache2/sites-available/mercadito-ssl.conf
```

Contenido:
```apache
<VirtualHost *:443>
    ServerName tudominio.com
    ServerAlias www.tudominio.com
    ServerAdmin admin@tudominio.com

    DocumentRoot /var/www/mercadito

    # Certificado SSL
    SSLEngine on
    SSLCertificateFile /etc/letsencrypt/live/tudominio.com/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/tudominio.com/privkey.pem
    SSLCertificateChainFile /etc/letsencrypt/live/tudominio.com/chain.pem

    # Configuración SSL mejorada
    SSLProtocol -all +TLSv1.2 +TLSv1.3
    SSLCipherSuite HIGH:!aNULL:!MD5
    SSLPreferServerCipherSuites on

    # Headers de seguridad
    Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
    Header always set Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'"
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-Frame-Options "SAMEORIGIN"

    # Resto de configuración igual a HTTP
    <Directory /var/www/mercadito>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/mercadito_ssl_error.log
    CustomLog ${APACHE_LOG_DIR}/mercadito_ssl_access.log combined
</VirtualHost>
```

### Paso 7.3: Habilitar SSL

```bash
sudo a2enmod ssl
sudo a2ensite mercadito-ssl.conf
sudo apache2ctl configtest
sudo systemctl restart apache2
```

---

## 8. TESTING PRE-PRODUCCIÓN

### Paso 8.1: Verificar Conectividad

```bash
# Verificar sitio web
curl -I https://tudominio.com

# Verificar base de datos
mysql -h localhost -u mercadito_user -p -e "SELECT 1;"

# Verificar logs
sudo tail -f /var/log/apache2/mercadito_error.log
```

### Paso 8.2: Testing de Funcionalidades

```bash
# Crear archivo de testing
nano /var/www/mercadito/test_production.php
```

Contenido:
```php
<?php
header('Content-Type: application/json');

$tests = [
    'php_version' => phpversion(),
    'php_extensions' => [
        'mysqli' => extension_loaded('mysqli'),
        'json' => extension_loaded('json'),
        'curl' => extension_loaded('curl'),
        'gd' => extension_loaded('gd'),
    ],
    'database' => test_database(),
    'file_permissions' => check_permissions(),
    'ssl' => $_SERVER['HTTPS'] === 'on',
];

function test_database() {
    try {
        $conn = new mysqli('localhost', 'mercadito_user', 'PasswordSeguro123!', 'mercadito_flores');
        if ($conn->connect_error) throw new Exception($conn->connect_error);
        return 'OK';
    } catch (Exception $e) {
        return 'ERROR: ' . $e->getMessage();
    }
}

function check_permissions() {
    $dirs = [
        '/var/www/mercadito/database',
        '/var/www/mercadito/logs',
    ];
    
    $results = [];
    foreach ($dirs as $dir) {
        $results[$dir] = is_writable($dir) ? 'OK' : 'NO WRITABLE';
    }
    return $results;
}

echo json_encode($tests, JSON_PRETTY_PRINT);
?>
```

Acceder a: `https://tudominio.com/test_production.php`

### Paso 8.3: Testing de Seguridad

```bash
# Verificar SSL/TLS
nmap --script ssl-enum-ciphers -p 443 tudominio.com

# Verificar headers de seguridad
curl -I https://tudominio.com | grep -i "strict\|security\|x-"

# Verificar archivos sensibles protegidos
curl https://tudominio.com/.env -I  # Debe retornar 403
curl https://tudominio.com/.git -I  # Debe retornar 403
```

### Paso 8.4: Load Testing

```bash
# Instalar Apache Bench
sudo apt-get install -y apache2-utils

# Realizar test de carga
ab -n 1000 -c 10 https://tudominio.com/
```

---

## 9. MONITOREO Y MANTENIMIENTO

### Paso 9.1: Configurar Monitoreo de Logs

```bash
# Instalar Logwatch
sudo apt-get install -y logwatch

# Configurar envío diario de logs
sudo nano /etc/logwatch/conf/logwatch.conf
```

Cambios:
```
Output = mail
Format = html
MailTo = admin@tudominio.com
Detail = High
```

### Paso 9.2: Monitoreo de Recursos

```bash
# Instalar Netdata (monitor en tiempo real)
wget -O /tmp/netdata-kickstart.sh https://get.netdata.cloud/kickstart.sh
sh /tmp/netdata-kickstart.sh --stable-channel --disable-telemetry

# Acceder a: http://localhost:19999
```

### Paso 9.3: Crear Script de Health Check

```bash
nano /usr/local/bin/mercadito-healthcheck.sh
```

Contenido:
```bash
#!/bin/bash

# Variables
DOMAIN="tudominio.com"
EMAIL="admin@tudominio.com"
LOGFILE="/var/log/mercadito-healthcheck.log"

# Función de alerta
send_alert() {
    echo "[$(date)] ERROR: $1" >> $LOGFILE
    echo "Alert: $1" | mail -s "Mercadito Alert" $EMAIL
}

# Verificar servicio HTTP
if ! curl -s -f https://$DOMAIN > /dev/null; then
    send_alert "Website no responde"
fi

# Verificar base de datos
if ! mysql -u mercadito_user -p'PasswordSeguro123!' -e "SELECT 1" > /dev/null 2>&1; then
    send_alert "Base de datos no responde"
fi

# Verificar espacio en disco
DISK_USAGE=$(df / | awk 'NR==2 {print int($5)}')
if [ $DISK_USAGE -gt 90 ]; then
    send_alert "Uso de disco: ${DISK_USAGE}%"
fi

# Verificar memoria
MEM_USAGE=$(free | awk 'NR==2 {print int($3/$2 * 100)}')
if [ $MEM_USAGE -gt 90 ]; then
    send_alert "Uso de memoria: ${MEM_USAGE}%"
fi

echo "[$(date)] Health check completado" >> $LOGFILE
```

Dar permisos y agregar a cron:
```bash
sudo chmod +x /usr/local/bin/mercadito-healthcheck.sh
sudo crontab -e
# Agregar: */5 * * * * /usr/local/bin/mercadito-healthcheck.sh
```

### Paso 9.4: Actualización Regular de Dependencias

```bash
# Crear script de actualización
nano /usr/local/bin/mercadito-update.sh
```

Contenido:
```bash
#!/bin/bash

echo "[$(date)] Iniciando actualización de sistema..."

# Actualizar repositorios
apt-get update

# Actualizar paquetes críticos
apt-get install --only-upgrade -y \
    php8.1 \
    apache2 \
    mysql-server \
    openssl \
    curl

# Renovar certificados SSL
certbot renew --quiet

echo "[$(date)] Actualización completada" >> /var/log/mercadito-update.log
```

Agendar para ejecutarse mensualmente:
```bash
sudo chmod +x /usr/local/bin/mercadito-update.sh
# En crontab: 0 3 1 * * /usr/local/bin/mercadito-update.sh
```

### Paso 9.5: Monitoreo de Rendimiento

```bash
# Ver logs de acceso en tiempo real
sudo tail -f /var/log/apache2/mercadito_access.log

# Análisis de errores
sudo grep -c "ERROR" /var/log/apache2/mercadito_error.log

# Estadísticas de bandancho
sudo vhost-traffic-status
```

---

## 10. TROUBLESHOOTING

### Error: "Error de conexión a base de datos"

```bash
# Verificar si MySQL está corriendo
sudo systemctl status mysql

# Iniciar MySQL si está parado
sudo systemctl start mysql

# Verificar credenciales
mysql -u mercadito_user -p'PasswordSeguro123!' -e "USE mercadito_flores; SHOW TABLES;"
```

### Error: "Permission denied"

```bash
# Verificar permisos de directorios
ls -la /var/www/mercadito

# Corregir permisos
sudo chown -R www-data:www-data /var/www/mercadito
sudo find /var/www/mercadito -type d -exec chmod 755 {} \;
sudo find /var/www/mercadito -type f -exec chmod 644 {} \;
```

### Error: "500 Internal Server Error"

```bash
# Revisar log de errores
sudo tail -50 /var/log/apache2/mercadito_error.log

# Verificar sintaxis PHP
php -l /var/www/mercadito/index.php
```

### Error: "SSL certificate problem"

```bash
# Renovar certificado
sudo certbot renew --force-renewal

# Verificar fechas de certificado
openssl x509 -in /etc/letsencrypt/live/tudominio.com/fullchain.pem -noout -dates
```

### Bajo Rendimiento

```bash
# Verificar uso de CPU
top -b -n 1 | head -20

# Verificar conexiones MySQL
mysql -e "SHOW PROCESSLIST;"

# Optimizar tablas
mysql -u mercadito_user -p'PasswordSeguro123!' -e "OPTIMIZE TABLE mercadito_flores.*;"
```

---

## LISTA DE VERIFICACIÓN FINAL

Antes de dar por completada la instalación a producción:

- [ ] ✅ Servidor web instalado y corriendo
- [ ] ✅ PHP 8.1+ instalado con extensiones requeridas
- [ ] ✅ MySQL/MariaDB instalado con base de datos creada
- [ ] ✅ Código transferido y permisos configurados
- [ ] ✅ Archivo .env creado con credenciales seguras
- [ ] ✅ Virtual host Apache configurado
- [ ] ✅ Certificado SSL instalado (Let's Encrypt)
- [ ] ✅ HTTPS funcionando y redireccionando desde HTTP
- [ ] ✅ Firewall configurado correctamente
- [ ] ✅ Backups automáticos configurados
- [ ] ✅ Logs centralizados habilitados
- [ ] ✅ Health checks programados
- [ ] ✅ Monitoreo de recursos activo
- [ ] ✅ Testing de seguridad completado
- [ ] ✅ Testing de funcionalidades completado
- [ ] ✅ Usuario administrador creado
- [ ] ✅ Documentación de acceso guardada en lugar seguro
- [ ] ✅ Equipo entrenado en procedimientos de mantenimiento

---

## SOPORTE Y CONTACTO

**Para dudas o problemas durante la instalación:**

1. Revisar los logs de error específicos
2. Consultar la sección de Troubleshooting
3. Verificar permisos y credenciales
4. Reintentar los pasos en orden

**Documentación oficial:**
- Apache: https://httpd.apache.org/docs/
- PHP: https://www.php.net/manual/
- MySQL: https://dev.mysql.com/doc/
- Let's Encrypt: https://letsencrypt.org/docs/

---

**Última actualización**: Diciembre 2024  
**Versión**: 1.0 - Producción
