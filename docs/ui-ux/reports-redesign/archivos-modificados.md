# Archivos y justificación

## Aplicación

| Archivo | Cambio |
| --- | --- |
| `Modules/Reports/resources/views/index.blade.php` | Composición de bloques, encabezados numéricos alineados, exportaciones reubicadas y selector de filas asociado al formulario original; tabla, parámetros, paginación y script original conservados |
| `Modules/Reports/resources/views/partials/header.blade.php` | Nuevo encabezado contextual y acciones originales |
| `Modules/Reports/resources/views/partials/filters.blade.php` | Organización compacta y panel nativo avanzado con selecciones activas |
| `Modules/Reports/resources/views/partials/filter-field.blade.php` | Reutilización de los controles existentes |
| `Modules/Reports/resources/views/partials/indicators.blade.php` | Jerarquía y grupos de todas las métricas recibidas; barras independientes de pagos/caja |
| `Modules/Reports/resources/views/partials/metric.blade.php` | Valores y etiquetas originales en semántica `dl/dt/dd`, símbolo monetario y discrepancias textuales |
| `Modules/Reports/resources/views/partials/income-chart.blade.php` | Visualización SVG de la serie existente, sin agregaciones ni relleno de fechas |
| `public/css/ui/report-admin.css` | Diseño acotado a Reportes: densidad, cuadrícula, tabla horizontal, temas mediante tokens, foco y breakpoints |

## Pruebas

- `tests/Feature/ReportPresentationTest.php` y `ReportAdministrationPresentationTest.php`: únicamente un import y la sustitución del extractor en la comparación de reportes, [autorizados expresamente](test-proposal.md). Sus pruebas de errores y scripts no cambian.
- Nuevo `tests/Support/ReportRedesignContract.php`: compara contratos de controles, métricas, tablas, series, enlaces y contexto independientemente de su ubicación visual, manteniendo valores y multiplicidades.
- Nuevo `tests/Feature/ReportDashboardTest.php`: 180 combinaciones de regresión, 19 métricas, selecciones/formulario, ceros/discrepancias, mutaciones detectadas y definición de ordenamiento.
- Nuevos `tests/Fixtures/ReportsRedesign/ReportFixture.php` e `index-before.blade.php`: datos ficticios ampliados y copia de la vista inmediatamente anterior al cambio. Las fixtures históricas existentes siguen intactas.

## Documentación y evidencia

Esta carpeta contiene auditoría inicial, propuesta, decisiones/componentes, matriz funcional, registros, informe y capturas. No se cambia el historial oficial de entregas, versiones ni changelog. Los montajes privados de QA se guardan en `.tools/` y no forman parte del runtime de la aplicación.

## Áreas preservadas

Sin cambios en `Modules/Reports/app`, rutas, API, consultas, contratos, generadores PDF/XLSX, dominio, persistencia, migraciones, permisos, auditoría, configuración SQL, dependencias, archivos de entorno, navegación global ni JavaScript funcional. La vista independiente de error conserva su HTML. No hay commits, pushes, merges, despliegues ni publicaciones.
