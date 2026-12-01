# Propuesta de ajuste de pruebas protegidas

Fecha: 2026-12-01. Estado: autorización expresa recibida para estos ocho archivos.

El encargo original de modernización protege las «Pruebas funcionales existentes» y exige «solicitar autorización independiente» cuando sea necesario modificarlas. La autorización financiera de centavos no se interpreta como permiso para modificar esas pruebas.

Se propone modificar únicamente estas expectativas, conservando todas las comprobaciones de permisos, acciones, enlaces, escape, valores originales de datos e idempotencia:

| Archivo | Cambio propuesto |
| --- | --- |
| `tests/Feature/CashHistoryPresentationTest.php` | Esperar importes monetarios visibles con dos decimales; conservar filas, columnas, identificadores y botones del modal. |
| `tests/Feature/CashPresentationTest.php` | Adaptar solo el HTML esperado de las fixtures históricas a dos decimales y los atributos de captura. Conservar el arqueo ciego, mensajes, controles y scripts. |
| `tests/Feature/PosPresentationTest.php` | Adaptar importes visibles del HTML esperado y permitir exclusivamente las llamadas de formato en la comparación del código fuente. Conservar scripts, claves de componentes, permisos y ARIA. |
| `tests/Feature/PosFinancePresentationTest.php` | Adaptar el HTML esperado y su comparación de fuente para formato y captura a dos decimales. Conservar directivas operativas y condiciones financieras. |
| `tests/Feature/CatalogPresentationTest.php` | Esperar patrón de captura de dos decimales y longitud máxima 18 en el precio. Conservar los demás controles, permisos e imágenes. |
| `tests/Feature/ReportPresentationTest.php` | Adaptar únicamente las cantidades visibles del HTML esperado; conservar filtros, exportaciones y dimensiones de gráficos. |
| `tests/Feature/ReportAdministrationPresentationTest.php` | Igual adaptación visual; conservar todas las variantes, límites, enlaces y scripts. |
| `tests/Integration/ReportExportsTest.php` | Cambiar la expectativa del valor XLSX formateado de `123.4567` a `123.46`, conservando el valor numérico original `123.4567`, sus tipos y las protecciones contra fórmulas. |

La adaptación se aplicará al resultado esperado histórico, nunca al HTML actual, para que una regresión que vuelva a mostrar cuatro decimales siga fallando. No se modificarán las fixtures históricas. Se agregarán pruebas nuevas para cálculo en centavos, conservación de ventas antiguas y rechazo de capturas con más de dos decimales.

No se solicita modificar ninguna prueba adicional. Si aparece otra incompatibilidad protegida se documentará por separado.
