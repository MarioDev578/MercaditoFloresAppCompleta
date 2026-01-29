# ⚡ QUICK START - MERCADITO FLORES VERSIÓN PRODUCCIÓN

**Duración**: 30-45 minutos  
**Requisitos**: Servidor Linux/Windows con Apache, PHP 8.1+, MySQL 5.7+

---

## 🚀 INICIO RÁPIDO (5 MINUTOS)

### Paso 1: Transferir Archivos
```bash
# En tu servidor
cd /var/www
sudo git clone <tu-repo-url> mercadito
sudo chown -R www-data:www-data mercadito
```

### Paso 2: Crear Base de Datos
```bash
# Conectar a MySQL
mysql -u root -p

# Ejecutar en MySQL
CREATE DATABASE mercadito_flores CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'mercadito_user'@'localhost' IDENTIFIED BY 'tu-password';
GRANT ALL PRIVILEGES ON mercadito_flores.* TO 'mercadito_user'@'localhost';
FLUSH PRIVILEGES;
```

### Paso 3: Crear .env
```bash
# En el servidor
sudo nano /var/www/mercadito/.env
```

Copiar:
```
DB_HOST=localhost
DB_USER=mercadito_user
DB_PASSWORD=tu-password
DB_NAME=mercadito_flores
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tudominio.com
TIMEZONE=America/Bogota
```

### Paso 4: Habilitar SSL
```bash
# Instalar Certbot (si no está)
sudo apt-get install -y certbot python3-certbot-apache

# Obtener certificado
sudo certbot certonly --apache -d tudominio.com -d www.tudominio.com
```

### Paso 5: Crear Virtual Host
```bash
sudo nano /etc/apache2/sites-available/mercadito.conf
```

Copiar el contenido de la sección 5.5 de GUIA_PRODUCCION.md

### Paso 6: Habilitar y Reiniciar
```bash
sudo a2ensite mercadito.conf
sudo apache2ctl configtest
sudo systemctl restart apache2
```

### ✅ ¡Listo!
Acceder a: https://tudominio.com

---

## 📱 VERSIÓN MÓVIL - YA INCLUIDA

El sistema es 100% responsive:
- ✅ Menú hamburguesa automático en móviles
- ✅ Layouts optimizados para pantallas pequeñas
- ✅ Botones touch-friendly (44px mínimo)
- ✅ Formularios en una columna
- ✅ Tablas convertidas a cards

**Para probar en desktop**:
```
F12 → Toggle Device Toolbar (Ctrl+Shift+M)
Seleccionar "iPhone 12" o "Galaxy S21"
```

---

## 🔒 SEGURIDAD ESENCIAL

### 1. Cambiar Contraseña Admin (CRÍTICO)
```php
// En index.php o login.php
$admin_password = password_hash('NUEVO-PASSWORD', PASSWORD_BCRYPT);
// Guardar en base de datos
```

### 2. Proteger Archivos Sensibles
```bash
# Ya está incluido en .htaccess
# Verifica que exista:
ls -la /var/www/mercadito/.htaccess
```

### 3. Habilitar HTTPS (CRÍTICO)
```bash
# Verificar que redirige HTTP a HTTPS
curl -I http://tudominio.com
# Debe retornar: 301 Moved Permanently
```

### 4. Configurar Firewall
```bash
# Abrir puertos necesarios
sudo ufw allow 22/tcp    # SSH
sudo ufw allow 80/tcp    # HTTP
sudo ufw allow 443/tcp   # HTTPS
```

---

## 📊 TESTING RÁPIDO

### Test 1: ¿Funciona HTTP básico?
```bash
curl -I https://tudominio.com
# Debe retornar: HTTP/1.1 200 OK
```

### Test 2: ¿Conecta a base de datos?
Navegar a: https://tudominio.com/database/test.php
(crear archivo para testing)

### Test 3: ¿Funciona el menú hamburguesa?
1. Abrir en móvil o DevTools
2. Click en ☰
3. Menú debe aparecer

### Test 4: ¿Puedes hacer login?
1. Usuario: admin
2. Contraseña: la que configuraste
3. Cambiar por defecto si es necesario

---

## 🔧 COMANDOS ÚTILES

```bash
# Ver logs de error
sudo tail -f /var/log/apache2/mercadito_error.log

# Ver logs de acceso
sudo tail -f /var/log/apache2/mercadito_access.log

# Reiniciar Apache
sudo systemctl restart apache2

# Reiniciar MySQL
sudo systemctl restart mysql

# Ver estado de servicios
sudo systemctl status apache2
sudo systemctl status mysql

# Cambiar permisos si hay problemas
sudo chown -R www-data:www-data /var/www/mercadito
sudo chmod -R 755 /var/www/mercadito

# Renovar certificado SSL
sudo certbot renew --force-renewal

# Backup rápido de base de datos
mysqldump -u mercadito_user -p mercadito_flores > backup.sql

# Restaurar backup
mysql -u mercadito_user -p mercadito_flores < backup.sql
```

---

## ⚠️ PROBLEMAS COMUNES

### "Error de conexión a base de datos"
```bash
# Verificar que MySQL está corriendo
sudo systemctl status mysql

# Verificar credenciales
mysql -u mercadito_user -p'tu-password' -e "USE mercadito_flores; SHOW TABLES;"
```

### "403 Forbidden"
```bash
# Problema de permisos
sudo chown -R www-data:www-data /var/www/mercadito
sudo chmod -R 755 /var/www/mercadito
```

### "500 Internal Server Error"
```bash
# Ver el error específico
sudo tail -50 /var/log/apache2/mercadito_error.log

# Verificar sintaxis PHP
php -l /var/www/mercadito/index.php
```

### "Certificado SSL inválido"
```bash
# Renovar certificado
sudo certbot renew --force-renewal

# Verificar fecha
openssl x509 -in /etc/letsencrypt/live/tudominio.com/fullchain.pem -noout -dates
```

---

## 📋 CHECKLIST POST-INSTALACIÓN

- [ ] Base de datos creada y conexión funcionando
- [ ] Archivo .env configurado con credenciales
- [ ] Certificado SSL instalado
- [ ] HTTPS activo (redirige desde HTTP)
- [ ] Permisos de archivos configurados (755)
- [ ] Propietario correcto (www-data:www-data)
- [ ] Login funciona
- [ ] Dashboard carga datos
- [ ] Menú hamburguesa funciona en móvil
- [ ] Botones y formularios se ven bien
- [ ] No hay errores en console del navegador
- [ ] Backup automático configurado

---

## 📚 DOCUMENTACIÓN COMPLETA

Para información más detallada, ver:

- **GUIA_PRODUCCION.md** - Instalación paso a paso en producción
- **GUIA_MOBILE.md** - Detalles sobre responsive design
- **README.md** - Descripción general del sistema

---

## 🆘 SOPORTE

Si algo no funciona:

1. **Revisa los logs**:
   ```bash
   sudo tail -f /var/log/apache2/mercadito_error.log
   ```

2. **Verifica la conectividad**:
   ```bash
   mysql -u mercadito_user -p mercadito_flores -e "SELECT 1;"
   ```

3. **Comprueba permisos**:
   ```bash
   ls -la /var/www/mercadito | head -20
   ```

4. **Consulta esta guía**:
   - Ver sección "Troubleshooting" en GUIA_PRODUCCION.md

---

**¡Sistema listo para producción!** 🎉

Próximos pasos recomendados:
1. Hacer backup regular de base de datos
2. Monitorear logs de error
3. Testear en dispositivos móviles reales
4. Capacitar al equipo en el uso
5. Configurar alertas de seguridad
