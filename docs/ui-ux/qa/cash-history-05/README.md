# Caja: acceso directo, historial en tabla y resumen en modal

Cierre de validación: 01/12/2026. Implementación iniciada el 30/11/2026, disponible para revisión del responsable.

La opción Caja de la barra principal abre directamente `/cash`, sin submenú y conservando `cash.view`. El historial de Arqueo y cierre muestra siete columnas: Caja, Cierre UTC, Sesión, Esperado, Contado, Diferencia y Resumen. La última contiene un botón con icono de ojo y nombre accesible «Ver resumen del cierre». Se mantienen filtros, paginación, importes y consulta histórica.

El botón llama al método existente `showClosing`. Después de recuperar correctamente el resumen, el componente emite el evento visual `cash-closing-summary-ready`; solo entonces se abre el diálogo nativo con los datos recibidos. La misma fila puede consultarse nuevamente aunque el resumen sea idéntico. Una consulta fallida no abre un resumen anterior. Los cierres confirmados o recuperados usan el evento existente `cash-session-closed` para mostrar su resultado en el mismo modal.

El diálogo incluye título, botón X y botón Cerrar. Escape también lo cierra. El foco permanece entre sus controles y vuelve al botón de la fila cuando corresponde. El encabezado y los botones de cierre permanecen visibles; solo el contenido del resumen se desplaza. En móvil, la tabla se desplaza horizontalmente dentro de su región sin desbordar la página.

## Archivos y alcance

- `resources/views/layouts/partials/navigation.blade.php`: reutiliza el enlace existente de Caja directamente.
- `Modules/Cash/resources/views/livewire/closing-panel.blade.php`: tabla, icono por fila y diálogo del resumen.
- `Modules/Cash/app/Http/Livewire/CashClosingPanel.php`: un evento de presentación después de recuperar el resumen; sin cambios de consultas, autorización, intención, UUID, transacciones o cálculos.
- `Modules/Cash/resources/views/desk.blade.php`, `public/js/ui/cash-history.js`, `public/css/ui/cash.css`: carga, interacción y presentación del modal.
- `resources/views/components/ui/icon.blade.php`: icono de ojo del sistema SVG existente.
- `tests/Feature/CashPresentationTest.php`: única prueba existente modificada con [autorización expresa](authorization.md). `CashHistoryPresentationTest.php` agrega quince casos de tabla, modal, navegación y eventos reales de Livewire con contratos simulados y conexiones SQL deshabilitadas.

No se modificaron datos ni conexión de `fresapos`, servicios financieros, rutas, permisos, dependencias o fixtures históricos. No se hicieron commits, pushes ni despliegues durante esta actuación. Al retomar, el repositorio estaba limpio en `750b22c`; los cambios anteriores ya estaban registrados externamente en ese commit.

## Validación final ejecutada

| Comando / comprobación | Resultado |
|---|---|
| `scripts/local.cmd php vendor/phpunit/phpunit/phpunit --testsuite Feature,Architecture --log-junit .tools/cash-history-final.xml` | 463 pruebas, 2803 aserciones; sin errores, fallos u omisiones. [JUnit](final-validation/feature-architecture.xml) |
| `scripts/local.cmd php vendor/phpunit/phpunit/phpunit tests/Integration/CashReconciliationLivewireTest.php --log-junit .tools/cash-history-sql-final.xml` | 3 pruebas, 36 aserciones; aprobadas contra SQL Server. [JUnit](final-validation/sql-livewire.xml) |
| `scripts/local.cmd php vendor/laravel/pint/builds/pint --test` | Código 0 |
| `scripts/local.cmd php vendor/phpstan/phpstan/phpstan analyse --memory-limit=512M` | Código 0; sin errores |
| Chrome y Edge; 320/1366 px; claro/oscuro; seis estados | 48 estados y 8 comprobaciones de modal aprobados, sin errores JavaScript. [Resultado final](final-validation/browser-results.json) |
| Consulta de solo lectura con `TestDatabaseGuard::assertConnected` y `SELECT DB_NAME()` | `fresapos_test`; cero tablas de usuario remanentes |
| `GET http://127.0.0.1:8080/up` | HTTP 200 |

Las pruebas SQL existentes verifican el protocolo nativo de Livewire, arqueo ciego, doble envío, respuestas perdidas, recuperación y cambios de identidad/permisos. Las nuevas pruebas de Livewire verifican la emisión del evento en consultas correctas y repetidas y su ausencia ante error de validación, usando servicios simulados sin SQL. No se declara una ejecución de toda la suite SQL del proyecto.

El navegador utiliza Blade real con datos ficticios y solicitudes locales interceptadas; simula la inserción del resumen y los eventos de respuesta. Comprueba acceso directo al hacer clic en Caja, tabla/estado vacío, icono por fila, sesión seleccionada, foco y recorrido con Tab, cierre por ambos botones/Escape, reapertura, ausencia de apertura sin evento correcto, y controles de cierre visibles al desplazar el resumen. No constituye una prueba financiera completa autenticada en navegador. Ocho capturas finales conservan tabla y modal en los dos tamaños y temas.

## Incidencias conservadas

La comparación histórica produjo inicialmente doce fallos por exigir las tarjetas. Tras la excepción autorizada, aprobó con el contrato adaptado y las comprobaciones nuevas. Dos avisos iniciales de PHPUnit se corrigieron usando un stub para IdentityAccess; la validación final no presenta esos avisos.

La [primera comprobación de navegador](browser-attempt-01.json) detectó un escape del recorrido del foco; se agregó contención de Tab y la repetición aprobó. Los resultados y capturas del 30/11 permanecen intactos. Los del 01/12, que además comprueban los botones de cierre visibles durante el desplazamiento, están en `final-validation/`.

La actuación anterior se interrumpió por un fallo de la revisión automática al agotarse el límite de uso. El ajuste de desplazamiento que se intentaba ejecutar no se aplicó entonces. Al retomar se comprobó el estado real y se aplicó y validó ese ajuste. No se atribuyen resultados a la llamada interrumpida.

## Reproducción y revisión

Desde la raíz del repositorio en PowerShell, con las herramientas locales ya instaladas:

```powershell
.\scripts\local.cmd php docs/ui-ux/qa/cash-history-05/export.php
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' docs/ui-ux/qa/cash-history-05/final-validation/browser.cjs
```

El exportador usa datos ficticios y deshabilita conexiones SQL. Genera doce fixtures privadas en `.tools/cash-history-fixtures`. El navegador bloquea métodos distintos de GET y sirve recursos locales por interceptación. Una repetición reemplaza únicamente las evidencias de validación final de esta iteración.

Para revisar el sistema, abrir Caja con una cuenta autorizada y recargar con Ctrl+F5. En Arqueo y cierre, usar el icono de la última columna. Las compatibilidades y observaciones generales del cierre UI-11 conservan su vigencia.
