# Rediseño de reportes de caja, conciliación y auditoría

Continuación del [rediseño de reportes](../README.md) y de su [especialización comercial](../commercial/README.md). Fecha: 9 de diciembre de 2026.

## 1. Resumen ejecutivo

Se especializan las cinco vistas de caja reutilizando la infraestructura visual de reportes. Se conservan reglas, datos, API, filtros, ordenamiento, paginación, permisos y exportaciones. La intervención incluye indicadores compactos por propósito, comparaciones con valores existentes, tablas extensas legibles, estados contextuales y protección de información no disponible.

## 2. Estado inicial

`main`, HEAD `7de954db9670b3fe1bc031c9a1854ff52bc1edec`, árbol limpio. Rediseños previos presentes. Línea base web: 878 pruebas/5,075 aserciones aprobadas; Pint aprobado; Larastan sin errores. [Auditoría y contratos](auditoria-inicial.md).

## 3. Diagnóstico de las cinco vistas

Grupos genéricos diluían el propósito de cada reporte. Filtros ocupaban ancho excesivo y la ayuda de pagos mixtos aparecía en vistas sin ese filtro. Las tablas comprimían fechas y encabezados, con cortes de palabras. La prueba inicial de navegador confirmó superposiciones del encabezado durante el desplazamiento. Se conservaron capturas iniciales reproducibles.

## 4–5. Cambios y componentes reutilizados

Se reutilizan encabezado, exportaciones, pestañas, filtros, selector de página, indicadores, métricas, comparador textual de escalas y ordenamiento. Se incorporan tres parciales específicos pequeños: contexto de caja, celda y estado vacío. El parcial de fechas compartido evita duplicación y conserva sus atributos. La apariencia específica está en `report-cash.css`, limitada a las cinco vistas.

## 6. Movimientos de efectivo

Cuatro KPI: entradas, salidas, neto y cantidad. Barras de entradas/salidas en una escala común, valores originales y flechas direccionales. Las salidas no se clasifican como pérdida ni se altera su signo. Neto manual se distingue de saldo total e ingreso por ventas. Referencia y actor permanecen completos.

## 7. Sesiones de caja

Tres KPI con conteos de total, abiertas y cerradas; barras sin porcentajes ni suma asumida. Insignias de estados reales. Identidades, cajas y apertura/cierre mantienen valores originales. Una sesión cerrada no se presenta como garantía de conciliación.

## 8. Arqueos y cierres

Esperado, contado, diferencia firmada y cierres confirmados son los cuatro KPI. Comparación de importes recibidos, sin reconstruir el arqueo. Diferencias negativas/positivas solicitan revisión, sin tratar sobrantes como favorables. Se advierte que diferencias individuales pueden compensarse en el neto acumulado.

## 9. Descuentos

Se priorizan descuento, ventas descontadas, promedio por venta descontada y ventas de total cero. Permanecen las otras seis métricas en contexto comercial/financiero. Subtotal e ingreso se comparan directamente. Valor autorizado muestra su unidad según tipo conocido. Se conservan empleado y autorizador vigente como identidades distintas.

## 10. Correcciones

Tres KPI: registradas, con cambios confirmados y cobro adicional. Tabla histórica con folio, fechas, autorizadores, responsables, importes, estado y observación. No se inventan tendencias ni se deduce el cobro adicional como resta de totales. Las activas no muestran importes provisionales.

## 11. Archivos

Plantillas modificadas: `Modules/Reports/resources/views/index.blade.php`, `tabs.blade.php` y parciales `header`, `filters`, `indicators`, `metric`. Nuevos parciales `date-fields`, `cash-context`, `cash-cell`, `cash-empty`. Nuevo recurso `public/css/ui/report-cash.css`; extensión del aviso local en `public/js/ui/report-filters.js`; dos iconos direccionales añadidos al catálogo SVG existente.

QA: `CashReportPresentationTest`, `CashReportContract`, `CashFixture`, referencia congelada `CashBefore` y documentación/evidencias de esta carpeta. Cinco archivos históricos adaptados con autorización expresa, delimitados en [la propuesta](test-proposal.md). No se modificaron helpers ni fixtures históricos. No se agregaron dependencias.

## 12–16. Equivalencia, finanzas, seguridad, arqueo ciego y autorizaciones

Véase la [matriz de validación](validacion-financiera-seguridad.md). Se mantienen todos los importes y columnas, los valores no disponibles, las identidades y observaciones históricas. No se calculan importes ni se trasladan valores restringidos al navegador. Acceso y exportaciones conservan sus autorizaciones.

## 17. Pruebas

Los comandos y resultados reales, incluidos intentos fallidos, figuran en [resultados-pruebas.md](resultados-pruebas.md). Resultado final: **1,045 pruebas web/arquitectura, 5,808 aserciones**; **53 pruebas SQL, 899 aserciones**; Pint aprobado y Larastan sin errores. La selección SQL amplia inicial pasó 57 casos (1,014 aserciones), incluidos carga y concurrencia; ambas selecciones comparten los 53 casos principales. Las matrices de navegador pasaron 6,150 comprobaciones y la revisión adicional de layout 2,742, sin fallos ni errores JavaScript. Tras la integración, `fresapos_test` quedó con cero tablas de usuario.

## 18. Evidencias

Capturas en `evidencias/before`, `evidencias/after` y `evidencias/after-layout`; resumen de verificaciones y mediciones en sus archivos `summary.json`. La última carpeta contiene el layout normal definitivo tras evitar el corte de folios. Son datos ficticios, sin conexión a SQL. Se comparan las mismas condiciones de tamaño, tema y contenido. Fuente JSON antes/después: SHA-256 `2E7B499943AABA28E814CD6BE939B02CB04D53058EFF826937175B012242BFA0`. Hay 160 capturas en total; la tabla de mediciones del informe de pruebas especifica las reducciones verificadas.

## 19–20. Responsividad, temas y accesibilidad

Chrome y Edge, tamaños 1920×1080, 1440×900, 1366×768, 1024×768, 768×1024 y 390×844; temas claro, oscuro y automático. Indicadores en una fila cuando hay espacio, filtros compactos y fechas personalizadas alineadas en escritorio. Tablas con desplazamiento local, sin eliminar columnas. Identificador fijo solo cuando hay espacio: en móvil se libera para permitir ver todas las columnas. El orden DOM de fechas coincide con su posición visual antes de Consultar.

Se comprueban etiquetas, teclado para filtros avanzados, foco, contraste de una selección de textos, ausencia de desbordamiento global y adaptación al tema del sistema. No se afirma certificación WCAG ni compatibilidad completa con lectores de pantalla.

## 21. Git

No hay commits, pushes, merges ni despliegues. HEAD permanece en `7de954db9670b3fe1bc031c9a1854ff52bc1edec`. Los cambios quedan locales para revisión. `git diff --check` pasa; el inventario y la comprobación de archivos funcionales protegidos se registran en resultados.

## 22. Limitaciones y riesgos

La automatización visual usa HTML renderizado por Laravel y peticiones GET interceptadas con respuesta estática. No sustituye una sesión operativa autenticada completa. La suite SQL se ejecuta contra la base independiente y no valida Azure/cPanel. La selección inicial incluyó también las pruebas existentes de carga y concurrencia; no se añadieron nuevas pruebas de carga. No se realiza una nueva auditoría completa de accesibilidad ni inspección manual del contenido exportado PDF/XLSX. Las verificaciones complementarias pendientes impiden emitir aceptación sin observaciones.

## 23. Dictamen

**ACEPTADO CON OBSERVACIONES.** Sin regresiones detectadas en las pruebas ejecutadas; datos, controles, permisos y exportaciones conservados. Quedan como verificaciones complementarias la sesión operativa autenticada completa y la auditoría integral de accesibilidad/lector de pantalla. No hay autorizaciones de implementación pendientes. El dictamen técnico no sustituye la aprobación visual final del usuario.
