# Decisiones de diseño y componentes

## Alcance y reutilización

Se conserva Blade, CSS local, controles nativos y SVG. Se reutilizan `layouts.app`, `reports::tabs`, los iconos `<x-ui.icon>`, Inter local y los tokens existentes. No se toca la navegación global ni las preferencias de tema. No se agregan dependencias, fuentes, CDN, consultas o servicios.

La extracción incremental de bloques a seis parciales evita repetir el mismo diseño entre nueve reportes:

| Parcial | Responsabilidad visual |
| --- | --- |
| `partials/header.blade.php` | Contexto, período, zona y fecha de generación; formularios POST originales de PDF y Excel |
| `partials/filters.blade.php` | Barra principal, fechas, `details` avanzado y selecciones activas |
| `partials/filter-field.blade.php` | Control nativo de cada filtro, con sus nombres, opciones e IDs originales |
| `partials/indicators.blade.php` | Prioridad de métricas y grupos, sin descartar claves adicionales |
| `partials/metric.blade.php` | Etiqueta y valor original, moneda, signo y discrepancias señaladas mediante texto |
| `partials/income-chart.blade.php` | Serie diaria existente; columnas hasta 14 días y barras para conjuntos más extensos |

La tabla y la paginación permanecen en `index.blade.php`. No se crean componentes para cada elemento pequeño ni abstracciones de negocio. El estilo se concentra en `report-admin.css`, acotado a `.ui-report-admin-page`; `reports.css` sigue siendo la base compartida con errores. No se modifica ningún archivo CSS global.

## Integridad de la información

Las cuatro prioridades son ingreso confirmado, ventas pagadas, ticket promedio y unidades, únicamente cuando existen. Cada clave recibida se muestra una vez. Las otras 15 métricas del Resumen se agrupan en pagos, caja, actividad comercial e información financiera. La etiqueta del promedio conserva «incluye ventas cero». Las claves adicionales futuras tienen un grupo de respaldo con el mismo rótulo de la presentación existente.

Los valores monetarios conservan el formateador existente de dos decimales y miles. Se añade el símbolo de moneda a las métricas decimales monetarias existentes, sin alterar sus valores. Los SVG usan los números originales sin formatear como coordenadas y el máximo existente solo como escala visual. No se calculan indicadores ni porcentajes nuevos.

Pagos: barras independientes sobre importes existentes, sin afirmar una participación porcentual. Valores negativos o no disponibles se conservan como texto sin generar una barra inválida. Caja: esperado y contado comparten escala; diferencia firmada, signo y texto de faltante/sobrante. Un sobrante se presenta como discrepancia a revisar, no como éxito. La selección de cierres por fecha de cierre se aclara como cohorte independiente de las ventas filtradas.

La gráfica conserva días recibidos e ingresos cero; no completa huecos ni agrupa períodos. La serie larga se desplaza dentro de su región. Fechas e importes exactos permanecen visibles junto a las barras; los SVG tienen tooltip nativo y no duplican información para lectores de pantalla. La tabla de resultados conserva sus datos y paginación originales.

## Formularios, accesibilidad y rendimiento

El panel avanzado usa `details/summary`: teclado y expansión nativos. Con filtros avanzados activos se entrega abierto desde Blade. Cerrar el panel no deshabilita campos ni cambia FormData. El selector de filas conserva el mismo formulario GET mediante `form="report-filters"`; se comprobó su envío nativo con valor 50 y filtros activos.

Se conserva el JavaScript funcional existente byte a byte. La visibilidad y habilitación de fechas siguen dependiendo del rango. Los dos POST de exportación mantienen CSRF, filtros y límites de 300/1,000. No se introduce consulta por cambios de select, ordenamiento alternativo, debounce, estados de carga ficticios ni nuevos ciclos de petición.

El diseño conserva controles nativos, foco visible, etiquetas, regiones desplazables, semántica de tabla y valores textuales. Las columnas numéricas se alinean a la derecha y usan números tabulares. En móvil la tabla desplaza horizontalmente dentro de su contenedor, conservando encabezados ordenables y todas las columnas. Los modos claro, oscuro y automático usan el sistema existente. No hay animaciones nuevas.

La vista independiente de error conserva sus mensajes escapados, estado HTTP y enlace de regreso. El backend actual no vuelve a montar el formulario con errores; no se modifica ese comportamiento para cumplir visualmente una expansión inexistente. No se afirma certificación WCAG ni mejora de rendimiento sin una auditoría específica.
