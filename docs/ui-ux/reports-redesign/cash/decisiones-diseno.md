# Decisiones del rediseño de caja

Se amplían los componentes existentes mediante configuración por reporte. No se crean cinco páginas independientes. Los estilos nuevos se limitan a `.ui-report-cash-page` en un recurso local; los cuatro reportes anteriores conservan sus clases, recursos y contratos.

| Vista | Jerarquía y comparación | Precaución financiera |
|---|---|---|
| Movimientos | Cuatro KPI: entrada, salida, neto, cantidad. Flechas direccionales. Barras dentro de los KPI de entrada/salida. | Misma escala, valores originales; sin porcentajes ni clasificación de salidas como pérdida. No representa saldo total. |
| Sesiones | Tres KPI: total, abiertas, cerradas; barras independientes por estado. | No se afirma que estados agoten el total ni se calculan porcentajes. Estado cerrado no certifica conciliación. |
| Arqueos | Cuatro KPI: esperado, contado, diferencia, cierres; barras comparables en esperado/contado. | Diferencias recibidas, sin reconstrucción de arqueo. Cero acumulado no certifica cierres individuales. |
| Descuentos | Cuatro KPI específicos y seis métricas complementarias. Contexto financiero compara subtotal e ingreso recibidos. | Se conservan las diez métricas. Tipo porcentual/monetario junto al valor autorizado. No se deriva ingreso ni pérdida del descuento. |
| Correcciones | Tres KPI específicos; tabla histórica con identificador fijo. | No se inventa tendencia ni agregado de totales anterior/posterior a partir de una página. No se deduce cobro adicional. |

Las barras emplean el comparador textual `ReportPresentation::maximum` existente. No se modifica ningún importe ni se realizan operaciones monetarias con float. Los rectángulos reciben directamente los valores autorizados; la escala SVG es exclusivamente geométrica. Si un valor es nulo o no apto para la comparación, se omite su barra y se conserva su texto. Cero mantiene valor cero sin inventar proporciones. No se agregan porcentajes.

La tabla preserva todas sus columnas, orden, filas y enlaces. Se fijan la primera columna y encabezados dentro de desplazamiento localizado. Fechas, identificadores, nombres y observaciones reciben anchos adecuados, sin romper palabras de encabezados. Las observaciones se muestran completas, escapadas y con ajuste de líneas; no se añade edición ni un nuevo flujo de auditoría. En móvil la información sigue en tabla.

La moneda negativa se presenta como `-$25.00`, conservando signo y magnitud. Se añade la unidad de valor autorizado solo cuando el tipo real es conocido: `$` para fijo, `%` para porcentaje. No se convierte el porcentaje a dinero. Estados desconocidos conservan el texto recibido sin inventar una insignia semántica.

Se reutilizan los filtros GET nativos. Fechas solo para personalizado; en escritorio se aprovecha la misma fila cuando hay espacio. El desplegable no deshabilita valores al colapsarse. El aviso de cambios pendientes, ya usado en reportes comerciales, se extiende a caja sin consultar automáticamente. La ayuda de pagos mixtos permanece solo cuando existe ese filtro. No se añaden parámetros ni persistencia de filtros.

La corrección de superposición usa z-index limitado a páginas de caja, después de observar el fallo en la referencia de navegador. El layout global permanece intacto. Los temas usan tokens existentes, con texto además del color. El objetivo de diseño es WCAG 2.2 AA; la comprobación automatizada parcial no constituye certificación.
