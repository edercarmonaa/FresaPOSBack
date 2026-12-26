# Estado actual de la modernización visual

01/12/2026: [Movimientos de efectivo en modal](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/cash-movement-modal-07/README.md), implementado: botón de apertura, Confirmar movimiento y Cancelar, limpieza al confirmar/cancelar y conservación de intenciones pendientes. 499 pruebas web/arquitectura, 15 pruebas nuevas/SQL y 100 comprobaciones de navegador aprobadas; Pint y Larastan pasan. CashPresentationTest adaptada con autorización expresa; entrega validada.

01/12/2026: [Presentación, captura y regla monetaria de dos decimales](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/decimal-06/README.md), implementadas. Migración local aplicada con huellas históricas idénticas. 493 pruebas web/arquitectura aprobadas, Pint y Larastan sin errores, 137 comprobaciones de navegador. Siete ajustes SQL autorizados y aplicados: 85/86 pruebas aprobadas; único fallo de navegación ajeno a decimales documentado. Las 64 pruebas financieras pasan. No se declara aprobada toda la suite SQL.

Iteración posterior al cierre, solicitada el 30/11/2026: [barra superior con menú principal y submenús](navbar-01.md). Disponible para revisión del responsable; conserva la aceptación histórica de UI-11.

Ajuste posterior de la cabecera: [nombre del usuario y botón de cierre de sesión junto al tema](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/header-02/README.md), implementado y validado para revisión.

Reubicación solicitada: [Mi cuenta dentro de Administración](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/account-03/README.md), implementada y validada; expectativa histórica ajustada con autorización expresa. Suite web y arquitectura: 448 pruebas, 2606 aserciones, aprobadas.

Ajuste de Caja: [Movimientos de efectivo y Arqueo y cierre en pestañas](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/cash-tabs-04/README.md), implementado y validado. Formularios y condiciones del arqueo ciego conservados; sin modificaciones de pruebas existentes.

01/12/2026: [Caja con acceso directo, historial en tabla y resumen en modal](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/cash-history-05/README.md), implementado y validado. 463 pruebas web/arquitectura y 3 pruebas SQL de Livewire aprobadas; 48 estados y 8 comprobaciones de modal en navegador. Excepción de CashPresentationTest autorizada expresamente.

Actualizado: 30/11/2026. Índice vivo; las entregas y evidencias históricas conservan su contenido. Los marcadores de merge recibidos se corrigieron conservando las copias de entrada en [QA inicial](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-11/initial-status-document.md.txt) y en el [registro de aceptación](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/aceptaciones/ui-11/estado-recibido.md.txt).

| Etapa | Estado | Evidencia |
|---|---|---|
| UI-00 | Aceptada por el responsable mediante «si continua» al autorizar UI-01 | [Informe](entregas/UI-00.md) |
| UI-01 | Aceptada mediante «si» al autorizar UI-02 | [Informe](entregas/UI-01.md) |
| UI-02 | Aceptada mediante «adelanyte continua» al autorizar UI-03 | [Informe](entregas/UI-02.md) |
| UI-03 | Aceptada mediante «si continua» al autorizar UI-04 | [Informe](entregas/UI-03.md), [excepción](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-03/authorization.md) |
| UI-04 | Aceptada mediante «continua» al autorizar UI-05 | [Informe](entregas/UI-04.md) |
| UI-05 | Aceptada mediante «adelante continua» al autorizar UI-06 | [Informe](entregas/UI-05.md) |
| UI-06 | Aceptada mediante «continua» al autorizar UI-07A | [Informe](entregas/UI-06.md) |
| UI-07A | Aceptada mediante «continua» al autorizar Motivos | [Informe](entregas/UI-07A.md) |
| UI-07B | Aceptada mediante «continua» al autorizar Caja | [Informe](entregas/UI-07B.md) |
| UI-07C | Aceptada mediante «contiua» al autorizar Reportes | [Informe](entregas/UI-07C.md) |
| UI-07D | Aceptada mediante «continua» al autorizar UI-08A | [Informe](entregas/UI-07D.md) |
| UI-08A | Aceptada mediante «continua» al autorizar UI-08B | [Informe](entregas/UI-08A.md) |
| UI-08B | Aceptada mediante «continua» al autorizar UI-09 | [Informe](entregas/UI-08B.md) |
| UI-09 | Aceptada mediante «continua» al autorizar UI-10 | [Informe](entregas/UI-09.md) |
| UI-10 | Aceptada mediante «continua» al autorizar UI-11; conserva pendientes de Lighthouse e INP real | [Informe](entregas/UI-10.md), [QA](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/ui-10/README.md) |
| UI-11 | Aceptada con observaciones mediante «continua» en respuesta a la solicitud de cierre | [Informe](entregas/UI-11.md), [registro de aceptación](aceptaciones/ui-11/README.md) |

Aplicación operativa: http://127.0.0.1:8080. QA aislado de cierre: http://127.0.0.1:8105/after-home.html.

Los prototipos UI-01 y UI-02 se documentaron en http://127.0.0.1:8091 y http://127.0.0.1:8092. Su disponibilidad actual no se presume a partir de ese registro histórico. El cierre con observaciones queda registrado en la aceptación de UI-11; no se inicia otra etapa automáticamente.

01/12/2026: [Caja: fechas, responsable y modal de arqueo](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/cash-count-modal-08/README.md), implementado y validado. 504 pruebas web/arquitectura, 16 SQL y 100 comprobaciones de navegador aprobadas; Pint y Larastan sin errores. Adaptación de CashPresentationTest autorizada expresamente.

01/12/2026: [Filtros de Caja por nombre y limpieza](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/cash-filters-09/README.md), implementados y validados; 506 pruebas web/arquitectura, 10 SQL y 70 comprobaciones de navegador aprobadas. Pint y Larastan sin errores. Adaptación de CashPresentationTest autorizada expresamente y aplicada; sin autorizaciones pendientes para este ajuste.

01/12/2026: [Resumen de cierre fuera de pantalla](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/cash-summary-modal-10/README.md), corregido. Se recupera el estado modal nativo tras reemplazos DOM y se fija el cuadro a la ventana. 506 pruebas web/arquitectura y 80 comprobaciones de navegador aprobadas; Pint y Larastan sin errores. Sin cambios de pruebas existentes ni operaciones financieras.

01/12/2026: [Nombres y fechas del resumen de cierre](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/cash-summary-details-11/README.md), implementados y validados. Usuarios por nombre y ambas fechas con segundos; recibo original intacto. 508 pruebas web/arquitectura, 9 SQL y 90 comprobaciones de navegador aprobadas; Pint y Larastan sin errores. Excepción de CashPresentationTest autorizada y aplicada.

01/12/2026: [Columna Cierre y fecha del historial](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/cash-history-date-12/README.md), implementada y validada. 45 pruebas de presentación con 285 aserciones, 100 comprobaciones de navegador, Pint y Larastan aprobados. Adaptación de CashHistoryPresentationTest autorizada y aplicada; sin autorizaciones pendientes para este ajuste.

01/12/2026: [Botones del arqueo en la misma fila](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/cash-count-actions-13/README.md), implementados mediante CSS. 35 pruebas de presentación y 110 comprobaciones de navegador aprobadas; Pint y Larastan sin errores. Sin cambios de pruebas existentes ni operaciones financieras.

01/12/2026: [Formularios de productos y categorías en modales](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/catalog-modals-14/README.md), implementados y validados. 515 pruebas web/arquitectura, 44 SQL y 460 comprobaciones de navegador aprobadas; Pint y Larastan sin errores. Adaptación de CatalogPresentationTest autorizada y aplicada; sin aprobaciones pendientes.

01/12/2026: [Caja sin reabrir el resumen al volver a entrar](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/cash-reentry-15/README.md), corregido. Recuperación inicial silenciosa y apertura explícita conservada; 515 pruebas web/arquitectura, 12 SQL y 100 comprobaciones de navegador aprobadas. Pint y Larastan sin errores; sin cambios de pruebas existentes.

01/12/2026: [Producto sin buscador interior de categoría](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/product-no-category-search-16/README.md), implementado y validado. Selector conservado; 14 pruebas de presentación y 460 comprobaciones de navegador aprobadas, Pint y Larastan sin errores. Ajustes de CatalogModalTest y CatalogPresentationTest autorizados y aplicados.

02/12/2026: [Filtros de Productos y encabezados ordenables](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/table-sorting-17/README.md), implementados y validados en las seis tablas web. 518 pruebas web/arquitectura, 105 SQL seleccionadas y 456 comprobaciones de navegador aprobadas; Pint y Larastan sin errores. Tres ajustes de pruebas existentes autorizados y aplicados. QA de navegador con datos ficticios; sesión Livewire real de extremo a extremo pendiente.

02/12/2026: [Reportes: Resumen, Ventas y Caja con pestañas](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/report-groups-18/README.md), implementado y validado. 529 pruebas web/arquitectura, 22 SQL y 728 comprobaciones de navegador aprobadas; Pint y Larastan sin errores. Tres expectativas de navegación adaptadas con autorización; sin cambios financieros ni de permisos.

08/12/2026: [Iconos representativos de navegación](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/menu-icons-19/README.md), implementados en menú principal y submenús. 32 pruebas y 40 comprobaciones visuales aprobadas; Pint y Larastan sin errores. Destinos y permisos conservados; sin cambios de pruebas existentes.

08/12/2026: [Filtros de Reportes por nombre y período](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/report-filters-20/README.md), implementados en los nueve reportes. Fechas solo para Personalizado; Tipo de pago, Limpiar y selectores de nombres. 584 pruebas web/arquitectura, 25 SQL y 976 comprobaciones de navegador aprobadas; Pint y Larastan sin errores. Dos expectativas históricas adaptadas con autorización; cálculos y matriz de dependencias conservados.

08/12/2026: [Reportes sin Criterios del reporte](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/report-no-criteria-21/README.md), retirado de las nueve pantallas. 40 pruebas y 392 aserciones, 54 vistas renderizadas, Pint y Larastan aprobados. Dos expectativas históricas adaptadas con autorización; sin pendientes para este ajuste.


08/12/2026: [Separadores de miles en importes y conteos](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/qa/thousands-22/README.md), implementados en pantallas, tickets y exportaciones. 597 pruebas web/arquitectura y 25 SQL seleccionadas aprobadas; Pint y Larastan sin errores. Cuatro ajustes de expectativas autorizados y aplicados. Captura, cálculos y datos conservados; revisión de navegador con datos ficticios documentada.
