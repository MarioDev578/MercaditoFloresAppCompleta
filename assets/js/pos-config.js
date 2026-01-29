// Configuración del Sistema POS - Mercadito Flores

const POS_CONFIG = {
    // Configuración de impuesto
    TAX_RATE: 0.15, // 15% - Cambiar este valor para modificar el impuesto
    
    // Configuración visual
    THEME: {
        primaryColor: '#667eea',
        secondaryColor: '#764ba2',
        successColor: '#28a745',
        dangerColor: '#dc3545',
        warningColor: '#ff9800'
    },
    
    // Configuración de productos
    PRODUCTS: {
        LOW_STOCK_THRESHOLD: 10, // Mostrar advertencia si stock es menor a este valor
        SHOW_OUT_OF_STOCK: false  // Mostrar productos sin stock (deshabilitados)
    },
    
    // Configuración de ventas
    SALES: {
        ENABLE_CREDIT: true,      // Permitir ventas a crédito
        ENABLE_CASH: true,        // Permitir ventas de contado
        DEFAULT_TYPE: 'contado'   // Tipo de venta por defecto
    },
    
    // Métodos de pago disponibles
    PAYMENT_METHODS: [
        { value: 'efectivo', label: '💵 Efectivo' },
        { value: 'tarjeta', label: '💳 Tarjeta' },
        { value: 'cheque', label: '📝 Cheque' },
        { value: 'transferencia', label: '🏦 Transferencia' }
    ],
    
    // Configuración de UI
    UI: {
        ROWS_PER_PAGE: 10,
        ANIMATION_SPEED: 300,
        DEBOUNCE_SEARCH: 300
    },
    
    // Mensajes personalizables
    MESSAGES: {
        CART_EMPTY: 'El carrito está vacío',
        PRODUCT_NOT_FOUND: 'Producto no encontrado',
        SALE_SUCCESS: 'Venta registrada exitosamente',
        SALE_ERROR: 'Error al registrar la venta',
        INSUFFICIENT_STOCK: 'Producto sin stock disponible',
        INSUFFICIENT_PAYMENT: 'Monto pagado insuficiente'
    },
    
    // Endpoints API
    API: {
        BASE: '../api/',
        PRODUCTS: '../api/productos.php?action=listar',
        CLIENTS: '../api/clientes.php?action=listar',
        SALES: '../api/ventas.php?action=crear',
        SALES_LIST: '../api/ventas.php?action=listar'
    }
};

// Función para acceder a la configuración
function getConfig(key) {
    const keys = key.split('.');
    let value = POS_CONFIG;
    
    for (let k of keys) {
        if (value[k] !== undefined) {
            value = value[k];
        } else {
            return null;
        }
    }
    
    return value;
}

// Función para cambiar configuración
function setConfig(key, value) {
    const keys = key.split('.');
    let obj = POS_CONFIG;
    
    for (let i = 0; i < keys.length - 1; i++) {
        const k = keys[i];
        if (obj[k] === undefined) {
            obj[k] = {};
        }
        obj = obj[k];
    }
    
    obj[keys[keys.length - 1]] = value;
}

// Exportar para uso en módulos
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { POS_CONFIG, getConfig, setConfig };
}
