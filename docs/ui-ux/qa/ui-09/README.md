# QA UI-09

119 escenarios y 26 representantes de familias y variantes. [Inventario y procedencia](cases.json). Se conservaron las referencias de las entregas anteriores; las copias de UI-09 actualizan únicamente el origen local y la carga de los estilos actuales. Los 16 estados POS se regeneran con los DTO ficticios de UI-08A y la vista actual; sus hijos financieros se sustituyen por marcadores, ya que se revisan por separado en los 48 escenarios financieros de UI-08B.

El servidor PHP local usa el router de esta carpeta en `http://127.0.0.1:8103`. Solo sirve GET a archivos explícitos. No inicia Laravel, no tiene operaciones de negocio y no añade rutas a la aplicación. Los scripts de navegador no envían formularios. Los recursos Tailwind externos son los que ya utiliza el layout.

Desde PowerShell en la raíz, con las herramientas locales ya disponibles:

```powershell
.\scripts\local.cmd php docs/ui-ux/qa/ui-09/export-pos.php
.\scripts\local.cmd php -S 127.0.0.1:8103 docs/ui-ux/qa/ui-09/router.php
```

Con el servidor de QA activo, desde otra terminal:

```powershell
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' docs/ui-ux/qa/ui-09/audit.cjs
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' docs/ui-ux/qa/ui-09/keyboard.cjs
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' docs/ui-ux/qa/ui-09/reflow.cjs
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' docs/ui-ux/qa/ui-09/performance-check.cjs
```

Node y Playwright son herramientas de QA; no se añaden dependencias de aplicación o hosting. El exportador POS deshabilita SQL en memoria. Las otras referencias no hidratan Livewire ni muestran en los inputs los valores de wire:model; sí renderizan las ramas y resúmenes de cada escenario. No representan datos del negocio.

El barrido usa tres tamaños para todos los estados y siete para los representantes, en claro y oscuro; Edge revisa los representantes en escritorio y móvil. Se espera a que terminen las transiciones antes de medir el contraste estable. Se mide el área de activación de las etiquetas de casillas y radios. Se conservan los hallazgos iniciales en [audit-initial.json](audit-initial.json); incluyen mediciones intermedias de transición y la casilla sin contabilizar su etiqueta, además de las referencias ARIA reales.

[Auditoría final](../../evidencias/ui-09/audit-results.json) · [Teclado](../../evidencias/ui-09/keyboard-results.json) · [Reflow](../../evidencias/ui-09/reflow-results.json) · [Calidad](quality.json) · [Integridad](source-integrity.json) · [Manifiesto](manifest.json) · [Verificación](delivery-check.json).

Los logs y JUnit guardados distinguen línea base, ejecución final, seis pruebas HTTP de presentación y regresión específica del POS. La suite global completa no se repitió. Tampoco se ejecutó una certificación WCAG, lector de pantalla o sesión autenticada de navegador. Las páginas genéricas del framework 403/419/500 quedan pendientes de revisión visual autenticada; no se añaden pantallas para módulos que solo tienen infraestructura.

Comandos de regresión ejecutados:

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit --testsuite Feature,Architecture
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/PosPresentationTest.php
.\scripts\local.cmd php -d memory_limit=1536M vendor/phpunit/phpunit/phpunit tests/Integration/CatalogPresentationHttpTest.php tests/Integration/ReasonsPresentationHttpTest.php tests/Integration/CashPresentationHttpTest.php tests/Integration/ReportAdministrationPresentationHttpTest.php tests/Integration/PosPresentationHttpTest.php tests/Integration/PosFinancePresentationHttpTest.php
.\scripts\local.cmd php -d memory_limit=1536M vendor/phpunit/phpunit/phpunit tests/Integration/PointOfSaleTest.php
.\scripts\local.cmd composer lint
.\scripts\local.cmd composer analyse
.\scripts\local.cmd composer validate --strict
.\scripts\local.cmd composer check-platform-reqs
```
