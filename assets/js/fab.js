// ============================================
// PANEL RÁPIDO FLOTANTE (FAB)
// ============================================

function toggleFabMenu() {
    const fabMain = document.getElementById('fabMain');
    const fabMenu = document.getElementById('fabMenu');
    const fabOverlay = document.getElementById('fabOverlay');

    if (fabMain && fabMenu && fabOverlay) {
        fabMain.classList.toggle('active');
        fabMenu.classList.toggle('active');
        fabOverlay.classList.toggle('active');
    }
}

// Inicializar FAB
document.addEventListener('DOMContentLoaded', function() {
    const fabItems = document.querySelectorAll('.fab-item');
    
    // Cerrar FAB al hacer clic en un item
    fabItems.forEach(item => {
        item.addEventListener('click', function() {
            setTimeout(() => {
                closeFabMenu();
            }, 100);
        });
    });

    // Cerrar FAB al presionar ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeFabMenu();
        }
    });

    // Cerrar FAB al hacer clic en el overlay
    const fabOverlay = document.getElementById('fabOverlay');
    if (fabOverlay) {
        fabOverlay.addEventListener('click', function() {
            closeFabMenu();
        });
    }
});

function closeFabMenu() {
    const fabMain = document.getElementById('fabMain');
    const fabMenu = document.getElementById('fabMenu');
    const fabOverlay = document.getElementById('fabOverlay');
    
    if (fabMain) fabMain.classList.remove('active');
    if (fabMenu) fabMenu.classList.remove('active');
    if (fabOverlay) fabOverlay.classList.remove('active');
}
