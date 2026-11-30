# QA de la barra de navegación

El exportador utiliza identidad y Gate en memoria y selecciona el entorno de pruebas con sesión y caché en memoria. No inicia un servidor ni crea usuarios o tablas. Genera tres fixtures privadas en `.tools/navbar-fixtures`; elimina los tokens de sesión del HTML exportado.

Desde la raíz del repositorio, en PowerShell:

```powershell
.\scripts\local.cmd php docs/ui-ux/qa/navbar-01/export.php
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' docs/ui-ux/qa/navbar-01/browser.cjs
```

El segundo comando reutiliza Playwright ya instalado en `.tools/node_modules` y los ejecutables locales de Chrome y Edge. Intercepta las solicitudes de navegador y sirve únicamente los fixtures y archivos públicos locales; no conecta con la aplicación operativa ni envía formularios. Requiere esas herramientas locales, sin instalarlas ni incorporarlas al hosting.

`browser-results.json` registra las comprobaciones y errores; seis capturas muestran Ventas abierto en el layout administrativo, a tres anchos y en claro/oscuro. Son pantallas ficticias para revisar la navegación compartida. Una nueva ejecución sobrescribe únicamente las evidencias de esta iteración; no modifica evidencias históricas de UI-00 a UI-11.

Consultar [alcance, archivos y resultados de calidad](../../navbar-01.md).
