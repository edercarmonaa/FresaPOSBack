# Equivalencia financiera y protección de información

La frontera de este trabajo es la presentación HTML. No se han modificado controladores, contratos, entidades, consultas, servicios, permisos, rutas, configuración, migraciones, API ni generadores PDF/XLSX. Los indicadores y filas se consumen del `ReportData` autorizado existente.

| Control | Comprobación |
|---|---|
| Signo, magnitud y precisión | Comparación antes/después de todas las celdas y métricas. Únicamente se reubica tipográficamente el signo delante del símbolo monetario. |
| Agregados globales | Se conservan los totales recibidos; ninguna suma, resta, división o porcentaje financiero nuevo en plantillas o JavaScript. |
| Barras | Valores numéricos originales como ancho; escala común mediante comparador textual existente. No hay cálculo monetario con float. |
| Arqueo ciego | Sesiones abiertas conservan `null` en esperado, contado y diferencia; celdas con «—», sin nodos ocultos ni atributos con estimaciones. La consulta y sus autorizaciones no cambian. |
| Correcciones activas/descartadas | Total posterior y cobro adicional permanecen no disponibles según el DTO original. No se deducen del total anterior ni se agregan a partir de filas paginadas. |
| Cierres | Negativo/positivo corresponden a contado menos esperado, verificado en `ClosingInput`. Neto acumulado cero no certifica diferencias individuales; escenario con -25 y +25. |
| Movimientos | Entradas/salidas mantienen su importe original; el tipo recibido distingue su naturaleza. Neto no se recalcula ni se denomina saldo. |
| Descuentos | Se conserva el tipo; fijo usa símbolo monetario y porcentaje usa %. Valor autorizado y descontado son columnas independientes. Promedio de descuento y ticket mantienen definiciones existentes. |
| Trazabilidad | Empleados, autorizadores, responsables, fechas, sesión, caja, folio, referencias y observaciones íntegros. No se reemplazan por usuario actual. |
| XSS | Blade escapado para textos, insignias y SVG numérico validado. Fixtures contienen etiquetas maliciosas, que permanecen como texto. Estados desconocidos no generan clases arbitrarias. |
| GET/filtros | Mismos controles, nombres, opciones, valores, atributos, rutas y límites. Cerrar filtros avanzados no excluye campos. El tamaño externo de página conserva asociación con el formulario. |
| Navegación | Mismas pestañas, rutas y parámetros; «Sesiones de caja» cambia solo su etiqueta visible. No se persisten filtros adicionales. |
| Exportaciones | POST, CSRF, filtros aplicados, límites y permisos originales. Aviso de borrador no altera formularios PDF/Excel. No se prueban descargas contra la base operativa. |
| Permisos | Los controles se generan con las autorizaciones originales. Se conserva la vista de errores; no se presentan errores de acceso como ausencia de datos. |

`CashReportPresentationTest` compara la referencia congelada `CashBefore` contra la vista actual. Cubre cinco vistas × dieciséis escenarios × dos permisos de exportación, además de pruebas de prioridades, datos nulos, gráficos, unidades, signos, detección de mutaciones y regresión de los cuatro reportes previos. Se verifica que renderizar no modifica el DTO.

`CashReportContract` adapta exclusivamente las etiquetas enumeradas, insignias, unidades decorativas y mensajes vacíos marcados. Delega al extractor comercial anterior para conservar controles, enlaces, valores, columnas y orden de filas. La prueba de mutaciones detecta cambios de importe, autorizador, tipo y celdas. Los extractores y fixtures históricos permanecen intactos.

Las evidencias visuales utilizan fixtures ficticias y conexión SQL deshabilitada. Su propósito es verificar presentación y equivalencia del contenido recibido; no son documentos contables ni datos operativos. La suite SQL independiente aporta la validación de permisos y consultas reales. Los resultados ejecutados y sus límites se detallan en `resultados-pruebas.md`.
