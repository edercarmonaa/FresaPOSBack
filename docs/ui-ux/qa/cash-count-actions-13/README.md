# Botones del arqueo en la misma fila

01/12/2026. Implementado y validado.

Se ajusta exclusivamente `public/css/ui/cash.css`: el formulario del diálogo de arqueo dispone sus dos botones en columnas contiguas, con el resto de campos a todo el ancho. Ambos botones conservan su acción y el texto puede ocupar varias líneas en móviles, sin desbordar.

Validación:

- PHPUnit: `tests/Feature/CashCountPresentationTest.php tests/Feature/CashPresentationTest.php`, mediante `scripts\local.cmd` en PowerShell: 35 pruebas y 87 aserciones aprobadas, antes y después del cambio.
- Chrome y Edge, claro/oscuro, escritorio y móvil: 110 comprobaciones aprobadas; cero errores JavaScript. Incluyen alineación en una fila, ajuste a pantalla, botones, foco y Escape. Se inspeccionó la captura oscura de 320 píxeles.
- Pint `--test`: aprobado. Larastan `analyse --no-progress`: sin errores.

La revisión visual usa fixtures Blade sin sesión real, SQL ni hidratación Livewire. No se repitieron pruebas SQL ni la suite completa porque el cambio es solo CSS. No se modificaron HTML, PHP, pruebas existentes, permisos, reglas financieras, configuración ni datos; sin commits ni pushes. No se requieren excepciones de pruebas ni quedan aprobaciones pendientes.

Evidencia: [browser/summary.json](browser/summary.json).
