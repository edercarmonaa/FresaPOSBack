# Centro de operaciones de caja

La apertura se confirma desde un diálogo y la tarjeta de sesión conserva los datos autorizados. Movimientos, Arqueo y cierre e Historial de cierres tienen paneles independientes. El historial sigue usando el mismo componente Livewire, con los filtros, el ordenamiento y la paginación existentes.

Durante el arqueo, el diálogo espera a que el servidor retire el panel de movimientos de la sesión actual. Se mantienen las acciones de consulta y recuperación. El resumen de un cierre confirmado muestra esperado, contado y diferencia, además del efectivo, los pagos, la auditoría y las observaciones. Los valores y sus signos provienen del servidor.

## Comparativas

Las capturas se hicieron en Chrome con datos ficticios. Antes del cambio, el formulario de apertura estaba dentro de la página y el historial formaba parte del panel de arqueo.

| Escenario | Antes | Después |
| --- | --- | --- |
| Sin sesión abierta | [Antes](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/antes/01-cerrada.png) | [Después](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/despues/01-cerrada.png) |
| Caja abierta | [Antes](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/antes/02-abierta.png) | [Después](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/despues/02-abierta.png) |
| Apertura | [Antes](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/antes/03-apertura.png) | [Después](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/despues/03-apertura.png) |
| Movimientos | [Antes](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/antes/04-movimientos.png) | [Después](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/despues/04-movimientos.png) |
| Arqueo ciego | [Antes](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/antes/05-arqueo.png) | [Después](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/despues/05-arqueo.png) |
| Historial | [Antes](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/antes/06-historial.png) | [Después](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/despues/06-historial.png) |
| Resumen financiero | [Antes](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/antes/07-resumen.png) | [Después](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/despues/07-resumen.png) |
| Tema oscuro | [Antes](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/antes/08-oscuro.png) | [Después](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/despues/08-oscuro.png) |
| Móvil | [Antes](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/antes/09-movil.png) | [Después](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/despues/09-movil.png) |

## Archivos

- Vistas de Caja. desk.blade.php, cash-desk.blade.php, movements-panel.blade.php, closing-panel.blade.php y el parcial closing-receipt.blade.php.
- Presentación. cash.css, cash-tabs.js, cash-opening.js, cash-count.js y cash-history.js.
- Cobertura añadida. CashCenterPresentationTest.php.

## Resultados

- **Chrome con Livewire y SQL Server.** Apertura cero, precisión, cancelación, entrada, salida, protección del conteo, cierre con faltante, filtros, ordenamiento, teclado, cinco resoluciones y tres temas. [Registro](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/navegador.log)
- **SQL Server aislado.** 69 pruebas y 945 aserciones sobre apertura, movimientos, arqueo, recuperación, historial, conciliación y ciclo financiero. [Integración](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/sql.log) · [Verificación de limpieza](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/sql-limpieza.log)
- **Presentación.** 35 pruebas y 365 aserciones sobre apertura, diálogos, historial, protección del conteo y componentes compartidos. [Registro](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/presentacion.log)
- **Análisis.** [Pint](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/pint.log) · [Larastan](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/larastan.log)
- **Pendiente.** La prueba histórica CashPresentationTest compara el marcado anterior con exactitud y 24 de sus 30 casos requieren actualizar esa expectativa. Pasaron 30 de 30 casos al ejecutar la vista inicial en una copia aislada. Las pruebas en dispositivos físicos quedan pendientes. [Línea base](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/cash-center/linea-base-presentacion.log)
