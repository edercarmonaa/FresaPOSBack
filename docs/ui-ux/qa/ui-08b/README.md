# QA UI-08B

Desde PowerShell en la raíz del repositorio:

```powershell
.\scripts\local.cmd php docs/ui-ux/qa/ui-08b/export-views.php
```

El exportador elimina todas las conexiones de base de datos de su configuración en memoria. Genera 96 documentos de antes/después con datos ficticios. No tiene sesión operativa ni hidratación Livewire; los valores de `wire:model` no se hidratan en los inputs de estas referencias. El renderizado condicional sí utiliza los datos de cada escenario. Una consulta de lectura en la vista de reapertura se sustituye por un DTO ficticio.

El router local de esta carpeta sirve exclusivamente GET a los archivos permitidos en `http://127.0.0.1:8102`. No registra rutas Laravel ni admite operaciones financieras. Las referencias tienen el ancho de columna de 370 px, 330 px en el intervalo 1024–1199, y se adaptan al ancho móvil. Son pruebas de paneles aislados; no equivalen a una sesión completa del POS en el navegador.

```powershell
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' docs/ui-ux/qa/ui-08b/browser-check.cjs
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' docs/ui-ux/qa/ui-08b/performance-check.cjs
```

Playwright, Chrome, Edge y Node son herramientas locales ya disponibles. No se añaden dependencias ni requisitos de Node al hosting. La sonda bloquea POST y destinos externos, salvo el Tailwind ya usado por el layout.

[Resultado visual](../../evidencias/ui-08b/browser-results.json), [calidad](quality.json), [integridad](source-integrity.json), [rendimiento](performance-summary.json), [manifiesto](manifest.json), [verificación de entrega](delivery-check.json). Los logs y JUnit de línea base, ejecución final e integración se conservan en esta carpeta.

Las pruebas SQL montan componentes reales y se limitan a `fresapos_test` mediante TestDatabaseGuard. No se ejecutó la suite global completa ni una certificación WCAG. El manifiesto excluye el índice vivo ESTADO.md y sus propios archivos de sellado.

Comandos de regresión ejecutados, desde la raíz:

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit --testsuite Feature,Architecture
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/PosFinancePresentationTest.php
.\scripts\local.cmd php -d memory_limit=1536M vendor/phpunit/phpunit/phpunit tests/Integration/PointOfSaleTest.php tests/Integration/PosIdempotencyTest.php tests/Integration/CheckoutLivewireTest.php tests/Integration/CheckoutIntegrityTest.php tests/Integration/CheckoutHttpTest.php tests/Integration/SaleReasonsWebTest.php tests/Integration/SaleDiscountsWebTest.php tests/Integration/SaleCorrectionsWebTest.php tests/Integration/SaleCorrectionsTest.php tests/Integration/SaleReceiptsWebTest.php tests/Integration/PosFinancePresentationHttpTest.php
.\scripts\local.cmd composer lint
.\scripts\local.cmd composer analyse
.\scripts\local.cmd composer validate --strict
.\scripts\local.cmd composer check-platform-reqs
```
