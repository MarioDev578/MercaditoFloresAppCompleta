# 🔍 SCRIPT DE VERIFICACIÓN - MERCADITO FLORES (Windows PowerShell)
# Este script verifica que todos los archivos y configuraciones estén correctos
# Uso: powershell -ExecutionPolicy Bypass -File verificar_sistema.ps1

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "🔍 VERIFICACIÓN DEL SISTEMA MERCADITO FLORES" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

# Contadores
$PASSED = 0
$FAILED = 0
$WARNINGS = 0

# Función para verificar archivo/directorio
function Check-Item {
    param([string]$Path, [string]$Description)
    
    if (Test-Path $Path) {
        Write-Host "✅ $Description" -ForegroundColor Green
        $script:PASSED++
    } else {
        Write-Host "❌ $Description" -ForegroundColor Red
        $script:FAILED++
    }
}

function Check-Content {
    param([string]$FilePath, [string]$Pattern, [string]$Description)
    
    if (Test-Path $FilePath) {
        $content = Get-Content $FilePath -Raw
        if ($content -match $Pattern) {
            Write-Host "✅ $Description" -ForegroundColor Green
            $script:PASSED++
        } else {
            Write-Host "❌ $Description" -ForegroundColor Red
            $script:FAILED++
        }
    } else {
        Write-Host "❌ $Description (archivo no encontrado)" -ForegroundColor Red
        $script:FAILED++
    }
}

function Write-Warning-Message {
    param([string]$Message)
    Write-Host "⚠️  $Message" -ForegroundColor Yellow
    $script:WARNINGS++
}

# ==========================================
Write-Host "📁 VERIFICANDO ESTRUCTURA DE ARCHIVOS..." -ForegroundColor Cyan
Write-Host ""

# Verificar directorios principales
Check-Item -Path "./api" -Description "Directorio /api existe"
Check-Item -Path "./assets" -Description "Directorio /assets existe"
Check-Item -Path "./pages" -Description "Directorio /pages existe"
Check-Item -Path "./database" -Description "Directorio /database existe"

# ==========================================
Write-Host ""
Write-Host "📄 VERIFICANDO ARCHIVOS DE DOCUMENTACIÓN..." -ForegroundColor Cyan
Write-Host ""

# Verificar documentación
Check-Item -Path "./GUIA_PRODUCCION.md" -Description "GUIA_PRODUCCION.md existe"
Check-Item -Path "./GUIA_MOBILE.md" -Description "GUIA_MOBILE.md existe"
Check-Item -Path "./QUICK_START_PRODUCCION.md" -Description "QUICK_START_PRODUCCION.md existe"
Check-Item -Path "./RESUMEN_FINAL.md" -Description "RESUMEN_FINAL.md existe"
Check-Item -Path "./DOCUMENTACION_INDICE.md" -Description "DOCUMENTACION_INDICE.md existe"

# ==========================================
Write-Host ""
Write-Host "📝 VERIFICANDO ARCHIVOS PRINCIPALES..." -ForegroundColor Cyan
Write-Host ""

# Verificar archivos PHP
Check-Item -Path "./database/conexion.php" -Description "database/conexion.php existe"
Check-Item -Path "./api/ventas.php" -Description "api/ventas.php existe"
Check-Item -Path "./api/productos.php" -Description "api/productos.php existe"

# Verificar páginas HTML
Check-Item -Path "./pages/dashboard.html" -Description "pages/dashboard.html existe"
Check-Item -Path "./pages/productos.html" -Description "pages/productos.html existe"
Check-Item -Path "./pages/ventas.html" -Description "pages/ventas.html existe"

# Verificar CSS
Check-Item -Path "./assets/css/main.css" -Description "assets/css/main.css existe"

# Verificar JavaScript
Check-Item -Path "./assets/js/ui-effects.js" -Description "assets/js/ui-effects.js existe"

# ==========================================
Write-Host ""
Write-Host "🔧 VERIFICANDO CONFIGURACIÓN DE ARCHIVOS..." -ForegroundColor Cyan
Write-Host ""

# Verificar viewport meta tag
Check-Content -FilePath "./pages/dashboard.html" -Pattern "viewport" -Description "Viewport meta tag configurado en dashboard.html"

# Verificar hamburguesa menu
Check-Content -FilePath "./pages/dashboard.html" -Pattern "hamburgerBtn" -Description "Menú hamburguesa configurado en dashboard.html"

# Verificar ui-effects.js link
Check-Content -FilePath "./pages/dashboard.html" -Pattern "ui-effects\.js" -Description "ui-effects.js linked en dashboard.html"

# Verificar media queries en CSS
Check-Content -FilePath "./assets/css/main.css" -Pattern "@media.*max-width" -Description "Media queries configuradas en main.css"

# ==========================================
Write-Host ""
Write-Host "📱 VERIFICANDO RESPONSIVE DESIGN..." -ForegroundColor Cyan
Write-Host ""

# Verificar breakpoints en CSS
Check-Content -FilePath "./assets/css/main.css" -Pattern "@media \(max-width: 480px\)" -Description "Breakpoint mobile (480px) configurado"
Check-Content -FilePath "./assets/css/main.css" -Pattern "@media \(max-width: 768px\)" -Description "Breakpoint tablet (768px) configurado"
Check-Content -FilePath "./assets/css/main.css" -Pattern "@media \(max-width: 1024px\)" -Description "Breakpoint gran tablet (1024px) configurado"

# ==========================================
Write-Host ""
Write-Host "🔐 VERIFICANDO SEGURIDAD..." -ForegroundColor Cyan
Write-Host ""

# Verificar .env
if (Test-Path "./.env") {
    Write-Host "✅ .env existe" -ForegroundColor Green
    $script:PASSED++
    
    $env_content = Get-Content "./.env" -Raw
    if ($env_content -match "DB_PASSWORD") {
        Write-Host "✅ Credenciales en .env detectadas" -ForegroundColor Green
        $script:PASSED++
    }
} else {
    Write-Warning-Message ".env NO existe (verificar si está en .gitignore)"
}

# Verificar .htaccess
if (Test-Path "./.htaccess") {
    Write-Host "✅ .htaccess existe" -ForegroundColor Green
    $script:PASSED++
} else {
    Write-Warning-Message ".htaccess NO existe (recomendado para seguridad)"
}

# Verificar que conexion.php use prepared statements
Check-Content -FilePath "./database/conexion.php" -Pattern "(prepared|bind_param|prepare)" -Description "Prepared statements detectados en conexion.php"

# ==========================================
Write-Host ""
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host "📊 RESUMEN DE VERIFICACIÓN" -ForegroundColor Cyan
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "✅ Verificaciones PASADAS: $PASSED" -ForegroundColor Green
Write-Host "❌ Verificaciones FALLIDAS: $FAILED" -ForegroundColor Red
Write-Host "⚠️  ADVERTENCIAS: $WARNINGS" -ForegroundColor Yellow
Write-Host ""

if ($FAILED -eq 0) {
    Write-Host "🎉 ¡SISTEMA LISTO! Todos los archivos y configuraciones están correctas." -ForegroundColor Green
    exit 0
} else {
    Write-Host "⚠️  Hay $FAILED problemas que necesitan ser solucionados." -ForegroundColor Red
    Write-Host ""
    Write-Host "Próximos pasos:" -ForegroundColor Yellow
    Write-Host "1. Revisar los archivos que fallaron"
    Write-Host "2. Consultar DOCUMENTACION_INDICE.md"
    Write-Host "3. Seguir la guía apropiada para tu caso"
    exit 1
}
