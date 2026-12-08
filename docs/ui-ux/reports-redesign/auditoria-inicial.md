# Auditoría inicial de Reportes

08/12/2026. Rama `main`, HEAD `a594fe8fdafc9e0a6ec86aab1caf17190f74e72a`. `git status --short` sin cambios antes de comenzar. No se encontraron instrucciones AGENTS.md en el repositorio ni en sus directorios superiores consultados. No se ejecutarán commits, publicaciones ni operaciones Git destructivas.

## Implementación comprobada

Laravel 13, Blade, formularios GET nativos y recursos CSS/JS locales. `reports::index` sirve nueve reportes: Resumen, Ventas, Productos vendidos, Métodos de pago, Movimientos de efectivo, Sesiones Cash, Arqueos y cierres, Descuentos y Correcciones. `reports::error` es una vista independiente. El controlador, servicios, contratos, consultas y PDF/XLSX se conservan.

Recursos existentes: tokens, Inter local, componentes UI e iconos SVG; `reports.css`, `report-admin.css`, `report-filters.js` y `table-sorting.js`. El tema claro/oscuro/automático se resuelve por `theme.js`; valor real de automático: `auto`. Las gráficas actuales usan barras SVG horizontales. No hay biblioteca de gráficas que deba sustituirse.

La vista muestra todos los controles y métricas con una jerarquía similar. El formulario ocupa varias filas y las 19 métricas reales de Resumen preceden a la gráfica. El resumen de las fixtures históricas solo incluye cuatro métricas: se añadió una fixture nueva de 19 métricas para revisar la implementación real sin modificar fixtures existentes ni consultar datos operativos.

## Contratos que se preservan

- GET `reports.show`, nombres, valores y opciones de todos los filtros definidos por ReportDefinition; selección por nombres conservando sus IDs. El rango determina si se envían fechas; máximo de 366 días validado por el backend.
- Consultar envía el formulario; colapsar un panel no consulta ni deshabilita controles. Limpiar conserva su URL sin parámetros. No se introduce actualización automática.
- Orden de columnas, valores, detalle autorizado, criterios permitidos de ordenamiento, direcciones y enlaces de paginación. `report-table-sorting` conserva sus datos y el script global no se modifica.
- POST de exportación con CSRF, filtros exactos, permiso `reports.export`, PDF 300 filas y Excel 1,000; mismo registro de auditoría y mismos generadores.
- Totales de todo el conjunto, sin sumar la página. Cero y no disponible distintos; signos, precisión, formateadores y significado de indicadores intactos.
- Días comerciales y zona horaria, sin rellenar fechas ausentes. Promedio incluye ventas cero. Los cierres se seleccionan por fecha de cierre y constituyen una cohorte distinta de las ventas filtradas.
- Autorización, API, rutas, consultas, servicios, esquema SQL y mecanismos operativos intactos. No se agregan consultas ni peticiones de datos.

## Línea base

Feature + Architecture: **597 pruebas, 4,164 aserciones, aprobadas**. Pint aprobado y Larastan sin errores. Línea base SQL de cinco clases de reportes: **53 pruebas, 899 aserciones, aprobadas**, completada antes de modificar la aplicación. Evidencias visuales previas con datos ficticios reproducibles, ambos navegadores y temas. El primer intento de QA usó `system` en vez del valor existente `auto`; se corrigió únicamente el montaje privado.

Dos pruebas históricas comparan estructura, secuencia de texto y controles HTML completos. Una reorganización visual legítima cambia esas expectativas: se mantendrán todas las verificaciones funcionales y se preparará una propuesta concreta si hace falta adaptar dichas pruebas protegidas.
