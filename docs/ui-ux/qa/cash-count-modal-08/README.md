# Caja: fechas, responsable y modal de arqueo

Fecha: 01/12/2026. Implementado y validado.

## Comportamiento

- La confirmación de un movimiento, incluida su recuperación por consulta de estado, muestra únicamente «Movimiento confirmado».
- Apertura se muestra sin el sufijo UTC, también en el resumen del cierre. Su fecha y las fechas de movimientos usan `YYYY-MM-DD HH:MM:SS`. Se conserva la zona UTC utilizada hasta ahora; no se modifican los datos ni los atributos `datetime` originales.
- Se elimina el párrafo sobre el fondo inicial indicado por el usuario.
- Concepto / responsable muestra el nombre obtenido mediante el contrato `Users\IdentityAccess`, con una consulta por usuario distinto de cada página. Si la identidad no está disponible, muestra «Usuario no disponible». Blade escapa el nombre.
- Iniciar arqueo ciego abre un diálogo nativo con Efectivo contado, Observación y exactamente dos botones: Confirmar arqueo y cerrar caja, y Cancelar. Escape solicita la misma cancelación al servidor. Se conserva la navegación por teclado y se devuelve el foco al botón de apertura.
- Confirmar conserva la operación atómica de arqueo y cierre. Tras el éxito, limpia ambos campos y muestra el resumen existente. La recuperación de un cierre confirmado también limpia los campos. Una llamada repetida con el resultado ya disponible no envía el formulario vacío.
- Cancelar una captura sin confirmar limpia ambos campos, cierra el modal y termina el estado visual de conteo ciego sin cerrar la sesión ni registrar un arqueo. Un rechazo definitivo también permite cancelar. Si ya se envió un cierre y su resultado sigue pendiente o incierto, la cancelación no borra la captura ni sustituye el UUID; se informa dentro del modal y se conserva la recuperación con la misma intención.

## Validación ejecutada

Todos los comandos PHP se ejecutaron en PowerShell desde la raíz mediante `scripts\local.cmd`. No se modificó la conexión operativa ni se escribieron datos de producción durante esta entrega.

| Comprobación | Línea base | Resultado final |
|---|---|---|
| `php vendor/phpunit/phpunit/phpunit tests/Feature tests/Architecture` | 499 pruebas, 2900 aserciones; aprobadas | 504 pruebas, 2921 aserciones; aprobadas |
| SQL: `CashReconciliationLivewireTest.php` y `CashMovementModalSqlServerTest.php` | 7 pruebas, 86 aserciones; aprobadas | Incluidas en la tanda final siguiente |
| SQL: `CashCountModalSqlServerTest.php`, `CashReconciliationLivewireTest.php`, `CashMovementModalSqlServerTest.php`, `CashFinanceLivewireTest.php`, bajo `tests/Integration/` | Nueva cobertura y ampliación de regresión | 16 pruebas, 189 aserciones; aprobadas |
| `php vendor/laravel/pint/builds/pint --test` | Aprobado | Aprobado |
| `php vendor/phpstan/phpstan/phpstan analyse --no-progress` | Sin errores | Sin errores |
| Chrome y Edge, claro/oscuro, escritorio y móvil | No aplicada al modal anterior | 100 comprobaciones; cero fallos y cero errores JavaScript |

La tanda dirigida intermedia aprobó 21 pruebas con 184 aserciones. La primera suite web tras implementar encontró 19 diferencias de presentación en CashPresentationTest, que esperaba el texto y el formulario anteriores. Se adaptó únicamente ese archivo tras la autorización expresa registrada en [authorization.md](authorization.md); la suite final completa pasó.

Las pruebas SQL usan exclusivamente `fresapos_test`, con la salvaguarda existente. Incluyen confirmación, cancelación, limpieza, consulta de resultado, bloqueo SQL, intención pendiente, solicitudes firmadas repetidas y cambio de identidad. Al finalizar quedaron cero tablas de usuario en la base de pruebas.

La revisión de navegador usa fixtures Blade actuales con datos ficticios, sin sesión real, hidratación Livewire ni operaciones financieras. Simula únicamente los eventos de respuesta del servidor para comprobar el diálogo, foco, Escape, botones, validación HTML y ajuste a la pantalla. La limpieza y la persistencia reales se verifican con Livewire/PHPUnit contra SQL Server. Se inspeccionaron las capturas de móvil oscuro y escritorio claro. Evidencia: [browser/summary.json](browser/summary.json).

Responden con HTTP 200 `/up`, `/login`, `/css/ui/cash.css` y `/js/ui/cash-count.js` en `http://127.0.0.1:8080`.

## Alcance conservado

Sin migraciones, dependencias nuevas, cambios de configuración, commits ni pushes. Se conservan importes, cálculos, historial, permisos, el ocultamiento de saldos durante el conteo ciego y la identidad de las intenciones financieras. Los diez archivos protegidos de configuración y dependencias no presentan cambios. El script operativo de CashDesk y las claves de sus componentes hijos siguen pasando la comparación byte a byte.

Esta entrega no ejecutó toda la suite de integración del sistema. El fallo de navegación previamente documentado en PointOfSaleTest, ajeno a Caja, no se modificó ni se declara resuelto. No quedan decisiones pendientes para estos ajustes.
