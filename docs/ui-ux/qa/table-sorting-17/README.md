# Filtros de Productos y ordenación desde las tablas

Entrega verificada el 02/12/2026. La autorización de las tres pruebas existentes está registrada en [la propuesta](test-proposal.md).

## Comportamiento

- Productos muestra Buscar producto, Categoría y Estado en el bloque principal. El selector de categoría incluye también los resultados posteriores a las primeras cien opciones. La vista de papelera conserva sus permisos. «Por página» queda junto a la paginación.
- Los encabezados permiten alternar ascendente/descendente y muestran la dirección aplicada. Una columna nueva comienza ascendente. Cambiar el orden vuelve a la primera página y conserva los filtros.
- Se cubren las seis tablas web actuales: Productos, Categorías, Movimientos de efectivo, Historial de cierres, Sesiones de acceso y Reportes (sus nueve variantes).
- En reportes se ofrecen las columnas que admite su contrato de consulta. Los enlaces conservan filtros y tamaño de página; las exportaciones mantienen el orden aplicado. Los selectores anteriores quedan como alternativa sin JavaScript y se ocultan cuando los encabezados están disponibles.
- Imagen, acciones y detalle autorizado permanecen sin ordenación. Las tablas de documentos PDF son estáticas.
- Los importes se ordenan numéricamente en SQL Server. El servidor filtra y ordena antes de paginar; los desempates incluyen un identificador estable. Sesiones conserva su límite de cincuenta registros, aplicado después del orden.

## Implementación

`TableOrder` valida columnas y dirección. Cada componente vuelve a comprobar los permisos al ordenar; las consultas usan listas explícitas de columnas. El nombre histórico de caja se obtiene del resumen confirmado, sin sustituirlo por el nombre actual. Las consultas conservan el alcance del usuario y no modifican recibos ni saldos.

Los recursos locales `public/js/ui/table-sorting.js` y `public/css/ui/table-sorting.css` proporcionan botones o enlaces, indicadores y `aria-sort`. Se admite teclado y se recuperan los controles después de los reemplazos DOM de Livewire. No se añadió DataTables, dependencias Composer, Node, Vite ni migraciones.

## Línea base y resultados reales

Todos los comandos se ejecutaron desde el repositorio con PowerShell y el PHP local:

| Validación | Resultado |
| --- | --- |
| Línea base: PHPUnit Feature + Architecture | 515 pruebas, 3046 aserciones; aprobado |
| Línea base: Pint / Larastan | Ambos con salida 0 |
| PHPUnit Feature + Architecture tras los cambios | 518 pruebas, 3051 aserciones; aprobado |
| SQL: ordenación y regresiones seleccionadas | 104 pruebas, 1443 aserciones; aprobado |
| SQL adicional: combo de 102 categorías, filtros y reinicio de página | 1 prueba, 8 aserciones; aprobado |
| Presentación de reportes después del ajuste final de tamaño de página | 40 pruebas, 392 aserciones; aprobado |
| Chrome 158 y Edge 158, 1366 y 390 px, claro/oscuro | 456 comprobaciones aprobadas; sin errores JavaScript |
| Pint completo, y nuevo caso SQL formateado | Aprobado |
| Larastan final | Sin errores, salida 0 |
| `git diff --check` | Salida 0; solo avisos habituales CRLF/LF |
| `/up`, CSS y JavaScript en el puerto 8080 | HTTP 200 en los tres recursos |
| Base independiente al terminar | `fresapos_test`, cero tablas de usuario restantes |

Comandos principales:

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature tests/Architecture
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Integration/TableSortingSqlServerTest.php tests/Integration/CatalogHttpTest.php tests/Integration/CashFinanceTest.php tests/Integration/CashReconciliationTest.php tests/Integration/AuthenticationTest.php tests/Integration/ReportsHttpTest.php tests/Integration/ReportExportsTest.php
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Integration/TableSortingSqlServerTest.php --filter test_product_header
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/ReportPresentationTest.php tests/Feature/ReportAdministrationPresentationTest.php
.\scripts\local.cmd php vendor/bin/pint --test
.\scripts\local.cmd php vendor/bin/phpstan analyse --memory-limit=1G --no-progress
```

La primera ejecución detectó una propiedad incorrecta en el nuevo test SQL y un error de compilación del nuevo bloque de metadatos Blade. Ambos se corrigieron y se volvieron a ejecutar las validaciones afectadas. Una comprobación del navegador esperaba una columna de acciones inexistente en movimientos; se corrigió esa comprobación privada. Los resultados de la tabla corresponden a ejecuciones posteriores aprobadas.

Los XML y registros están en [evidencia](evidence/). Las capturas y las 456 comprobaciones están en [browser](browser/summary.json). La revisión visual confirmó los filtros en escritorio y móvil, en ambos temas; la tabla conserva su desplazamiento horizontal en pantallas estrechas.

## Alcance de las verificaciones

Las pruebas SQL utilizan exclusivamente `sqlsrv_testing` y `TestDatabaseGuard`. Comprueban importes entre páginas, categorías y estados en ambas direcciones, filtros, rechazos de columnas/direcciones ajenas a la lista permitida, saldos y resúmenes inalterados, y orden antes del límite de sesiones. Las regresiones existentes comprueban permisos, autenticación y exportaciones. No se ejecutó la totalidad de la suite de integración ni se tomó una línea base SQL previa a este ajuste.

El navegador usó HTML generado por las vistas Blade con datos ficticios y sin acceso a SQL. Se simuló la respuesta de `sortBy` para comprobar teclado, indicadores y recuperación tras reemplazos DOM; esto no equivale a una prueba de navegador con Livewire autenticado de extremo a extremo, que queda pendiente. El servidor y las consultas reales se comprobaron separadamente con PHPUnit y SQL Server.

No se modificaron conexión, autenticación de Windows, base operativa `fresapos`, cálculos financieros, dependencias, configuración protegida ni fixtures históricas. No se hicieron commits ni pushes. No quedan decisiones pendientes para este ajuste.
