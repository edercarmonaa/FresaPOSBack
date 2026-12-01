# Encabezado y fecha de cierre en el historial

01/12/2026. Implementado y validado; adaptación de la prueba autorizada expresamente y aplicada.

La columna de la tabla ahora se llama Cierre y muestra `yyyy-mm-dd hh:mm:ss`. Se reutiliza `CashDateTime`, conservando UTC, el atributo `datetime` original y todos los datos guardados. Solo cambió la presentación de la tabla; no se modificaron servicios, importes, permisos, configuración, dependencias ni migraciones. Sin operaciones financieras, commits o pushes.

Validación ejecutada desde PowerShell con `scripts\local.cmd`:

- Línea base: `php vendor/phpunit/phpunit/phpunit tests/Feature/CashHistoryPresentationTest.php tests/Feature/CashPresentationTest.php`: 45 pruebas, 263 aserciones; aprobadas.
- Con la vista actual y la prueba histórica sin modificar: 45 pruebas, 153 aserciones, 10 fallos exclusivamente por esperar la fecha ISO anterior.
- Copia privada de la prueba con la expectativa adaptada, junto con CashPresentationTest: 45 pruebas, 263 aserciones; aprobadas. No sustituye la ejecución de la prueba real.
- Ejecución real final tras la adaptación autorizada: 45 pruebas, 285 aserciones; aprobadas. Se agregan comprobaciones del encabezado Cierre y del timestamp original conservado.
- Pint `--test`: aprobado. Larastan `analyse --no-progress`: sin errores.
- Chrome y Edge, claro/oscuro, escritorio y móvil: 100 comprobaciones aprobadas, sin fallos ni errores JavaScript. Incluyen encabezado, texto de fecha, timestamp original y regresión del modal. Se inspeccionó la captura del historial en escritorio claro.

La revisión visual usa fixtures Blade con datos ficticios, sin sesión real, SQL ni hidratación Livewire. No se repitieron pruebas SQL ni toda la suite web, porque el cambio solo afecta al texto de la columna y su formato visible.

Se modificó únicamente la prueba existente indicada en [test-proposal.md](test-proposal.md), con la [autorización expresa](authorization.md). No quedan autorizaciones pendientes. Se conservan los resultados previos como evidencia histórica. Evidencia visual: [browser/after/summary.json](browser/after/summary.json).
