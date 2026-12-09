# Auditoría inicial de reportes de caja

Fecha: 9 de diciembre de 2026. Repositorio limpio en `main`, HEAD `7de954db9670b3fe1bc031c9a1854ff52bc1edec`. No se encontraron archivos `AGENTS.md` dentro del repositorio. No se realizan commits ni operaciones sobre datos operativos.

Se conservan los rediseños de Resumen, Ventas, Productos y Pagos. Las nueve vistas utilizan `reports::index` y sus parciales de encabezado, filtros, indicadores y tablas. El sistema existente incluye tokens, temas claro/oscuro/automático, GET nativo, ordenamiento de encabezados y exportaciones POST. Caja recibía grupos de indicadores genéricos: el conjunto inicial reproducible muestra controles demasiado anchos y encabezados de tablas con palabras y fechas partidas.

## Contratos verificados en código

| Reporte | Totales globales existentes | Filtros específicos | Alcance temporal y restricciones |
|---|---|---|---|
| Movimientos | Entradas, salidas, neto y cantidad | Empleado creador, sesión y tipo | Fecha de movimiento; entradas/salidas manuales separadas de ventas. Importe de fila positivo, naturaleza en tipo. |
| Sesiones | Total, abiertas y cerradas | Empleado de apertura, sesión y estado | Fecha de apertura. Esperado, contado y diferencia son `null` antes del cierre. |
| Arqueos | Esperado, contado, diferencia firmada y cierres confirmados | Empleado de cierre y sesión | Fecha de cierre, instantánea histórica. No comparte necesariamente la cohorte de ventas. |
| Descuentos | Diez métricas comerciales, incluidas descuento, ventas descontadas y su promedio | Empleado, tipo de venta, método, sesión, producto, categoría y tipo de descuento | Cohorte comercial existente. Promedio de descuento usa solamente importes mayores que cero. Ticket promedio incluye ventas de total cero. |
| Correcciones | Registradas, confirmadas y cobro adicional confirmado | Empleado, sesión y estado | Finalización o reapertura si continúa activa. Activas y descartadas no muestran total posterior ni cobro provisional. |

Todos los indicadores abarcan el conjunto filtrado completo. Las filas son paginadas. No se suman filas para producir indicadores globales. Filtros comunes: período, fechas comerciales, orden y dirección; tamaño externo de página 10/25/50/100. Máximo de consulta: 366 días. Las pestañas conservan solamente rango personalizado y fechas, según implementación previa.

Las columnas permanecen en su orden original: 6/11/11/9/10 respectivamente, más Detalle autorizado. Se mantienen todas las identidades recibidas, folios, cajas, referencias, observaciones y enlaces existentes. PDF conserva límite de 300 filas; Excel 1,000. Las exportaciones usan filtros aplicados, no selecciones pendientes.

`ReadCashReports` exige autorización y transacción consistente externa. Las sesiones abiertas no reciben importes de conciliación. `ClosingInput::difference` confirma la convención contado menos esperado: negativo=faltante, positivo=sobrante. En cambio, el cobro adicional de correcciones no se clasifica como diferencia de caja. Estados reales comprobados: movimientos `cash_in/cash_out`; sesiones `open/closed`; correcciones `active/confirmed/unchanged/discarded`; descuentos `fixed/percent`.

## Línea base

PHPUnit Feature + Architecture: **878 pruebas, 5,075 aserciones, aprobadas**. Pint aprobado; Larastan sin errores (447 unidades analizadas). SQL y navegador se registran con sus resultados reales en `resultados-pruebas.md` al terminar.

Se guardaron 80 HTML de referencia con fixtures ficticias y 20 capturas iniciales. La prueba inicial de navegador realizó 720 comprobaciones; las superposiciones observadas del encabezado se registran en `evidencias/before/summary.json`. No son fallos funcionales nuevos.

La referencia de plantillas y pestañas se conserva en `tests/Fixtures/ReportsRedesign/CashBefore`. Los valores usados están en `CashFixture`: no se conectan a SQL para generar capturas ni se insertan registros artificiales en `fresapos`.
