# Adaptación puntual de la presentación histórica del catálogo

Estado: autorizado expresamente mediante «Sí, autorizar ese ajuste» y aplicado exclusivamente al archivo indicado. Véase [authorization.md](authorization.md).

Archivo único propuesto: `tests/Feature/CatalogPresentationTest.php`.

La instrucción original protege las «Pruebas funcionales existentes» y exige «solicitar autorización independiente».

Los formularios actuales conservan todos sus campos y acciones dentro de un diálogo. Se agrega únicamente un resumen de errores dentro de cada modal y un campo Buscar categoría dentro del modal de producto, necesario porque el buscador exterior queda inaccesible mientras el diálogo está abierto.

Se propone excluir de la comparación histórica exclusivamente esos dos elementos nuevos, identificados por `data-catalog-modal-errors` y `data-catalog-modal-category-search`, sin eliminar ni modificar la comparación de campos originales, imágenes, validaciones, permisos, confirmaciones, bindings, filas y paginación. Las pruebas nuevas independientes verificarán los elementos agregados y los diálogos de crear y editar.

No se cambian otras pruebas existentes ni fixtures, servicios de catálogo, reglas de precios, permisos o persistencia.
