# Separadores de miles en importes y conteos

Fecha: 08/12/2026. Cambio implementado; los cuatro ajustes de pruebas existentes fueron autorizados expresamente en [la propuesta](test-proposal.md).

Los importes y decimales visibles usan coma de miles y punto decimal, con dos decimales: `1,234,567.90`. Los conteos enteros usan `12,345`. Aplicado a POS y sus paneles financieros, Caja, productos/categorías, paginación, reportes, tickets y exportaciones. Los precios del catálogo ya agrupaban miles.

`DecimalDisplay` conserva su comportamiento por defecto sin separadores: las vistas solicitan agrupación explícitamente. `IntegerDisplay` agrupa enteros como texto, sin pérdida de precisión por conversión a float. ReportPresentation distingue importes, decimales, conteos y texto. En XLSX se conserva el tipo numérico de las celdas y se cambia el formato decimal a `#,##0.00`.

No se cambian cálculos, captura, precisión almacenada, valores numéricos de API, identificadores, folios, fechas, atributos numéricos HTML, argumentos de paginación ni coordenadas SVG. No hay migraciones, dependencias nuevas, cambios de conexión, commits ni pushes.

## Resultados ejecutados

| Verificación | Línea base | Resultado final |
| --- | --- | --- |
| PHPUnit Feature + Architecture | 584 pruebas / 4,133 aserciones, aprobado | 597 pruebas / 4,164 aserciones, aprobado |
| PHPUnit SQL seleccionado | No ejecutada antes del cambio | 25 pruebas / 552 aserciones, aprobado |
| Pint | Aprobado | Aprobado |
| Larastan | Sin errores | Sin errores |
| Chrome y Edge, escritorio/móvil, claro/oscuro | No ejecutada antes del cambio | 472 comprobaciones aprobadas, sin errores JavaScript |
| `/up` | No registrada | HTTP 200 |
| Limpieza de integración | No registrada | `fresapos_test`, cero tablas de usuario remanentes |

Las 13 pruebas nuevas aportan 31 aserciones: exactitud del formato, signos, conteos grandes, conservación de texto/IDs y valores de captura; generación de PDF real y XLSX con celdas numéricas y formatos agrupados.

Comandos PowerShell ejecutados desde el repositorio:

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature tests/Architecture
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/GroupedNumbersTest.php
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/GroupedNumberExportsTest.php
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Integration/ReportExportsTest.php tests/Integration/ReportsHttpTest.php tests/Integration/CashPresentationHttpTest.php tests/Integration/PosPresentationHttpTest.php tests/Integration/PosFinancePresentationHttpTest.php tests/Integration/CatalogPresentationHttpTest.php
.\scripts\local.cmd php vendor/laravel/pint/builds/pint --test --format=json
.\scripts\local.cmd php vendor/phpstan/phpstan/phpstan analyse --memory-limit=512M --no-progress
```

La selección SQL se ejecutó contra la base independiente antes de completar algunos envoltorios de conteos visibles. Después de esos cambios se repitieron la suite web/arquitectura y los controles estáticos. No se ejecutó la suite SQL completa ni una sesión operativa Livewire de extremo a extremo.

## Evidencia y límites

[Resultados del navegador](browser/summary.json), capturas en `browser/` y registros/XML en `evidence/`. Navegadores Chrome 158.0.8127.108 y Edge 158.0.4370.61; anchos 1,366 y 390 px, ambos temas. Se revisaron visualmente capturas de POS móvil, ticket térmico, resumen de Caja y Reportes. Datos ficticios grandes montados desde las vistas actuales; no representan operaciones válidas ni aumentan límites de captura. Caja incluye su hoja de estilos y contenedor reales; la apertura del diálogo en este montaje aislado usa `showModal()`.

La revisión inicial detectó 40 diferencias en expectativas históricas de los cuatro archivos protegidos. Se adaptaron con la autorización recibida: solo el formato esperado y los envoltorios nuevos de presentación. Las fixtures y helpers históricos permanecen intactos. Una diferencia intermedia con una cifra grande seguida de punto final se corrigió en el helper nuevo y quedó aprobada en la suite final. La primera revisión móvil de POS necesitó regenerar las vistas tras completar el conteo de productos; el resultado final está en el JSON enlazado.

Las pruebas de exportación generan PDF y XLSX reales con datos ficticios. Se verificaron contenido HTML del PDF, generación del archivo y tipos/formatos de XLSX; no se realizó revisión visual independiente del PDF renderizado. No hay decisiones pendientes para este ajuste.