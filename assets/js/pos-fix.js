/**
 * POS Logging - Sistema de logging para POS
 * NO redefine funciones, solo logging
 */

// Logging mejorado (sin conflictos)
console.log('%c POS Mercadito Flores v2.0', 'color: #667eea; font-size: 16px; font-weight: bold');
console.log('%c Verificación: Autenticación=' + (localStorage.getItem('autenticado') === 'true' ? '✓' : '✗') + ' | Usuario=' + (localStorage.getItem('nombre_usuario') || 'No cargado'), 
    'color: #667eea; font-size: 12px');
