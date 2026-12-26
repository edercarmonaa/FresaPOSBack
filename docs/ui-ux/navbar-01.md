# Navegación superior: primer ajuste

Fecha: 30/11/2026. Solicitado por el responsable: sustituir el menú lateral por una barra de navegación con menú principal y submenús. Implementación disponible para revisión visual del responsable.

La cabecera conserva marca, apariencia y preferencias. Debajo se muestra la barra principal con Ventas, Caja, Catálogo, Administración y Reportes, según los enlaces que los permisos y el contexto ya permitían. En POS se mantienen las opciones existentes de Ventas y Caja. No se agregan destinos ni permisos.

Cada grupo usa `details` y `summary` nativos. Enter o Espacio abren el submenú; Tab recorre sus enlaces; Escape cierra y devuelve el foco. Solo permanece abierto un grupo. Al hacer clic fuera se cierra. En pantallas menores de 1024 px, el botón de la cabecera despliega los grupos en el flujo de la página, sin panel lateral ni bloqueo del contenido.

Se conserva la selección previa de menú lateral en el almacenamiento local por compatibilidad; su control queda oculto y deshabilitado y ya no afecta al diseño. Las demás preferencias siguen disponibles. El contenido ocupa el ancho que antes reservaba la columna lateral.

## Archivos

- Layout y parciales: `resources/views/layouts/app.blade.php` y `partials/header.blade.php`, `navigation.blade.php`, `preferences.blade.php`.
- Nuevo componente: `resources/views/components/ui/nav-group.blade.php`.
- Presentación e interacción: `public/css/ui/layouts.css`, `public/js/ui/layout.js`.
- [Procedimiento y evidencias](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/navbar-01/README.md).

## Validación ejecutada

- `scripts/local.cmd php vendor/phpunit/phpunit/phpunit --testsuite Feature,Architecture`: **445 pruebas, 2496 aserciones**, sin fallos. Incluye las comparaciones existentes de destinos y permisos en doce perfiles y tres contextos, el contrato de login y preferencias y las pruebas de presentación de módulos. Una primera ejecución también pasó; coincidió temporalmente con la edición y no se considera una línea base aislada. El resultado indicado corresponde a la repetición posterior al cambio.
- Pint: código 0. El nuevo exportador de QA se formateó por separado antes de la comprobación final.
- Larastan: código 0, sin errores.
- Chrome y Edge: **36 estados** entre tres contextos, tres anchos (320, 768 y 1366 px) y dos temas. Apertura, exclusión entre submenús, teclado, foco, cierre móvil y ausencia de desbordamiento horizontal. Sin errores JavaScript. [Resultado](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/navbar-01/browser-results.json).
- Aplicación local: `GET http://127.0.0.1:8080/up`, HTTP 200.

Las comprobaciones de navegador usan el layout Blade real renderizado con identidad y permisos ficticios en memoria, sin consultas SQL. No constituyen una prueba de sesión autenticada ni de operaciones financieras. La suite SQL completa no se repitió para este ajuste exclusivamente de navegación. No se modificaron pruebas existentes, dependencias, rutas, permisos, servicios ni datos operativos. Los avisos y pendientes del cierre UI-11 conservan su vigencia.

Para revisar: abrir la aplicación con una cuenta autorizada y recargar con Ctrl+F5. Los grupos visibles dependen de esa cuenta y del contexto actual. El siguiente ajuste se decide después de revisar este cambio.
