# Motivos autorizados de ventas

En /admin/sales/reasons, el encabezado reúne el título y Nuevo motivo. Los filtros de operación y estado conservan sus valores y reinician la página como antes. La tabla muestra las siete columnas existentes, con código monoespaciado, estados semánticos, acciones por fila y paginación al pie. El aviso operativo se mantiene separado del estado vacío.

Crear, editar, activar y desactivar usan el diálogo compartido. Livewire conserva la intención, mantiene visibles los errores y refresca el catálogo después de guardar. Cancelar o pulsar Escape no escribe en la base. Tras un envío rechazado se puede cerrar el diálogo y consultar la misma intención. El código y la operación se muestran deshabilitados al editar.

## Capturas

| Escenario | Imagen |
| --- | --- |
| Listado vacío con filtros | [Sin resultados](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/motivos-redesign/capturas/01-vacio.png) |
| Listado con datos ficticios | [Catálogo](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/motivos-redesign/capturas/02-listado.png) |
| Nuevo motivo | [Creación](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/motivos-redesign/capturas/03-creacion.png) |
| Editar motivo | [Edición](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/motivos-redesign/capturas/04-edicion.png) |
| Tema oscuro | [Escritorio oscuro](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/motivos-redesign/capturas/05-oscuro.png) |
| Móvil | [390 × 844](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/motivos-redesign/capturas/06-movil.png) |

## Archivos

- Sales, vistas reasons.blade.php y reason-administration.blade.php, parcial reason-dialog.blade.php y controlador visual Livewire ReasonAdministration.php.
- Design System, vista compartida dialog.blade.php con un control de cierre opcional. Se comprobó su uso en componentes administrativos y Mi cuenta.
- Presentación local, reasons.css y reasons.js.
- Pruebas nuevas, ReasonsDialogPresentationTest.php.

## Pruebas y pendientes

- Chrome y SQL Server de prueba ejercitaron permisos, operaciones del catálogo, cancelación sin guardar, validación, duplicados, paginación y foco. La revisión visual incluyó cinco resoluciones, tres temas y control táctil emulado. [Navegador](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/motivos-redesign/navegador.log)
- Pasaron 12 pruebas de presentación con 205 aserciones, incluidas las comprobaciones del diálogo compartido. Pint y Larastan pasaron. [Presentación](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/motivos-redesign/presentacion.log) · [Pint](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/motivos-redesign/pint.log) · [Larastan](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/motivos-redesign/larastan.log)
- En integración SQL pasaron 47 de 48 casos. El fallo de revisión histórica de la API se reprodujo sobre el commit inicial y ocurre antes de las operaciones posteriores de ese caso. [Integración SQL](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/motivos-redesign/sql-integracion.log) · [Contraprueba](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/motivos-redesign/sql-linea-base.log)
- Los nueve casos de ReasonsPresentationTest comparan texto y marcado exactos con las tarjetas y el formulario en línea. Pasaron en la línea base y fallan con la nueva estructura. La prueba histórica se conservó.
