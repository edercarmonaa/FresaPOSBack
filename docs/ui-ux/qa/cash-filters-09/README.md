# Filtros del historial de Caja por nombre

Fecha: 01/12/2026. Implementado y validado; adaptación de la prueba histórica autorizada expresamente y aplicada.

## Cambios

- Se conserva la búsqueda por fecha de cierre UTC y por estado.
- Usuario de cierre pasa de un ULID escrito a un selector con nombres y Todos los usuarios. Incluye identidades que hayan realizado cierres históricos, también inactivas; se obtienen sus nombres actuales mediante el contrato `Users\IdentityLabels`. No requiere permisos de administración de usuarios.
- Caja pasa a un selector con los nombres de las cajas registradas y Todas las cajas. Incluye cajas inactivas para mantener accesible su historial.
- Los valores enviados siguen siendo los identificadores originales. Los nombres se escapan al renderizar y las listas se ordenan por nombre. Las consultas de nombres se dividen en lotes de hasta 1000 identidades.
- Limpiar filtros restablece fecha, usuario y caja a vacío, estado a Cerradas y página a 1. Borra únicamente errores de filtros y conserva el arqueo en captura, recibo, estado pendiente y UUID de cierre.
- La consulta de opciones exige los permisos existentes `cash.view` y `cash.closings.view`. No se consultan usuarios de todo el sistema ni se incluyen saldos de sesiones abiertas. Mientras un cierre está pendiente se conserva la política existente de no consultar el historial financiero.

No se alteran las reglas del cierre, cálculos, base operativa, datos históricos, conexiones, dependencias ni migraciones. Sin commits ni pushes.

## Validación ejecutada

Comandos ejecutados en PowerShell desde la raíz con el prefijo `scripts\local.cmd`:

| Comando / comprobación | Resultado |
|---|---|
| Línea base: `php vendor/phpunit/phpunit/phpunit tests/Feature tests/Architecture` | 504 pruebas, 2921 aserciones; aprobadas |
| Línea base SQL: `tests/Integration/CashReconciliationLivewireTest.php` | 3 pruebas, 36 aserciones; aprobadas |
| Línea base Pint y Larastan | Aprobados, sin errores |
| Dirigidas: `CashHistoryFiltersTest.php`, `CashHistoryFiltersSqlServerTest.php`, `CashReconciliationLivewireTest.php` | 8 pruebas, 90 aserciones; aprobadas |
| SQL final: `CashHistoryFiltersSqlServerTest.php`, `CashReconciliationLivewireTest.php`, `CashCountModalSqlServerTest.php` | 10 pruebas, 104 aserciones; aprobadas |
| Suite web y arquitectura con la implementación, sin adaptar la prueba histórica | 506 pruebas, 2931 aserciones; 12 fallos de expectativas antiguas en CashPresentationTest |
| Suite web y arquitectura final, con la adaptación autorizada | 506 pruebas, 2945 aserciones; aprobadas |
| Copia privada con la adaptación propuesta de CashPresentationTest | 30 pruebas, 66 aserciones; aprobadas. No sustituye la suite real |
| `php vendor/laravel/pint/builds/pint --test` | Aprobado |
| `php vendor/phpstan/phpstan/phpstan analyse --no-progress` | Sin errores |
| Chrome y Edge, claro/oscuro, escritorio y móvil | 70 comprobaciones; cero fallos y cero errores JavaScript |

Los doce fallos iniciales correspondían a expectativas de inputs ULID y ausencia del botón nuevo. Tras la autorización expresa del usuario se adaptó únicamente `tests/Feature/CashPresentationTest.php`, conservando la comparación de controles y las protecciones financieras. La suite real final completa pasó. Alcance: [test-proposal.md](test-proposal.md) y [authorization.md](authorization.md). Se conservan las evidencias del resultado inicial y del prototipo como registro histórico.

Las pruebas SQL usan exclusivamente la base independiente `fresapos_test`, protegida por TestDatabaseGuard. Comprueban nombres, selección de usuario inactivo con historia, combinación de fecha/usuario/caja/estado, resultados vacíos, limpieza y conservación del conteo, así como denegación por falta de permisos.

La tanda SQL final conserva también la regresión de intención pendiente y solicitudes firmadas repetidas. Al terminar quedaron cero tablas de usuario en la base de pruebas.

La revisión de navegador usa fixtures Blade con datos ficticios; no hidrata Livewire ni realiza operaciones. Comprueba nombres, valores de opciones, fecha, estado, acción del botón de limpieza, foco y tamaño de controles. La búsqueda y limpieza reales se prueban en PHPUnit/SQL. Se inspeccionaron capturas de móvil oscuro y escritorio claro. Evidencia: [browser/summary.json](browser/summary.json).

La aplicación local responde HTTP 200 en `/up` y `/login`.

No quedan autorizaciones pendientes para este ajuste. Después de la aprobación solo se modificaron la prueba autorizada y su documentación; la validación SQL y de navegador corresponde al mismo código funcional de los filtros, que no cambió.

No se ejecutó toda la suite de integración del sistema. No se declara resuelto el fallo de navegación de PointOfSaleTest previamente documentado, ajeno a estos filtros.
