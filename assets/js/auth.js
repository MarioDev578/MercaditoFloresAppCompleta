/**
 * Archivo: auth.js
 * Descripción: Funciones compartidas de autenticación
 */

// Verificar si el usuario está autenticado
function verificarAutenticacion() {
    const autenticado = localStorage.getItem('autenticado');
    if (autenticado !== 'true') {
        window.location.href = 'Login.html';
        return false;
    }
    return true;
}

// Obtener información del usuario actual
function obtenerUsuarioActual() {
    return {
        usuario: localStorage.getItem('usuario'),
        nombre: localStorage.getItem('nombre_usuario'),
        rol: localStorage.getItem('rol_usuario')
    };
}

// Cargar información del usuario en el navbar
function cargarInfoUsuario() {
    const usuario = obtenerUsuarioActual();
    
    const nombreElement = document.getElementById('nombre-usuario');
    const rolElement = document.getElementById('rol-usuario');
    
    if (nombreElement) {
        nombreElement.textContent = usuario.nombre || 'Usuario';
    }
    
    if (rolElement) {
        rolElement.textContent = usuario.rol || 'Rol';
    }
}

// Cerrar sesión
function logout() {
    if (confirm('¿Estás seguro de que deseas cerrar sesión?')) {
        localStorage.removeItem('autenticado');
        localStorage.removeItem('usuario');
        localStorage.removeItem('nombre_usuario');
        localStorage.removeItem('rol_usuario');
        
        window.location.href = '../backend/logout.php';
    }
}

// Mostrar mensaje de alerta
function mostrarAlerta(mensaje, tipo = 'info') {
    const tiposValidos = ['success', 'error', 'warning', 'info'];
    if (!tiposValidos.includes(tipo)) {
        tipo = 'info';
    }
    
    const alerta = document.createElement('div');
    alerta.className = `alert alert-${tipo}`;
    alerta.style.position = 'fixed';
    alerta.style.top = '20px';
    alerta.style.right = '20px';
    alerta.style.zIndex = '9999';
    alerta.style.minWidth = '300px';
    alerta.innerText = mensaje;
    
    document.body.appendChild(alerta);
    
    // Remover después de 5 segundos
    setTimeout(() => {
        alerta.remove();
    }, 5000);
}

// Hacer petición a la API con JSON
async function hacerPeticion(url, metodo = 'GET', datos = null) {
    try {
        const opciones = {
            method: metodo,
            headers: {
                'Content-Type': 'application/json'
            }
        };
        
        if (datos) {
            opciones.body = JSON.stringify(datos);
        }
        
        const respuesta = await fetch(url, opciones);
        const resultado = await respuesta.json();
        
        if (!resultado.exito) {
            throw new Error(resultado.mensaje || 'Error en la petición');
        }
        
        return resultado;
    } catch (error) {
        console.error('Error:', error);
        mostrarAlerta(error.message, 'error');
        return null;
    }
}

// Cargar datos de un API
async function cargarDatos(url) {
    try {
        const respuesta = await fetch(url);
        const resultado = await respuesta.json();
        
        if (!resultado.exito) {
            mostrarAlerta(resultado.mensaje || 'Error al cargar datos', 'error');
            return [];
        }
        
        return resultado.datos || [];
    } catch (error) {
        console.error('Error:', error);
        mostrarAlerta('Error al cargar datos', 'error');
        return [];
    }
}

// Guardar datos en la API
async function guardarDatos(url, datos, esNuevo = true) {
    try {
        const metodo = esNuevo ? 'POST' : 'PUT';
        const resultado = await hacerPeticion(url, metodo, datos);
        
        if (resultado && resultado.exito) {
            mostrarAlerta(resultado.mensaje, 'success');
            return true;
        }
        
        return false;
    } catch (error) {
        console.error('Error:', error);
        return false;
    }
}

// Eliminar datos de la API
async function eliminarDatos(url) {
    if (!confirm('¿Estás seguro de que deseas eliminar este elemento?')) {
        return false;
    }
    
    try {
        const respuesta = await fetch(url, { method: 'DELETE' });
        const resultado = await respuesta.json();
        
        if (resultado && resultado.exito) {
            mostrarAlerta(resultado.mensaje, 'success');
            return true;
        }
        
        return false;
    } catch (error) {
        console.error('Error:', error);
        mostrarAlerta('Error al eliminar', 'error');
        return false;
    }
}

// Inicializar página protegida
window.addEventListener('DOMContentLoaded', function() {
    if (window.location.pathname.includes('Panel.html') || 
        window.location.pathname.includes('dashboard.html') ||
        window.location.pathname.includes('productos.html') ||
        window.location.pathname.includes('categorias.html') ||
        window.location.pathname.includes('clientes.html') ||
        window.location.pathname.includes('proveedores.html') ||
        window.location.pathname.includes('ventas.html') ||
        window.location.pathname.includes('compras.html') ||
        window.location.pathname.includes('reportes.html')) {
        
        if (!verificarAutenticacion()) {
            return;
        }
        
        cargarInfoUsuario();
    }
});
