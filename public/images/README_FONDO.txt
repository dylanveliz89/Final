/**
 * INSTRUCCIONES PARA PERSONALIZAR EL FONDO
 * ========================================
 * 
 * PARA PONER TU IMAGEN DE FONDO:
 * 
 * 1. Copia tu imagen de fondo a la carpeta: public/images/
 *    Ejemplo: public/images/mi_fondo.jpg
 * 
 * 2. En el archivo public/css/auth.css, línea ~20, cambia:
 *    background: url('../images/tu_fondo.jpg')
 *    por:
 *    background: url('../images/mi_fondo.jpg')
 * 
 * 3. También puedes ajustar el overlay (transparencia) en la línea ~35:
 *    background: rgba(102, 126, 234, 0.3);
 *    
 *    Valores del último número (0.3):
 *    - 0.0 = Sin overlay (imagen completamente visible)
 *    - 0.3 = Overlay ligero (recomendado)
 *    - 0.6 = Overlay medio
 *    - 0.9 = Overlay fuerte
 * 
 * FORMATOS RECOMENDADOS:
 * - JPG para fotografías
 * - PNG para imágenes con transparencias
 * - WebP para mejor optimización
 * 
 * TAMAÑOS RECOMENDADOS:
 * - Mínimo: 1920x1080px
 * - Peso: Menos de 500KB para carga rápida
 */