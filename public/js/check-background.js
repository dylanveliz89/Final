/**
 * Script para verificar que la imagen de fondo se carga correctamente
 */
document.addEventListener('DOMContentLoaded', function() {
    console.log('Verificando imagen de fondo...');
    
    // Verificar si la imagen de fondo cargó correctamente
    const loginPage = document.querySelector('.login-page');
    if (loginPage) {
        const bgImg = new Image();
        bgImg.onload = function() {
            console.log('✅ Imagen de fondo cargada correctamente');
        };
        
        bgImg.onerror = function() {
            console.error('❌ ERROR: No se pudo cargar la imagen de fondo');
            // Cambiar a color de respaldo si la imagen no carga
            loginPage.style.backgroundImage = 'linear-gradient(135deg, #3f51b5 0%, #4527a0 100%)';
        };
        
        // Obtener la URL de la imagen del estilo computado
        const style = getComputedStyle(loginPage);
        let bgUrl = style.backgroundImage;
        // Extraer la URL entre comillas
        const match = bgUrl.match(/url\(['"]?([^'")]+)['"]?\)/i);
        
        if (match && match[1]) {
            bgImg.src = match[1];
            console.log('🔍 Intentando cargar imagen: ' + match[1]);
        } else {
            console.error('❌ ERROR: No se encontró la URL de la imagen');
        }
    }
});