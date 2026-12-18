# FresaPOSBack · Estabilización local 1.6g.3

**ETAPA 1.6g.3: COMPLETADA — CANDIDATA A PRODUCCIÓN LOCAL**

Base de trabajo `10b639b`, PHP 8.3.36, Laravel 13.42.0, SQL Server Express 17.0.1165.4. Se conservaron los modales, las pestañas y las tablas del propietario.

## Exportaciones

El proceso PHP de consola podía crear archivos temporales. Al reproducir el filtrado que aplica `artisan serve` en Windows con recarga de entorno, el proceso hijo perdió `TEMP` y `TMP`. Fallaron `tmpfile()` y `tempnam()`. Al conservar ambas variables funcionaron. El filtro se ajustó en `app/Providers/AppServiceProvider.php`, sin alterar el sistema ni el archivo de entorno.

En `Modules/Reports/app/Infrastructure`, `ReportWorkspace` crea una carpeta aleatoria exclusiva por exportación bajo `storage/framework/report-exports` y retira sus archivos al finalizar. `ReportRenderer` dirige allí los temporales y la caché de fuentes de Dompdf 3.1.6 y el flujo binario exclusivo de PhpSpreadsheet 5.11.0. Ambos formatos se generaron incluso con el temporal general de PHP inutilizable. `ReportStorageException` y `ReportController` distinguen almacenamiento, generación y validación. Se conservaron los contratos API, la auditoría y las reglas financieras.

## Comprobaciones

- Chrome de escritorio y móvil a 390 px, con servidor de prueba separado y datos sintéticos en `fresapos_test`. Se comprobaron acceso, administración, modales, teclado, roles, revocación y auditoría. El mesero recibió 403 en administración, reportes y exportación.
- Recorrido combinado de navegador y servicios. Producto de $10.00, fondo de $50.00, entrada de $5.00, mostrador de $10.00 y mesa de $9.00 con descuento. Se consultaron ticket e historial. La mesa ocupada rechazó desactivación y al cobrar se liberó. Después se editó y desactivó y el POS impidió seleccionarla. Cierre de $74.00 con diferencia de $0.00. Otra venta de total cero admitió corrección sin cambiar folio ni pagos.
- Nueve reportes, fechas con y sin datos, orden por folio y segunda página en ventas. Se abrieron 21 PDF con pypdf y 23 XLSX con PhpSpreadsheet. Se revisaron fechas, importes, folios de texto, ausencia de fórmulas y estructura ZIP. PDF de 300 filas y Excel de 1.000 completos. Rechazo 422 sobre el límite y por fechas inválidas. Los fallos inducidos de generación y almacenamiento mostraron mensajes distintos, sin datos internos. Hubo 44 eventos de exportación y no cambiaron los controles financieros comparados durante las descargas.
- No se ajustaron pruebas anteriores. Se agregaron tres casos en `tests/Feature/ReportWorkspaceTest.php` sobre aislamiento y limpieza ante excepción, almacenamiento no disponible y variables de Windows. La selección previa de reportes pasó 26 pruebas y 538 aserciones, separadas de la regresión final.
- Pint, Larastan nivel 5, Composer `validate --strict`, `check-platform-reqs` y `git diff --check` satisfactorios.

## Regresión e integridad

- `.\scripts\local.cmd composer test -- --log-junit .tools/g3/final.xml --log-events-text .tools/g3/events.log --colors=never` terminó con código 0 en una sola ejecución. Pasaron 2.001 pruebas y 20.026 aserciones en 36 min 55,858 s con 494 MB de memoria. Sin fallos ni omisiones.
- OpenAPI 3.1 cubrió 74 de 74 operaciones y 683 respuestas de esta ejecución, sin errores ni advertencias. Se excluyó una solicitud negativa a una ruta inexistente. El entorno anterior de `scripts/validate-openapi.ps1` apuntaba a un Python ausente. Se ejecutó `scripts/validate-openapi.py` directamente con Python 3.13 en `.tools/g3/validator` y las versiones fijadas en `scripts/requirements-openapi.txt`.
- En `fresapos` coincidieron los controles iniciales y finales de 28 tablas. Se conservaron 16 folios únicos sin saltos, 14 sesiones cerradas y una abierta. No se detectaron referencias huérfanas. Coincidieron las huellas de los 10 archivos protegidos. En `fresapos_test` quedaron cero tablas.
- En [Usuarios](http://127.0.0.1:8080/admin/users) solo hay una cuenta administradora activa en la base operativa. Revisar [Roles](http://127.0.0.1:8080/admin/roles) antes de incorporar empleados.

## Operación y pendientes

Desde la raíz ejecuta `.\scripts\local.cmd serve`. Abre [Login](http://127.0.0.1:8080/login), [Administración](http://127.0.0.1:8080/admin), [Mesas](http://127.0.0.1:8080/admin/tables), [Caja](http://127.0.0.1:8080/cash), [POS](http://127.0.0.1:8080/pos) y [Reportes](http://127.0.0.1:8080/reports). El servidor local respondió 200 en `/up`, `/api/v1/ping` y `/login`.

El propietario debe crear las cuentas operativas y asignar roles, revisar precios, categorías, mesas, caja y motivos, y completar los datos reales del establecimiento en `Modules/Tickets/config/config.php`. Para cPanel quedan por validar PHP y extensiones, ODBC y acceso a Azure SQL, raíz web en `public`, almacenamiento privado escribible, espacio y memoria disponibles, HTTPS, secretos independientes y depuración desactivada. Pendientes externos de impresión térmica y Excel de escritorio. Sin despliegue ni pruebas contra Azure.
