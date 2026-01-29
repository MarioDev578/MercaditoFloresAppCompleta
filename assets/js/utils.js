// ========== UTILIDADES GENERALES ==========

/**
 * Hace una petición HTTP genérica
 */
async function hacerPeticion(url, metodo = 'GET', datos = null) {
    try {
        const opciones = {
            method: metodo,
            headers: { 'Content-Type': 'application/json' }
        };
        if (datos) opciones.body = JSON.stringify(datos);
        
        const respuesta = await fetch(url, opciones);
        
        // Obtener texto primero para debugging (incluso si hay error)
        const texto = await respuesta.text();
        
        // Verificar que no está vacío
        if (!texto || texto.trim().length === 0) {
            throw new Error('Respuesta vacía del servidor (HTTP ' + respuesta.status + ')');
        }
        
        // Parsear JSON
        let json;
        try {
            json = JSON.parse(texto);
        } catch (parseError) {
            console.error('❌ Error parseando JSON. Respuesta recibida:', texto);
            throw new Error('Respuesta inválida del servidor (no es JSON válido). Recibido: ' + texto.substring(0, 200));
        }
        
        // Verificar si respuesta es OK ahora que tenemos el JSON
        if (!respuesta.ok) {
            // Si el servidor devolvió un JSON de error, usa su mensaje
            if (json && json.mensaje) {
                throw new Error(`HTTP ${respuesta.status}: ${json.mensaje}`);
            } else {
                throw new Error(`HTTP ${respuesta.status}: ${respuesta.statusText}`);
            }
        }
        
        return json;
    } catch (error) {
        console.error('❌ Error en petición a:', url);
        console.error('Error:', error.message);
        throw error;
    }
}

/**
 * Cargar datos desde un endpoint
 */
async function cargarDatos(url) {
    try {
        const respuesta = await fetch(url);
        const json = await respuesta.json();
        
        if (json.exito && json.datos) {
            return json.datos;
        }
        return [];
    } catch (error) {
        console.error('Error cargando datos:', error);
        return [];
    }
}

/**
 * Validar código de barras
 */
function validarCodigoDeBarras(codigo) {
    // Aceptar cualquier código no vacío
    return codigo && codigo.trim().length > 0;
}

/**
 * Buscar producto por código de barras
 */
function buscarProductoPorCodigoDeBarras(codigo, productos) {
    if (!productos || !Array.isArray(productos)) return null;
    
    return productos.find(p => 
        p.codigo_barras === codigo || 
        p.sku === codigo ||
        p.id_producto === parseInt(codigo)
    );
}

/**
 * Formatear moneda
 */
function formatearMoneda(valor) {
    return 'L. ' + parseFloat(valor).toFixed(2);
}

/**
 * Formatear fecha
 */
function formatearFecha(fecha) {
    const d = new Date(fecha);
    return d.toLocaleDateString('es-MX') + ' ' + d.toLocaleTimeString('es-MX');
}

/**
 * Mostrar alerta de éxito
 */
function mostrarExito(mensaje) {
    alert('✅ ' + mensaje);
}

/**
 * Mostrar alerta de error
 */
function mostrarError(mensaje) {
    alert('❌ ' + mensaje);
}

/**
 * Confirmar acción
 */
function confirmar(mensaje) {
    return confirm('⚠️ ' + mensaje);
}

/**
 * Inyectar FAB (Floating Action Button) en todas las páginas
 */
function inyectarFAB() {
    // Verificar si ya existe el FAB
    if (document.getElementById('fabMain')) {
        return; // Ya existe, no inyectar duplicado
    }

    // Crear elemento overlay
    const overlay = document.createElement('div');
    overlay.id = 'fabOverlay';
    overlay.className = 'fab-overlay';
    overlay.onclick = toggleFabMenu;

    // Crear contenedor principal
    const container = document.createElement('div');
    container.className = 'fab-container';

    // Crear botón principal
    const btn = document.createElement('button');
    btn.id = 'fabMain';
    btn.className = 'fab-main';
    btn.textContent = '⚡';
    btn.title = 'Menú Rápido';
    btn.onclick = toggleFabMenu;

    // Crear menú
    const menu = document.createElement('div');
    menu.id = 'fabMenu';
    menu.className = 'fab-menu';
    menu.innerHTML = `
        <a href="ventas.html" class="fab-item ventas">
            <span class="fab-item-icon">💰</span>
            <div class="fab-item-text">
                <span class="fab-item-title">Ventas</span>
                <span class="fab-item-desc">Punto de Venta</span>
            </div>
        </a>
        <a href="creditos.html" class="fab-item creditos">
            <span class="fab-item-icon">📋</span>
            <div class="fab-item-text">
                <span class="fab-item-title">Créditos</span>
                <span class="fab-item-desc">Gestión de Créditos</span>
            </div>
        </a>
    `;

    // Armar el contenedor
    container.appendChild(btn);
    container.appendChild(menu);

    // Agregar al body
    document.body.appendChild(overlay);
    document.body.appendChild(container);

    // Cargar script del FAB si no está cargado
    if (!window.toggleFabMenu) {
        const script = document.createElement('script');
        script.src = '../assets/js/fab.js';
        document.head.appendChild(script);
    }
}

// Ejecutar al cargar el DOM
document.addEventListener('DOMContentLoaded', inyectarFAB);
