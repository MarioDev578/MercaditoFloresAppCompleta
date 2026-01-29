/**
 * Sistema de Códigos de Barra
 * Maneja generación, lectura y validación de códigos de barra
 */

// ========== GENERAR CÓDIGO DE BARRA ==========
/**
 * Genera un código de barra único basado en el ID del producto
 * @param {number} id - ID del producto
 * @returns {string} Código de barra generado
 */
function generarCodigoDeBarras(id) {
    // Formato: Timestamp + ID (ej: 1731950400012-5)
    const timestamp = Date.now().toString().slice(-8); // Últimos 8 dígitos del timestamp
    const codigo = `${timestamp}${id}`.padStart(12, '0'); // Asegurar 12 dígitos
    return codigo;
}

// ========== RENDERIZAR CÓDIGO DE BARRA ==========
/**
 * Renderiza un código de barra en un elemento específico
 * @param {string} elementId - ID del elemento donde renderizar
 * @param {string} codigo - Código a renderizar
 * @param {string} formato - Formato del código de barra (CODE128, EAN13, etc.)
 */
function renderizarCodigoDeBarras(elementId, codigo, formato = 'CODE128') {
    const elemento = document.getElementById(elementId);
    if (!elemento) {
        console.error(`Elemento con ID "${elementId}" no encontrado`);
        return;
    }

    // Usar JsBarcode si está disponible
    if (typeof JsBarcode !== 'undefined') {
        try {
            JsBarcode(elementId, codigo, {
                format: formato,
                width: 2,
                height: 50,
                displayValue: true,
                fontSize: 12,
                margin: 10
            });
        } catch (error) {
            console.error('Error generando código de barra:', error);
            elemento.innerHTML = `<p style="color: red;">Error: ${error.message}</p>`;
        }
    } else {
        console.warn('JsBarcode no disponible. Mostrando código como texto.');
        elemento.innerHTML = `<div style="text-align: center; padding: 10px; font-family: monospace; border: 1px solid #ddd; border-radius: 4px;">
            <p>${codigo}</p>
            <small>Instala JsBarcode para renderizar códigos</small>
        </div>`;
    }
}

// ========== VALIDAR CÓDIGO DE BARRA ==========
/**
 * Valida que un código de barra sea válido
 * @param {string} codigo - Código a validar
 * @returns {boolean} True si es válido
 */
function validarCodigoDeBarras(codigo) {
    if (!codigo) return false;
    
    // Debe ser numérico y tener entre 8 y 13 dígitos
    const esNumerico = /^\d{8,13}$/.test(codigo);
    return esNumerico;
}

// ========== LEER CÓDIGO DE BARRA (Scanner) ==========
/**
 * Simula lectura de código de barra desde un scanner
 * Espera entrada de un scanner de códigos o input
 */
class LectorCodigosDeBarras {
    constructor(inputElementId, callbackExito, callbackError) {
        this.inputElement = document.getElementById(inputElementId);
        this.callbackExito = callbackExito;
        this.callbackError = callbackError;
        this.buffer = '';
        this.timeoutId = null;
        this.inicializar();
    }

    inicializar() {
        if (!this.inputElement) {
            console.error('Elemento de input no encontrado');
            return;
        }

        this.inputElement.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.procesarLeido();
            } else {
                this.buffer += e.key;
                // Limpiar timeout anterior
                clearTimeout(this.timeoutId);
                // Establecer nuevo timeout de 100ms
                this.timeoutId = setTimeout(() => {
                    this.procesarLeido();
                }, 100);
            }
        });

        this.inputElement.addEventListener('blur', () => {
            if (this.buffer.length > 0) {
                this.procesarLeido();
            }
        });
    }

    procesarLeido() {
        const codigo = this.buffer.trim();
        this.buffer = '';

        if (validarCodigoDeBarras(codigo)) {
            console.log('✅ Código leído:', codigo);
            if (this.callbackExito) {
                this.callbackExito(codigo);
            }
        } else {
            console.warn('⚠️ Código inválido:', codigo);
            if (this.callbackError) {
                this.callbackError(codigo);
            }
        }

        // Limpiar input
        this.inputElement.value = '';
        this.inputElement.focus();
    }
}

// ========== BUSCAR PRODUCTO POR CÓDIGO DE BARRA ==========
/**
 * Busca un producto por su código de barra
 * @param {string} codigo - Código de barra a buscar
 * @param {Array} productos - Array de productos donde buscar
 * @returns {Object|null} Producto encontrado o null
 */
function buscarProductoPorCodigoDeBarras(codigo, productos) {
    if (!Array.isArray(productos)) {
        console.error('Productos debe ser un array');
        return null;
    }

    const producto = productos.find(p => {
        // Comparar con SKU o código_barras
        return p.sku === codigo || 
               p.codigo_barras === codigo || 
               p.id_producto === parseInt(codigo);
    });

    return producto || null;
}

// ========== GENERAR SKU ÚNICO ==========
/**
 * Genera un SKU único para un producto
 * @param {string} nombreProducto - Nombre del producto
 * @param {string} nombreCategoria - Categoría del producto
 * @param {number} id - ID del producto
 * @returns {string} SKU generado (ej: BEBIDAS-COCA-5)
 */
function generarSKU(nombreProducto, nombreCategoria, id) {
    const catAbrev = nombreCategoria
        .substring(0, 3)
        .toUpperCase()
        .replace(/[^A-Z0-9]/g, '');
    
    const prodAbrev = nombreProducto
        .substring(0, 4)
        .toUpperCase()
        .replace(/[^A-Z0-9]/g, '');
    
    const sku = `${catAbrev}-${prodAbrev}-${id}`.substring(0, 20);
    return sku;
}

// ========== EXPORTAR PARA IMPRESIÓN ==========
/**
 * Genera HTML para imprimir códigos de barra
 * @param {Array} productos - Array de productos
 * @returns {string} HTML para imprimir
 */
function generarHtmlImpresionCodigosDeBarras(productos) {
    if (!Array.isArray(productos) || productos.length === 0) {
        return '<p>No hay productos para imprimir</p>';
    }

    let html = `
        <style>
            .barcode-item {
                display: inline-block;
                width: 200px;
                height: 200px;
                margin: 10px;
                padding: 10px;
                border: 1px solid #ccc;
                text-align: center;
                page-break-inside: avoid;
            }
            .barcode-item svg {
                max-width: 100%;
                height: auto;
            }
            .barcode-item-nombre {
                font-size: 11px;
                font-weight: bold;
                margin-top: 5px;
                word-wrap: break-word;
            }
            .barcode-item-sku {
                font-size: 9px;
                color: #666;
                margin-top: 2px;
            }
        </style>
        <div style="text-align: center; margin-bottom: 20px;">
            <h2>Códigos de Barra - Mercadito Flores</h2>
            <p>Fecha: ${new Date().toLocaleDateString('es-MX')}</p>
        </div>
    `;

    productos.forEach(producto => {
        const sku = producto.sku || generarSKU(producto.nombre_producto, 'PROD', producto.id_producto);
        html += `
            <div class="barcode-item">
                <svg id="barcode-${producto.id_producto}"></svg>
                <div class="barcode-item-nombre">${producto.nombre_producto.substring(0, 20)}</div>
                <div class="barcode-item-sku">${sku}</div>
            </div>
        `;
    });

    return html;
}

// ========== INICIALIZAR LECTORES DE CÓDIGOS ==========
/**
 * Inicializa todos los lectores de códigos en la página
 */
function inicializarLectoresCodigosDeBarras() {
    const inputsScanner = document.querySelectorAll('[data-scanner="true"]');
    
    inputsScanner.forEach(input => {
        const inputId = input.id;
        const funcionExito = window[input.dataset.onSuccess];
        const funcionError = window[input.dataset.onError];

        if (inputId) {
            new LectorCodigosDeBarras(
                inputId,
                typeof funcionExito === 'function' ? funcionExito : null,
                typeof funcionError === 'function' ? funcionError : null
            );
        }
    });
}

// Inicializar cuando el DOM está listo
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', inicializarLectoresCodigosDeBarras);
} else {
    inicializarLectoresCodigosDeBarras();
}
