/**
 * NOTIFICACIONES - NOTIFICATIONS.JS
 * ================================
 * 
 * JavaScript para manejar las notificaciones del sistema
 * EXPLICACIÓN: Este archivo controla cómo se muestran y ocultan las notificaciones
 */

document.addEventListener('DOMContentLoaded', function() {
    // Buscar notificaciones en la página
    const notification = document.getElementById('notification');
    
    if (notification) {
        // Mostrar la notificación
        showNotification(notification);
        
        // Auto-ocultar después de 5 segundos
        setTimeout(function() {
            hideNotification(notification);
        }, 5000);
        
        // Permitir cerrar manualmente haciendo clic
        notification.addEventListener('click', function() {
            hideNotification(notification);
        });
    }
});

/**
 * Mostrar notificación con animación
 * @param {Element} notification - Elemento de notificación
 */
function showNotification(notification) {
    notification.style.display = 'flex';
    notification.style.opacity = '0';
    notification.style.transform = 'translateX(100%)';
    
    // Forzar reflow para que la animación funcione
    notification.offsetHeight;
    
    // Aplicar animación de entrada
    notification.style.transition = 'all 0.3s ease';
    notification.style.opacity = '1';
    notification.style.transform = 'translateX(0)';
}

/**
 * Ocultar notificación con animación
 * @param {Element} notification - Elemento de notificación
 */
function hideNotification(notification) {
    notification.style.transition = 'all 0.3s ease';
    notification.style.opacity = '0';
    notification.style.transform = 'translateX(100%)';
    
    // Remover del DOM después de la animación
    setTimeout(function() {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 300);
}

/**
 * Crear notificación programáticamente
 * @param {string} message - Mensaje a mostrar
 * @param {string} type - Tipo: 'success', 'error', 'warning'
 */
function createNotification(message, type = 'success') {
    // Crear elemento de notificación
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.id = 'notification';
    
    // Crear icono según el tipo
    let icon = '';
    switch(type) {
        case 'success':
            icon = '<i class="fas fa-check-circle"></i>';
            break;
        case 'error':
            icon = '<i class="fas fa-exclamation-circle"></i>';
            break;
        case 'warning':
            icon = '<i class="fas fa-exclamation-triangle"></i>';
            break;
        default:
            icon = '<i class="fas fa-info-circle"></i>';
    }
    
    // Establecer contenido
    notification.innerHTML = `${icon} ${message}`;
    
    // Agregar al DOM
    document.body.appendChild(notification);
    
    // Mostrar con animación
    showNotification(notification);
    
    // Auto-ocultar
    setTimeout(function() {
        hideNotification(notification);
    }, 5000);
    
    // Permitir cerrar manualmente
    notification.addEventListener('click', function() {
        hideNotification(notification);
    });
}

// Hacer disponible globalmente
window.createNotification = createNotification;