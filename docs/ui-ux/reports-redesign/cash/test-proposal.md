# Propuesta puntual de adaptación de pruebas históricas

Estado: **autorizado por el usuario el 9 de diciembre de 2026**: «Sí, autorizar esos cinco ajustes». Aplicado únicamente el alcance enumerado.

El rediseño cambia exclusivamente etiquetas visibles, envoltorios de insignias y estados vacíos, unidades explícitas del descuento y orden tipográfico del signo monetario. Las pruebas históricas comparan estos detalles del HTML anterior.

Se propone modificar exclusivamente:

1. `tests/Feature/ReportPresentationTest.php`: usar el nuevo extractor `CashReportContract` en su comparación de contenido renderizado.
2. `tests/Feature/ReportAdministrationPresentationTest.php`: mismo ajuste en la comparación; conservar intactas las pruebas de errores y JavaScript.
3. `tests/Feature/ReportDashboardTest.php`: mismo ajuste únicamente en comparación antes/después; conservar comprobaciones de métricas, gráficos y detección de mutaciones.
4. `tests/Feature/CommercialReportPresentationTest.php`: usar el nuevo extractor **solo en la comparación de los otros seis reportes**; conservar las pruebas comerciales, estados de venta y mutaciones intactas.
5. `tests/Feature/ReportGroupsTest.php`: cambiar únicamente la etiqueta esperada de la pestaña `cash-sessions`, de «Sesiones Cash» a «Sesiones de caja»; conservar las mismas rutas, parámetros, pestañas, permisos y estados activos.

El nuevo extractor delega al anterior, normalizando únicamente las etiquetas enumeradas y los nodos visuales marcados. No cambia valores, fechas, identidades, orden de filas, columnas, controles, opciones, enlaces, filtros, parámetros, permisos ni límites de exportación. Los helpers y fixtures históricos se conservan intactos. Las nuevas pruebas comparan 160 escenarios antes/después, incluyendo permisos de exportación, nulos, signos, paginación y límites.

No se eliminan casos ni aserciones. Cualquier diferencia financiera o funcional seguirá produciendo un fallo. La autorización previa de los tres archivos para el rediseño comercial no se interpreta como autorización para esta nueva etapa.
