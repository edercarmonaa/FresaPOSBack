# Filtros de Reportes por nombres y período

Estado: autorizado y aplicado. El usuario confirmó «Sí, autorizar esos dos ajustes». Solo se modificaron las expectativas delimitadas de estas dos pruebas; las fixtures y scripts históricos permanecen intactos.

La instrucción original protege las «Pruebas funcionales existentes» y exige «solicitar autorización independiente». Se propone adaptar únicamente `tests/Feature/ReportPresentationTest.php` y `tests/Feature/ReportAdministrationPresentationTest.php`:

- Actualizar el HTML esperado de los filtros: Empleado, Producto y Categoría serán selectores por nombre, manteniendo los ULID como valores internos; Tipo de pago sustituye la etiqueta anterior y Limpiar sustituye Hoy / limpiar.
- Reflejar que los campos Desde/Hasta están ocultos y deshabilitados cuando el período no es Personalizado.
- Actualizar únicamente el texto de ayuda de esos filtros.
- Usar un helper explícito que transforma solo las expectativas históricas, conservando contenido financiero, tablas, límites de exportación, enlaces, permisos, errores y paginación. No editar fixtures históricas ni scripts existentes.

El script inline anterior se conserva byte a byte; la visibilidad se añade mediante un recurso local independiente. Las pruebas nuevas comprobarán los nueve reportes, todos los períodos, nombres escapados, estado seleccionado, autorización de las fuentes y envío del identificador correcto. No se propone modificar otras pruebas existentes.
