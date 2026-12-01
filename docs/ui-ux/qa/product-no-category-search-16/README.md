# Producto sin buscador interior de categoría

01/12/2026. Implementado y validado.

Se elimina Buscar categoría y su párrafo de ayuda de los formularios de crear y editar producto. Permanecen el selector de categoría, los demás campos y el buscador exterior del listado. No se modifica lógica PHP, consultas, precios, imágenes, permisos, persistencia, configuración ni dependencias. Sin escrituras operativas, commits o pushes.

Validación ejecutada en PowerShell con `scripts\local.cmd`:

- PHPUnit: `tests/Feature/CatalogModalTest.php tests/Feature/CatalogPresentationTest.php`: 14 pruebas, 129 aserciones aprobadas, antes y después.
- Pint `--test` y Larastan `analyse --no-progress`: aprobados antes y después; sin errores.
- Chrome y Edge, claro/oscuro, escritorio y móvil: 460 comprobaciones aprobadas; cero errores JavaScript. Incluyen ausencia del buscador interior, selector e imagen conservados, crear/editar, foco, cancelación, reemplazos DOM y ajuste a pantalla. Se inspeccionó el producto en edición a 320 píxeles.

La revisión de navegador utiliza fixtures Blade sin sesión real, SQL ni hidratación Livewire. No se repitieron la suite completa ni pruebas SQL porque solo se retiraron elementos de la vista. La adaptación de los dos archivos de pruebas existentes fue [autorizada expresamente](authorization.md); no quedan autorizaciones pendientes.

Evidencia: [browser/summary.json](browser/summary.json).
