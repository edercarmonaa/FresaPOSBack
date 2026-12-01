# Movimiento de efectivo en modal

Fecha: 01/12/2026. Solicitud: abrir el formulario mediante un botón y ofrecer únicamente «Confirmar movimiento» y «Cancelar», con limpieza de los campos.

## Comportamiento implementado

- «Nuevo movimiento» abre un diálogo nativo después de verificar permisos y preparar la intención en Livewire.
- El modal contiene tipo, importe y concepto, con exactamente dos botones: «Confirmar movimiento» y «Cancelar».
- Al abrir una nueva captura se restablece Entrada de efectivo y se limpian importe, concepto y errores. Confirmar correctamente cierra y limpia; cancelar una captura también cierra y limpia, sin registrar dinero.
- Un error de validación conserva los datos y muestra el error dentro del modal.
- Escape solicita la misma cancelación al servidor. Mientras procesa, los botones están deshabilitados; el cierre se confirma mediante evento de Livewire. El foco queda dentro del modal y regresa al botón de apertura al cerrar.
- Una operación financiera pendiente conserva su UUID y sus datos para consulta/reintento. Cancelar la captura no anula ni duplica dinero ya enviado. Consultar un resultado confirmado también limpia los campos.
- Se conservan permisos, importes a dos decimales, historial, saldos, operaciones, transacciones e idempotencia. No se modifican servicios financieros ni migraciones.

## Archivos

Componente `CashMovementsPanel`, vista `movements-panel`, inclusión del recurso local en `cash::desk`, `public/js/ui/cash-movements.js` y reglas específicas en `cash.css`. Se agregan `CashMovementModalTest` y `CashMovementModalSqlServerTest`; no se instala ninguna dependencia.

## Validación ejecutada

| Comprobación | Resultado real |
| --- | --- |
| Línea base web y arquitectura | 493 pruebas, 2858 aserciones, aprobadas; [JUnit](baseline.xml). |
| Suite web y arquitectura final | **499 pruebas, 2900 aserciones, aprobadas**, incluidas las 30 variantes de CashPresentationTest y las seis nuevas del modal; [JUnit](feature-final.xml). |
| Línea base SQL de movimientos | 5 pruebas, 65 aserciones, aprobadas; [JUnit](sql-baseline.xml). |
| Pruebas nuevas y regresión SQL existente sin cambios | 15 pruebas, 157 aserciones, aprobadas; [JUnit](modal-and-sql.xml). Incluye estructura, permisos, cancelación sin dinero, limpieza, errores, operación pendiente y doble clic/reintento. |
| Pint completo | Código 0; [resultado](pint.log). |
| Larastan | Código 0, sin errores; [resultado](larastan.log). |
| Navegador | 100 comprobaciones aprobadas, sin errores JavaScript; Chrome y Edge 158, claro/oscuro y anchos 1366/390/320; [resumen](browser/summary.json). |
| Estado histórico antes del ajuste | Cinco variantes de CashPresentationTest esperaban el formulario dentro de la página. Corregidas con autorización expresa; el estado final está aprobado. [Resultado previo a adaptar](presentation-before-adaptation.xml). |
| Propuesta probada en copia privada | 30 pruebas y 66 aserciones aprobadas; no modifica el archivo original. [Resultado del prototipo](prototype.xml). |

Comandos ejecutados desde PowerShell:

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature tests/Architecture
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Integration/CashFinanceLivewireTest.php
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/CashMovementModalTest.php tests/Integration/CashMovementModalSqlServerTest.php tests/Integration/CashFinanceLivewireTest.php
.\scripts\local.cmd php vendor/laravel/pint/builds/pint --test
.\scripts\local.cmd php vendor/phpstan/phpstan/phpstan analyse --no-progress
```

La revisión visual utiliza fixtures Blade actuales sin SQL, sesión o hidratación Livewire. Simula únicamente los eventos de respuesta para verificar el diálogo nativo y el teclado; el registro y la limpieza reales se comprueban en PHPUnit contra `fresapos_test`. Se inspeccionaron las capturas de móvil claro y escritorio oscuro. No se ejecutaron movimientos sobre `fresapos`.

## Cierre

El responsable autorizó expresamente el ajuste exclusivo de `tests/Feature/CashPresentationTest.php`, [registrado aquí](authorization.md). Se aplicó la adaptación probada, conservando las condiciones financieras, campos, historial, permisos, arqueo ciego, scripts y claves de componentes. La suite web y de arquitectura final pasa completa. No quedan autorizaciones pendientes para esta entrega. La base `fresapos_test` terminó sin tablas de usuario después de las pruebas SQL.

No se realizaron commits, pushes ni cambios en los diez archivos protegidos de configuración y dependencias. Se preservaron los cambios anteriores presentes en el árbol de trabajo.
