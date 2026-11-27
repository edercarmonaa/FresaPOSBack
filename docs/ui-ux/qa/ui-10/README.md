# QA UI-10: rendimiento frontend

Se conserva la versión 4.1.18 del compilador que ya usaba la aplicación. El navegador operativo recibe su CSS generado como recurso local; no compila Tailwind ni consulta el CDN. [Procedencia y hashes](css-provenance.json), [licencia](../../../../public/css/ui/tailwind-LICENSE.txt), [excepción autorizada](authorization.md).

Las 119 referencias proceden de [UI-09](../ui-09/cases.json). El router de esta carpeta las lee sin modificarlas y cambia únicamente el origen de recursos y la carga de Tailwind según la fase `before` o `after`. Solo permite GET; no inicia Laravel, SQL ni sesiones. Los datos son ficticios y los formularios no se envían. Los scripts Livewire existentes se conservan donde la referencia los incluía; las referencias financieras no equivalen a un recorrido autenticado con hidratación completa.

Desde PowerShell, en la raíz del repositorio:

```powershell
.\scripts\local.cmd php -S 127.0.0.1:8104 docs/ui-ux/qa/ui-10/router.php
```

En otra terminal, con las herramientas portables de QA ya disponibles en esta máquina:

```powershell
$nodeRuntime = 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe'
& $nodeRuntime docs/ui-ux/qa/ui-10/generate-css.cjs
& $nodeRuntime docs/ui-ux/qa/ui-10/compare.cjs
& $nodeRuntime docs/ui-ux/qa/ui-10/pixels.cjs
& $nodeRuntime docs/ui-ux/qa/ui-10/pixel-details.cjs
& $nodeRuntime docs/ui-ux/qa/ui-10/paint-check.cjs
& $nodeRuntime docs/ui-ux/qa/ui-10/keyboard.cjs
& $nodeRuntime docs/ui-ux/qa/ui-10/reflow.cjs
& $nodeRuntime docs/ui-ux/qa/ui-10/network.cjs
```

Ejecutar el benchmark **cuando hayan terminado** las otras sondas y pruebas:

```powershell
& $nodeRuntime docs/ui-ux/qa/ui-10/performance.cjs
```

Chrome y Edge son los ejecutables ya instalados. Node/Playwright son herramientas locales de mantenimiento y QA; no se instalan paquetes ni se añade Node, Vite o un compilador al hosting. Para regenerar deliberadamente el CSS después de revisar cambios de clases, ejecutar `generate-css.cjs --write` y repetir la comparación visual. El modo predeterminado solo comprueba que la regeneración coincide. La regeneración requiere acceso al compilador fijado del CDN y al servidor QA; la aplicación operativa no lo requiere.

## Condiciones y límites

La comparación de estilos cubre 119 estados, ambos temas, 1366 y 320 px, y 768 px en los 26 representantes de Chrome; Edge revisa esos representantes a 1366 y 320 px. Se comparan rectángulos y 19 propiedades CSS seleccionadas; las capturas tienen una comparación RGBA exacta adicional. La sonda de diagnóstico amplía cuatro casos a todas las propiedades CSS estándar y pseudo-elementos. No se descartan píxeles ni áreas.

El benchmark registra seis muestras alternadas por fase y caso, tres pantallas, dos perfiles, 72 cargas en total. Cada carga utiliza un contexto nuevo, caché deshabilitada, tema claro y el mismo servidor local. Escritorio: 1366×768, CPU normal, sin limitación de red. Limitado: 390×844, CPU ×4, latencia 100 ms, descarga 209.715 B/s y subida 96.000 B/s. Son condiciones de laboratorio, no hardware físico ni usuarios reales. Se registran LCP, CLS, tareas largas, tiempo de script, heap y Event Timing de abrir/cerrar preferencias. **Event Timing sintético no es INP real ni sustituye Lighthouse.** Los tiempos del CDN pueden variar; se conserva cada muestra y no se atribuyen todas las diferencias al cambio de código.

La prueba de red bloquea toda URL externa en ocho cargas nuevas. Comprueba independencia del CDN, no navegación del POS con el servidor desconectado. No se modifican mecanismos offline ni sincronización.

## Regresión ejecutada

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit --testsuite Feature,Architecture
.\scripts\local.cmd composer lint -- --format=json
.\scripts\local.cmd composer analyse
.\scripts\local.cmd composer validate --strict
.\scripts\local.cmd composer check-platform-reqs
.\scripts\local.cmd php -d memory_limit=1536M vendor/phpunit/phpunit/phpunit tests/Integration/CatalogPresentationHttpTest.php tests/Integration/ReasonsPresentationHttpTest.php tests/Integration/CashPresentationHttpTest.php tests/Integration/ReportAdministrationPresentationHttpTest.php tests/Integration/PosPresentationHttpTest.php tests/Integration/PosFinancePresentationHttpTest.php
.\scripts\local.cmd php -d memory_limit=1536M vendor/phpunit/phpunit/phpunit tests/Integration/PointOfSaleTest.php
```

Los JUnit se generaron con `--log-junit` en `.tools/` y se copiaron aquí sin alterar sus resultados. Los archivos de configuración y las credenciales no se publican.

[Comparación](../../evidencias/ui-10/comparison.json) · [Píxeles](../../evidencias/ui-10/pixels.json) · [Coordenadas y colores](../../evidencias/ui-10/pixel-details.json) · [Diagnóstico](../../evidencias/ui-10/paint-check.json) · [Rendimiento](../../evidencias/ui-10/performance.json) · [Teclado](../../evidencias/ui-10/keyboard-results.json) · [Texto ampliado](../../evidencias/ui-10/reflow-results.json) · [Red](../../evidencias/ui-10/network.json).
