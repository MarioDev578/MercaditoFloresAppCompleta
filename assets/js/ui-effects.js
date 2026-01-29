// UI Effects - Efectos visuales dinámicos para el menú y navegación
// Optimizado para móviles con manejo de touch events

// ========== MENÚ HAMBURGUESA ==========
function toggleMenu() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const hamburger = document.getElementById('hamburgerBtn');
    
    if (!sidebar) return; // Si no existe sidebar, no hacer nada

    const isActive = sidebar.classList.contains('active');
    
    if (isActive) {
        closeMenu();
    } else {
        sidebar.classList.add('active');
        overlay.classList.add('active');
        hamburger.classList.add('active');
    }
}

function closeMenu() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const hamburger = document.getElementById('hamburgerBtn');
    
    if (!sidebar) return;

    sidebar.classList.remove('active');
    overlay.classList.remove('active');
    hamburger.classList.remove('active');
}

// Cerrar menú con ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const sidebar = document.getElementById('sidebar');
        if (sidebar && sidebar.classList.contains('active')) {
            closeMenu();
        }
    }
});

// ========== MANEJO DE TOUCH EVENTS ==========
// Para cerrar el menú al deslizar o hacer swipe
let touchStartX = 0;
let touchEndX = 0;

document.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
}, false);

document.addEventListener('touchend', (e) => {
    touchEndX = e.changedTouches[0].screenX;
    handleSwipe();
}, false);

function handleSwipe() {
    const sidebar = document.getElementById('sidebar');
    if (!sidebar) return;

    const isActive = sidebar.classList.contains('active');
    
    if (isActive) {
        // Si el menú está abierto y swipenamos hacia la izquierda, cerrarlo
        if (touchStartX - touchEndX > 50) {
            closeMenu();
        }
    }
}

// ========== ANIMACIONES DE CARGA ==========
document.addEventListener('DOMContentLoaded', function() {
    // Agregar animación a los items del menú al cargar
    const menuItems = document.querySelectorAll('.sidebar-menu li');
    menuItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateX(-20px)';
        item.style.animation = `slideInLeft 0.5s ease ${index * 0.1}s forwards`;
    });

    // Efecto ripple en botones (compatible con mouse y touch)
    document.querySelectorAll('.btn').forEach(button => {
        function createRipple(e) {
            const ripple = document.createElement('span');
            const rect = button.getBoundingClientRect();
            let x, y;
            
            if (e.touches) {
                // Touch event
                x = e.touches[0].clientX - rect.left;
                y = e.touches[0].clientY - rect.top;
            } else {
                // Mouse event
                x = e.clientX - rect.left;
                y = e.clientY - rect.top;
            }

            const size = Math.max(rect.width, rect.height);
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (x - size / 2) + 'px';
            ripple.style.top = (y - size / 2) + 'px';
            ripple.classList.add('ripple');

            button.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        }

        button.addEventListener('click', createRipple);
        button.addEventListener('touchstart', createRipple);
    });

    // Highlight del menú activo con animación suave
    const currentPath = window.location.pathname;
    document.querySelectorAll('.sidebar-menu a').forEach(link => {
        if (link.getAttribute('href').includes(currentPath.split('/').pop())) {
            link.classList.add('active');
        }
    });

    // Agregar efecto de hover a las filas de tabla
    document.querySelectorAll('table tbody tr').forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.zIndex = '1';
        });
    });

    // Manejo de overlay para móviles - cerrar menú al tocar overlay
    const overlay = document.getElementById('sidebarOverlay');
    if (overlay) {
        overlay.addEventListener('click', closeMenu);
        overlay.addEventListener('touchstart', (e) => {
            e.preventDefault();
            closeMenu();
        });
    }
});

// Animación de entrada suave para elementos
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('table tbody tr, .stat-box, .list-container').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
    });
});

// Efecto de carga suave para modales
window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        // Permitir cerrar modal con ESC (si no está el sidebar activo)
        const sidebar = document.getElementById('sidebar');
        if (sidebar && sidebar.classList.contains('active')) {
            closeMenu();
        } else {
            const modal = document.querySelector('.modal.show');
            if (modal) {
                const closeBtn = modal.querySelector('.close');
                if (closeBtn) {
                    closeBtn.click();
                }
            }
        }
    }
});

// Prevenir scroll cuando menú está abierto (móvil)
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        const observer = new MutationObserver(function(mutations) {
            if (sidebar.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = 'auto';
            }
        });

        observer.observe(sidebar, { attributes: true, attributeFilter: ['class'] });
    }
});

// Agregar clase de animación a style
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        transform: scale(0);
        animation: ripple-animation 0.6s ease-out;
        pointer-events: none;
    }

    @keyframes ripple-animation {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }

    /* Touch-friendly improvements */
    @media (max-width: 768px) {
        .btn {
            min-height: 44px;
            min-width: 44px;
        }

        .sidebar-menu a {
            padding: 1em;
            min-height: 48px;
            display: flex;
            align-items: center;
        }

        input, select, textarea {
            min-height: 44px;
        }

        table tbody tr {
            min-height: 44px;
        }
    }
`;
document.head.appendChild(style);

