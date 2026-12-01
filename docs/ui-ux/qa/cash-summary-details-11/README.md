# Nombres y fechas del resumen de cierre

Fecha: 01/12/2026. Implementado y validado, sin autorizaciones pendientes.

## Comportamiento

- Usuario de apertura y Usuario de cierre muestran los nombres actuales de sus respectivas identidades, mediante el contrato `Users\IdentityLabels`. Incluye usuarios históricos inactivos. Los nombres se escapan al renderizar; una identidad no disponible muestra Usuario no disponible.
- Apertura y Cierre muestran `yyyy-mm-dd hh:mm:ss` (`Y-m-d H:i:s` en PHP). Se conserva UTC como zona de presentación; no se realiza una conversión adicional de horario.
- La resolución se aplica por igual al cierre recién confirmado, su recuperación y la consulta histórica. Los identificadores y fechas originales permanecen intactos en el recibo persistido y en la propiedad bloqueada de Livewire; el mapa de nombres solo se entrega a la vista.
- No se modifican importes, cálculos, permisos, modalidades, API ni historial financiero. No se cambian configuración, dependencias o migraciones; sin commits ni pushes ni escrituras financieras en la base operativa.

## Validación real

Comandos PHP ejecutados desde PowerShell mediante `scripts\local.cmd`:

| Comprobación | Línea base | Resultado final |
|---|---|---|
| `php vendor/phpunit/phpunit/phpunit tests/Feature tests/Architecture` | 506 pruebas, 2945 aserciones; aprobadas | 508 pruebas, 2957 aserciones; aprobadas |
| SQL: `CashSummaryDetailsSqlServerTest.php`, `CashReconciliationLivewireTest.php`, `CashCountModalSqlServerTest.php`, bajo `tests/Integration/` | No se repitió una tanda SQL previa a este ajuste | 9 pruebas, 94 aserciones; aprobadas |
| Pint `--test` | Aprobado | Aprobado |
| Larastan `analyse --no-progress` | Sin errores | Sin errores |
| Chrome y Edge, claro/oscuro, escritorio y móvil | Regresión anterior conservada en cash-summary-modal-10 | 90 comprobaciones aprobadas; cero fallos y cero errores JavaScript |

Las pruebas nuevas verifican nombres distintos y escapados, identidad no disponible, ambas fechas con segundos, consulta histórica, cierre confirmado y recuperación. SQL comprueba igualdad exacta del JSON persistido antes y después de mostrar el resumen, manteniendo los identificadores originales. Se usa exclusivamente `fresapos_test`, con TestDatabaseGuard; quedaron cero tablas de usuario al finalizar.

La revisión de navegador utiliza fixtures Blade con nombres ficticios, sin sesión real, SQL ni hidratación Livewire. Comprueba ambos nombres y fechas, además de la regresión del modal: sustitución del diálogo y del padre, posición, pestañas, Cerrar y Escape. Se inspeccionó la captura de escritorio claro. No se generaron cierres en la sesión del usuario.

Se actualizó únicamente la prueba existente `tests/Feature/CashPresentationTest.php` conforme a la [autorización expresa](authorization.md); las fixtures y las demás pruebas existentes se conservan. Se añadieron `CashSummaryDetailsTest.php` y `CashSummaryDetailsSqlServerTest.php`.

Evidencia de navegador: [browser/after/summary.json](browser/after/summary.json). No se ejecutó toda la suite de integración del sistema ni se declara resuelto el fallo previo de navegación de PointOfSaleTest, ajeno a este ajuste.
