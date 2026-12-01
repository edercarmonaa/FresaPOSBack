# Retirar Buscar categoría del formulario de producto

Estado: autorizado expresamente mediante «Sí, autorizar esos ajustes» y aplicado solo a los dos archivos indicados.

Se retira el campo Buscar categoría y su párrafo de ayuda de los modales de crear y editar producto. Se conserva el selector de categoría y el buscador exterior del listado.

La instrucción original protege las «Pruebas funcionales existentes» y exige «solicitar autorización independiente». Se solicita adaptar únicamente:

- `tests/Feature/CatalogModalTest.php`: sustituir las expectativas de presencia del buscador interior por su ausencia, comprobar que el selector permanece dentro del diálogo y que el buscador exterior conserva el binding existente.
- `tests/Feature/CatalogPresentationTest.php`: excluir de la comparación histórica únicamente el párrafo de ayuda retirado, conservando todos los campos, acciones, importes, imágenes, permisos y validaciones originales.

No se modifican otras pruebas, fixtures, lógica de categorías, precios ni persistencia.
