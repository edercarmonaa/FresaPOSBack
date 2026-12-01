# Formularios de productos y categorías en modales

01/12/2026. Implementado y validado; sin autorizaciones pendientes.

## Comportamiento

- Crear producto, Editar producto, Crear categoría y Editar categoría muestran su formulario en un diálogo nativo, con foco inicial en Nombre y fondo bloqueado.
- Se conservan los campos, botones Guardar y Cancelar, validaciones, permisos, confirmaciones y manejo de imágenes existentes. Los encabezados y acciones permanecen visibles y el cuerpo del formulario se desplaza internamente.
- Los errores también se muestran dentro del modal. Productos incluye Buscar categoría dentro del formulario, utilizando el binding existente, para poder acotar las primeras 100 coincidencias sin salir del diálogo. Se mantiene el buscador exterior para los filtros del listado.
- Escape solicita la misma acción `closeForm` que Cancelar y espera la respuesta del servidor. Un error conserva el formulario abierto; guardar correctamente o cancelar lo retira mediante el estado Livewire existente. El foco vuelve al botón que lo abrió.
- Si se reemplaza el DOM de un diálogo abierto, se recupera su estado modal nativo, evitando el problema de posición previamente corregido en Caja.

Los cambios funcionales se limitan a las vistas de catálogo, un recurso JavaScript local y CSS. No se modificaron componentes PHP, contratos, servicios, reglas de precios, persistencia, migraciones, configuración ni dependencias. No se realizaron escrituras en el catálogo operativo, commits o pushes.

## Validación ejecutada

Comandos PHP ejecutados en PowerShell desde la raíz mediante `scripts\local.cmd`:

| Comprobación | Línea base | Resultado final |
|---|---|---|
| `php vendor/phpunit/phpunit/phpunit tests/Feature tests/Architecture` | 508 pruebas, 2979 aserciones; aprobadas | 515 pruebas, 3046 aserciones; aprobadas |
| Dirigidas: `CatalogModalTest.php` y `CatalogPresentationTest.php`, bajo `tests/Feature/` | No se repitió por separado antes de editar; incluido en la suite base | 14 pruebas, 129 aserciones; aprobadas |
| SQL: `CatalogHttpTest.php`, `CatalogImagesTest.php`, `CatalogPresentationHttpTest.php`, bajo `tests/Integration/` | No se repitió una tanda SQL previa a este cambio | 44 pruebas, 619 aserciones; aprobadas |
| Pint `--test` | Aprobado | Aprobado |
| Larastan `analyse --no-progress` | Sin errores | Sin errores |
| Chrome y Edge: crear y editar ambos tipos de entidad | No ejecutado sobre el diseño anterior | 460 comprobaciones aprobadas; cero fallos y cero errores JavaScript |

Las pruebas SQL usan exclusivamente `fresapos_test`, con TestDatabaseGuard. Cubren guardado y edición, captura retenida tras errores, permisos, contexto de sesión, límites y validaciones, asignaciones de categorías, carga/preview/reemplazo/eliminación de imágenes y recursos de las páginas administrativas. Al terminar quedaron cero tablas de usuario en la base de pruebas.

Las pruebas nuevas comprueban los diálogos de crear y editar, títulos, formulario, acciones existentes, errores interiores, buscador, permisos del campo de imagen y captura de dos decimales. La única prueba existente modificada es `tests/Feature/CatalogPresentationTest.php`, conforme a la [autorización expresa](authorization.md). Conserva la comparación de todos los controles originales; no se modifican fixtures ni otras pruebas existentes.

La revisión de navegador usa fixtures Blade con datos ficticios, sin sesión real, SQL ni hidratación Livewire. Simula la inserción y retirada del formulario por el servidor; no guarda datos. Verifica apertura nativa, título, acciones, foco, Tab/Shift+Tab, errores interiores, categoría e imagen, ajuste del cuadro y controles, Escape sin cierre anticipado, recuperación tras reemplazar el diálogo y retorno de foco al cancelar. La persistencia y seguridad reales se verifican por PHPUnit contra SQL Server.

Se probaron Chrome 158.0.8127.37 y Edge 158.0.4370.45, temas claro/oscuro, anchos 1366/390/320 en Chrome y 1366/390 en Edge, altura 844. Se inspeccionaron las capturas de producto en edición a 320 píxeles y categoría nueva en escritorio.

La aplicación local responde HTTP 200 en `/up`, `/login`, `/js/ui/catalog-modal.js` y `/css/ui/catalog.css`. Para cargar los nuevos recursos en una pestaña existente, recargar con Ctrl+F5.

Evidencia: [browser/summary.json](browser/summary.json), [producto en móvil](browser/chrome-dark-320-products-edit.png), [categoría en escritorio](browser/edge-light-1366-categories-create.png).

No se ejecutó toda la suite de integración del sistema ni se declara resuelto el fallo previo de navegación de PointOfSaleTest, ajeno a este ajuste.

## Repetición de la revisión visual

Con el runtime y Playwright privados de QA ya disponibles, desde PowerShell:

```powershell
New-Item -ItemType Directory -Force .tools/catalog-modal-fixtures | Out-Null
.\scripts\local.cmd php docs/ui-ux/qa/catalog-modals-14/export-fixtures.php
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' docs/ui-ux/qa/catalog-modals-14/verify-modals.cjs
```
