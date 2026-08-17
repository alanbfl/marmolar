# Registro de Errores y Antipatrones (Marmolar)
Este archivo contiene la memoria técnica para mitigar la deuda técnica específica del tema Marmolar.

## Deuda Técnica Inicial (Auditada)
- Archivos `.zip` en la raíz (Solucionado).
- Assets gráficos fuera de `assets/images/` (Solucionado).
- Formularios sin nonce (Solucionado vía L2_MANAGER).
- Ruta relativa inválida a imagen de fondo en `assets/css/main.css` (Solucionado).
- Redirección con query parameters tras `#` en formulario de contacto (Solucionado en `functions.php`).
- Sincronización dinámica de `language_attributes` y helper unificado `marmolar_get_current_lang()` (Solucionado en `functions.php` y `header.php`).
- Optimización masiva de assets a WebP (-97% peso), preconnect para Google Fonts, carga diferida (lazy/defer) y tags <picture> (Solucionado Fase 2).
- Metadatos Open Graph, Twitter Cards y Canonical URL integrados en `header.php` (Solucionado Fase 4).
- Jerarquía semántica de títulos Hero e integración a11y (role=button, tabindex=0, aria-pressed, soporte de teclado Enter/Espacio) en cotizador por pasos (Solucionado Fase 4).
- Generación y empaquetado del archivo instalable `marmolar.zip` con portada `screenshot.png` (1200x900) para WordPress.
- Protección Anti-Bot multicapa en cotizador: Trampa Honeypot invisible, bloqueo temporal de ráfagas (<3s), validación estricta de email y filtro heurístico de enlaces/spam (Solucionado).
- Optimización de Conversión (CRO): Subtítulo con anclaje local, micro-badges de confianza en Hero, etiquetas de recomendación en catálogo, nueva sección '¿Cómo Trabajamos?' en 4 pasos, copy de reducción de objeciones y garantía en formulario (Solucionado).
- Generación de respaldo de versión previa en `marmolar_backup_v1.zip` y nuevo paquete actualizado `marmolar.zip`.
- Corrección de error de sintaxis PHP en array de traducción de `functions.php` (Solucionado).







