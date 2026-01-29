# VERIFICACION_SETUP.ps1
# Script para verificar la instalación de MercaditoFlores en XAMPP
# Uso: Ejecutar desde PowerShell (Abrir como Administrador)

Write-Host "╔════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║   VERIFICACIÓN - SISTEMA MERCADITO FLORES              ║" -ForegroundColor Cyan
Write-Host "║   MySQL Setup Checker v1.0                            ║" -ForegroundColor Cyan
Write-Host "╚════════════════════════════════════════════════════════╝" -ForegroundColor Cyan
Write-Host ""

# Función para mostrar resultado
function Show-Check {
    param(
        [string]$Item,
        [bool]$Status,
        [string]$Details = ""
    )
    
    if ($Status) {
        Write-Host "✓" -ForegroundColor Green -NoNewline
        Write-Host " $Item" -ForegroundColor Green
    } else {
        Write-Host "✗" -ForegroundColor Red -NoNewline
        Write-Host " $Item" -ForegroundColor Red
    }
    
    if ($Details) {
        Write-Host "  └─ $Details" -ForegroundColor Gray
    }
}

# 1. VERIFICAR XAMPP INSTALADO
Write-Host "1. VERIFICACIÓN DE XAMPP" -ForegroundColor Yellow
Write-Host "═══════════════════════════════════════════════════════" -ForegroundColor Yellow
Write-Host ""

$xamppPath = "C:\xampp"
$xamppExists = Test-Path $xamppPath
Show-Check "XAMPP instalado en C:\xampp" $xamppExists

if ($xamppExists) {
    $apacheExists = Test-Path "$xamppPath\apache"
    Show-Check "Apache instalado" $apacheExists
    
    $mysqlExists = Test-Path "$xamppPath\mysql"
    Show-Check "MySQL instalado" $mysqlExists
    
    $phpExists = Test-Path "$xamppPath\php"
    Show-Check "PHP instalado" $phpExists
} else {
    Write-Host "⚠ XAMPP no encontrado. Instálalo en C:\xampp" -ForegroundColor Yellow
}

Write-Host ""

# 2. VERIFICAR CARPETA DE PROYECTO
Write-Host "2. VERIFICACIÓN DE CARPETA DEL PROYECTO" -ForegroundColor Yellow
Write-Host "═══════════════════════════════════════════════════════" -ForegroundColor Yellow
Write-Host ""

$projectPath = "C:\xampp\htdocs\MercaditoFloresAppCompleta"
$projectExists = Test-Path $projectPath
Show-Check "Carpeta del proyecto en XAMPP" $projectExists

if ($projectExists) {
    $filesCheck = @{
        "index.php" = Test-Path "$projectPath\index.php"
        "index.html" = Test-Path "$projectPath\index.html"
        "database/conexion.php" = Test-Path "$projectPath\database\conexion.php"
        "backend/login.php" = Test-Path "$projectPath\backend\login.php"
        "api/productos.php" = Test-Path "$projectPath\api\productos.php"
    }
    
    foreach ($file in $filesCheck.GetEnumerator()) {
        Show-Check "Archivo: $($file.Key)" $file.Value
    }
} else {
    Write-Host "⚠ Carpeta no encontrada. Cópiala a C:\xampp\htdocs" -ForegroundColor Yellow
}

Write-Host ""

# 3. VERIFICAR ARCHIVOS SQL
Write-Host "3. VERIFICACIÓN DE ARCHIVOS SQL" -ForegroundColor Yellow
Write-Host "═══════════════════════════════════════════════════════" -ForegroundColor Yellow
Write-Host ""

$sqlFiles = @{
    "crear_tablas.sql" = "$projectPath\database\crear_tablas.sql"
    "insertar_datos.sql" = "$projectPath\database\insertar_datos.sql"
}

foreach ($file in $sqlFiles.GetEnumerator()) {
    $exists = Test-Path $file.Value
    Show-Check "SQL: $($file.Key)" $exists
    
    if ($exists) {
        $size = (Get-Item $file.Value).Length
        Write-Host "  └─ Tamaño: $size bytes" -ForegroundColor Gray
    }
}

Write-Host ""

# 4. VERIFICAR CONEXIÓN A MYSQL
Write-Host "4. VERIFICACIÓN DE MYSQL" -ForegroundColor Yellow
Write-Host "═══════════════════════════════════════════════════════" -ForegroundColor Yellow
Write-Host ""

try {
    # Intentar conectar a MySQL
    $mysqlExe = "C:\xampp\mysql\bin\mysql.exe"
    
    if (Test-Path $mysqlExe) {
        Show-Check "MySQL ejecutable encontrado" $true
        
        # Intentar conexión
        try {
            $output = & $mysqlExe -u root -e "SELECT 1" 2>&1
            if ($LASTEXITCODE -eq 0) {
                Show-Check "Conexión a MySQL" $true "Usuario: root"
            } else {
                Show-Check "Conexión a MySQL" $false "Error al conectar"
            }
        } catch {
            Show-Check "Conexión a MySQL" $false "MySQL podría no estar corriendo"
        }
    } else {
        Show-Check "MySQL ejecutable" $false
    }
} catch {
    Write-Host "⚠ No se pudo verificar MySQL" -ForegroundColor Yellow
}

Write-Host ""

# 5. VERIFICAR BASE DE DATOS
Write-Host "5. VERIFICACIÓN DE BASE DE DATOS" -ForegroundColor Yellow
Write-Host "═══════════════════════════════════════════════════════" -ForegroundColor Yellow
Write-Host ""

Write-Host "Para verificar la base de datos:" -ForegroundColor Cyan
Write-Host "  1. Abre http://localhost/phpmyadmin" -ForegroundColor Gray
Write-Host "  2. Verifica que exista 'MercaditoFloresDB'" -ForegroundColor Gray
Write-Host "  3. Verifica que existan las 9 tablas" -ForegroundColor Gray
Write-Host ""

# 6. VERIFICAR PERMISOS
Write-Host "6. VERIFICACIÓN DE PERMISOS" -ForegroundColor Yellow
Write-Host "═══════════════════════════════════════════════════════" -ForegroundColor Yellow
Write-Host ""

if ($projectExists) {
    $canWriteLogs = $true
    $logsFolder = "$projectPath\logs"
    
    try {
        if (-not (Test-Path $logsFolder)) {
            New-Item -ItemType Directory -Path $logsFolder -ErrorAction Stop | Out-Null
        }
        $testFile = "$logsFolder\test.txt"
        "test" | Out-File $testFile -ErrorAction Stop
        Remove-Item $testFile -ErrorAction Stop
    } catch {
        $canWriteLogs = $false
    }
    
    Show-Check "Permisos de escritura en carpeta" $canWriteLogs
}

Write-Host ""

# 7. PRUEBA DE CONECTIVIDAD
Write-Host "7. PRUEBA DE CONECTIVIDAD" -ForegroundColor Yellow
Write-Host "═══════════════════════════════════════════════════════" -ForegroundColor Yellow
Write-Host ""

Write-Host "Para probar la aplicación:" -ForegroundColor Cyan
Write-Host "  1. Asegúrate que Apache y MySQL están corriendo en XAMPP" -ForegroundColor Gray
Write-Host "  2. Abre: http://localhost/MercaditoFloresAppCompleta" -ForegroundColor Gray
Write-Host "  3. Intenta login con:" -ForegroundColor Gray
Write-Host "     Usuario: admin" -ForegroundColor Gray
Write-Host "     Contraseña: admin123" -ForegroundColor Gray
Write-Host ""

# RESUMEN FINAL
Write-Host "╔════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║              CHECKLIST FINAL                           ║" -ForegroundColor Cyan
Write-Host "╚════════════════════════════════════════════════════════╝" -ForegroundColor Cyan
Write-Host ""

Write-Host "Antes de comenzar, verifica:" -ForegroundColor Yellow
Write-Host "  ☐ XAMPP está instalado" -ForegroundColor White
Write-Host "  ☐ Apache está corriendo" -ForegroundColor White
Write-Host "  ☐ MySQL está corriendo" -ForegroundColor White
Write-Host "  ☐ Carpeta copiada a C:\xampp\htdocs" -ForegroundColor White
Write-Host "  ☐ Base de datos creada en MySQL" -ForegroundColor White
Write-Host "  ☐ crear_tablas.sql ejecutado" -ForegroundColor White
Write-Host "  ☐ insertar_datos.sql ejecutado" -ForegroundColor White
Write-Host ""

Write-Host "Pasos de instalación:" -ForegroundColor Yellow
Write-Host "  1. Lee: MIGRACION_MYSQL.md" -ForegroundColor White
Write-Host "  2. Crea la base de datos en PhpMyAdmin" -ForegroundColor White
Write-Host "  3. Ejecuta los SQL en PhpMyAdmin" -ForegroundColor White
Write-Host "  4. Accede a http://localhost/MercaditoFloresAppCompleta" -ForegroundColor White
Write-Host "  5. Login con admin/admin123" -ForegroundColor White
Write-Host ""

Write-Host "¿Necesitas ayuda?" -ForegroundColor Cyan
Write-Host "  • Lee: GUIA_MYSQLI.md - Para entender MySQLi" -ForegroundColor Gray
Write-Host "  • Lee: RESUMEN_MIGRACION.txt - Para saber qué cambió" -ForegroundColor Gray
Write-Host ""

Write-Host "¡Presiona cualquier tecla para cerrar..." -ForegroundColor Yellow
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
