# Cabecera: usuario y cierre de sesión

Fecha: 30/11/2026. Solicitud: mostrar el nombre del usuario y un botón con icono para cerrar sesión junto al selector de tema.

La cabecera muestra el nombre escapado del usuario autenticado con el guard `web`. El botón tiene nombre accesible y título «Cerrar sesión» y envía el formulario a la ruta existente `auth.web.logout`, mediante POST con CSRF. Los invitados no ven nombre ni botón. Se agrega el icono `logout` al componente SVG existente. En móvil, las acciones pasan a una segunda fila; los nombres largos se recortan visualmente y conservan su texto completo en el título.

Archivos de aplicación modificados: `resources/views/layouts/partials/header.blade.php`, `resources/views/components/ui/icon.blade.php` y `public/css/ui/layouts.css`. Se agrega `tests/Feature/HeaderAccountPresentationTest.php`; no se modifican pruebas existentes ni lógica de autenticación, rutas, datos o dependencias.

Validación ejecutada:

- `scripts/local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/HeaderAccountPresentationTest.php tests/Feature/LayoutNavigationTest.php tests/Feature/DesignSystemRenderingTest.php tests/Feature/BootstrapTest.php`: **26 pruebas, 115 aserciones**, aprobadas. Incluye escape de nombre, POST, destino, CSRF, icono accesible y ausencia de controles de sesión para invitados.
- Pint: código 0. Larastan: código 0, sin errores.
- [Navegador](browser-results.json): 36 estados en Chrome y Edge, a 320, 768 y 1366 px, temas claro/oscuro y contextos administrativo/POS/reportes. Nombre y botón visibles, contrato del formulario correcto y regresión de submenús aprobados. Sin desbordamientos horizontales ni errores JavaScript. Se revisaron capturas de escritorio y móvil.

Las capturas usan el nombre ficticio «UI fixture» y el layout real renderizado con permisos en memoria. No se envía el cierre de sesión a la aplicación operativa ni se declara una nueva prueba de sesión real. No se repitió la suite SQL completa para este cambio de presentación. La invocación inicial con un filtro que contenía `|` fue rechazada por el lanzador de Windows; la ejecución válida usó las cuatro rutas explícitas indicadas arriba.

Reproducción en PowerShell desde la raíz, reutilizando herramientas locales ya instaladas:

```powershell
.\scripts\local.cmd php docs/ui-ux/qa/navbar-01/export.php
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' docs/ui-ux/qa/header-02/browser.cjs
```

El navegador sirve los fixtures y recursos mediante interceptación local. Solo se generan archivos privados en `.tools/navbar-fixtures` y evidencias en esta carpeta. Para revisar el resultado operativo, iniciar sesión en `http://127.0.0.1:8080` y recargar con Ctrl+F5.
