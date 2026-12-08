# Propuesta y límites visuales

Cambiar únicamente vistas de Reportes y estilos locales. Reutilizar tokens, iconos, temas y scripts de ordenamiento existentes. Sin dependencias nuevas.

1. Encabezado compacto con contexto, título del reporte, período, generación, zona y los POST originales de exportación.
2. Barra principal con período, empleado y pago cuando esos filtros existen; fechas conservadas solo para Personalizado. `details` nativo para filtros avanzados, abierto si alguno está activo. Selecciones activas identificadas por nombre.
3. Cuatro KPI prioritarios cuando existen: ingreso confirmado, ventas pagadas, promedio y unidades. Todos los demás indicadores se distribuyen por propósito, sin duplicarlos ni descartar claves adicionales.
4. Resumen: columnas SVG para series cortas; barras y desplazamiento acotado para series extensas. No se completan días ausentes. Valores exactos y alternativas textuales disponibles. Pagos mostrados como barras independientes sin porcentajes. Conciliación compara esperado/contado; cualquier diferencia requiere revisión, también un sobrante.
5. Tabla compacta con encabezados ordenables existentes, números alineados a la derecha, desplazamiento horizontal localizado y controles de filas/paginación cercanos. El selector de filas usa el mismo formulario mediante asociación HTML nativa y se verifica su envío.
6. Misma base visual en los otros ocho reportes y errores. Sin agregar métricas inexistentes para imitar el Resumen.

No se cambian filtros ni se recuperan valores de formularios que el backend actual no conserva en su vista independiente de error. No se agregan cargas simuladas. Las exportaciones PDF/XLSX permanecen visual y funcionalmente fuera de esta intervención.
