# Filtros de Productos y encabezados ordenables

Estado: autorizado y aplicado. El usuario confirmó «Sí, autorizar esos tres ajustes». Se modificaron únicamente las expectativas delimitadas de los tres archivos siguientes; no se editaron fixtures históricas.

La instrucción original protege las «Pruebas funcionales existentes» y exige «solicitar autorización independiente». La implementación permite ordenar los seis tipos de tablas web desde sus encabezados, con validación de columnas y dirección y ordenación antes de paginar. No se ordenan las tablas de los PDF ni las columnas de imagen y acciones.

Se solicita adaptar únicamente:

- `tests/Feature/CatalogPresentationTest.php`: actualizar el HTML esperado de los filtros de Productos a Buscar producto, Categoría y Estado; retirar el buscador exterior de categoría y los selectores Ordenar por/Dirección; mover Por página a la paginación. Actualizar el texto de ayuda del orden inicial de Categorías. Conservar formularios, imágenes, acciones, permisos, importes y paginación.
- `tests/Feature/CatalogModalTest.php`: esperar también la ausencia del buscador exterior de categoría, manteniendo las comprobaciones del selector del formulario y de sus permisos.
- `tests/Integration/CatalogHttpTest.php`: sustituir solo los casos negativos de categoría `sort=name` y `direction=desc` por valores realmente inválidos, porque ahora nombre y dirección descendente son órdenes permitidos por el encargo. Mantener la denegación de columnas no autorizadas, inyección SQL, permisos y demás comprobaciones.

Las nuevas pruebas independientes verificarán cambios de dirección, orden global entre páginas, empates deterministas, rechazo de columnas inválidas, seis tablas, filtros conservados y ausencia de alteraciones financieras. No se modifican otras pruebas existentes ni fixtures.
