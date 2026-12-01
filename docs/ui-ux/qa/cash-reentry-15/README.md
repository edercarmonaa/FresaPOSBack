# Caja: no reabrir el resumen al volver a entrar

01/12/2026. Corregido y validado.

Al montar el panel, la recuperación del último UUID llamaba a la consulta pública de estado, que emitía `cash-session-closed` para un cierre ya confirmado. El navegador interpretaba ese evento como una nueva confirmación y abría el resumen al entrar en Caja.

Ahora `CashClosingPanel::mount()` recupera el estado mediante un método privado sin anunciar nuevamente el cierre. Se conservan el recibo, UUID y demás metadatos de recuperación. Confirmar un cierre nuevo, consultar su estado expresamente y solicitar el resumen desde el historial mantienen sus eventos y la apertura del modal.

Una operación pendiente conserva su intención y el flujo de recuperación del conteo; la corrección no elimina metadatos ni borra una operación de resultado incierto. No se modifican servicios financieros, importes, datos históricos, permisos, configuración, dependencias ni migraciones. Sin escrituras financieras en la base operativa, commits o pushes.

## Validación ejecutada

Comandos PHP ejecutados en PowerShell mediante `scripts\local.cmd`:

| Comprobación | Resultado |
|---|---|
| Línea base: CashPresentationTest, CashHistoryPresentationTest y CashCountPresentationTest | 50 pruebas, 306 aserciones; aprobadas |
| Línea base SQL: CashReconciliationLivewireTest, CashCountModalSqlServerTest y CashSummaryDetailsSqlServerTest | 9 pruebas, 94 aserciones; aprobadas |
| Reproducción SQL nueva, antes de corregir | 1 prueba, 7 aserciones; falla porque se emitió cash-session-closed al volver a entrar |
| SQL final: CashClosingReentrySqlServerTest y las tres clases SQL anteriores | 12 pruebas, 125 aserciones; aprobadas |
| `php vendor/phpunit/phpunit/phpunit tests/Feature tests/Architecture` | 515 pruebas, 3046 aserciones; aprobadas |
| Pint `--test`, antes y después | Aprobado |
| Larastan `analyse --no-progress`, antes y después | Sin errores |
| Chrome y Edge, claro/oscuro, escritorio y móvil | 100 comprobaciones aprobadas; cero errores JavaScript |

Las tres pruebas nuevas SQL verifican reentrada tras confirmar, apertura explícita desde historial y consulta de estado, recuperación de una intención pendiente bajo bloqueo SQL y entrada sin metadatos previos. Comprueban que el JSON persistido no cambie ni se duplique el cierre. Se usa exclusivamente `fresapos_test`, con TestDatabaseGuard; quedaron cero tablas de usuario al finalizar.

El navegador usa fixtures Blade sin sesión real, SQL ni hidratación Livewire. Comprueba que un recibo presente no abra el modal por sí solo y conserva la regresión de confirmación e historial, posición, reemplazos DOM, Cerrar y Escape. La ausencia del evento al montar el componente real se comprueba con Livewire/PHPUnit SQL. No se afirma haber operado la sesión del usuario ni se ejecutó toda la suite de integración del sistema.

Se añadió únicamente `tests/Integration/CashClosingReentrySqlServerTest.php`; no se modificaron pruebas existentes. No se requieren excepciones ni quedan autorizaciones pendientes. `/up` responde HTTP 200.

Evidencias: [reproducción inicial](reproduction-before-fix.xml), [SQL final](sql-final.xml), [navegador](browser/after/summary.json).
