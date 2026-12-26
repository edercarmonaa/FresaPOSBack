# Mantenimiento de la interfaz modernizada

Fecha: 30/11/2026. Aplicable al monolito existente, con PHP/Laravel/Livewire y recursos locales. Esta guía no autoriza cambios de negocio ni despliegues.

## Fuentes y responsabilidades

El layout compartido está en `resources/views/layouts/`; los componentes Blade en `resources/views/components/ui/`; las pantallas permanecen en `Modules/*/resources/views/`. Los estilos visuales están en `public/css/ui/` y los scripts en `public/js/ui/`. La lógica de dominio y aplicación sigue en sus capas existentes.

Usar tokens de `tokens.css` y componentes existentes antes de agregar reglas específicas. Mantener el alcance `.ui-root`, los tres temas y las variantes de densidad, texto y movimiento. Los scripts visuales no deben interceptar envíos financieros ni sustituir validación, permisos o cálculos del servidor.

## CSS local y tipografía

Tailwind 4.1.18 se distribuye ya generado en `public/css/ui/tailwind.css`. La aplicación no carga el compilador CDN ni necesita Node/Vite en el hosting. [Procedencia y regeneración](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-10/README.md). Al incorporar utilidades, escribir sus nombres completos, regenerar deliberadamente con las herramientas de QA y revisar la diferencia; una clase construida por concatenación puede quedar fuera de la extracción.

Inter variable sigue local, con licencia y procedencia en `public/fonts/ui/`. Conservar cobertura de glifos y pesos, precarga y `font-display: swap`. No reemplazarla por una dependencia remota sin evaluar accesibilidad, disponibilidad y rendimiento.

## Formularios y operaciones críticas

Conservar `wire:*`, nombres, identificadores funcionales, rutas, CSRF, validaciones, estados de envío y confirmaciones. Asociar etiquetas y mensajes de error con IDs únicos; no dejar referencias ARIA sin destino. El foco de diálogos debe retornar al control de origen. Mantener objetivos de activación de 44 px y navegación por teclado.

En POS/Cash, los importes, cálculos, totales y permisos siguen perteneciendo al backend existente. Preservar idempotencia, bloqueo durante el envío, advertencias de conexión, conciliación, conteo ciego y estados históricos. Las muestras de QA contienen datos ficticios y no deben copiarse a la base operativa.

## Validación de cambios futuros

Registrar estado Git, hashes protegidos y línea base antes de editar. Comparar solo cambios del alcance y preservar modificaciones previas. Las pruebas existentes requieren la autorización que establezca el encargo aplicable; las excepciones de UI-03, UI-09 y UI-10 son puntuales, no una autorización general.

Revisar las vistas afectadas en claro, oscuro y automático, escritorio y 320 px, teclado, movimiento reducido y texto al 200 %. Mantener la separación entre fixtures, HTTP con base independiente y navegación autenticada de extremo a extremo. No acreditar una categoría con evidencias de otra. SQL de integración debe abortar ante una base insegura y nunca usar `fresapos`.

Ejecutar PHPUnit y los comandos Composer `lint`, `analyse`, `validate --strict` y `check-platform-reqs` según el alcance. Una auditoría de dependencias puede terminar con código no cero por avisos conocidos: conservar el resultado y tramitar su resolución por separado, sin convertirlo en un pase de seguridad.

## Evidencias y aceptación

Las carpetas históricas de `docs/ui-ux/qa/`, `evidencias/` y `entregas/` permanecen inmutables. Registrar nuevas etapas en carpetas nuevas y actualizar únicamente el índice vivo `ESTADO.md`. Antes de un merge, comprobar que no se incorporan marcadores de conflicto; no usar un merge exitoso como evidencia de integridad documental.

Conservar capturas originales y diferencias residuales. No cambiar líneas base para silenciar hallazgos. Guardar condiciones de rendimiento y cada muestra; Event Timing sintético no es INP de campo, y una sonda propia no genera una puntuación Lighthouse.

La aceptación definitiva corresponde al responsable. Los pendientes de seguridad, hosting, accesibilidad asistida y recorridos autenticados deben permanecer visibles en el informe de cierre. No publicar ni desplegar por el mero cierre de una auditoría local.
