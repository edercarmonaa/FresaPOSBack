# Expectativas de interfaz dentro de pruebas SQL

Estado: siete ajustes autorizados expresamente el 01/12/2026 y aplicados.

La ejecución de 109 pruebas SQL terminó con 106 aprobadas y tres fallos de presentación. Uno corresponde al XLSX ya autorizado y se ejecutó con la versión cargada antes de su ajuste; los otros dos exigen cuatro decimales en HTML. La búsqueda adicional de expectativas identifica otros formularios de la misma naturaleza.

Propuesta actualizada antes de modificar archivos: se identificó además una fixture de imágenes con captura de cuatro decimales. Esta versión de siete archivos sustituye la consulta pendiente de seis; no implica que se haya autorizado el archivo adicional.

Se propone ajustar exclusivamente estas siete pruebas existentes:

| Archivo | Cambio exacto permitido |
| --- | --- |
| `tests/Integration/CheckoutLivewireTest.php` | Vista de cambio: `assertSee('20.0000')` → `assertSeeText('20.00')`. Conservar rechazo, clave nueva, pagos mixtos y saldo SQL. |
| `tests/Integration/SaleReceiptsWebTest.php` | Ticket corregido visible: `360.0000` → `360.00`; conservar folio, permisos, bloqueo por corrección y datos históricos. |
| `tests/Integration/CashFinanceLivewireTest.php` | Saldo visible `100.00`; retiro insuficiente `100.01` en vez de `100.0001`, para seguir verificando fondos insuficientes con captura válida. |
| `tests/Integration/CashHttpTest.php` | Fondo visible `10.25` en vez de `10.2500`; conservar validaciones, duplicación, permisos y SQL. |
| `tests/Integration/PointOfSaleTest.php` | Total histórico visible `20.25`; conservar explícitamente los datos `10.1234` y `20.2468` de la venta. |
| `tests/Integration/CatalogHttpTest.php` | Rechazar captura `1.0001` y `999999999999999.9999`, aceptar `1.01` y `999999999999999.99`, y comprobar su formato visible con dos decimales. Conservar edición, estados, papelera, restauración y auditoría. |
| `tests/Integration/CatalogImagesTest.php` | En una única prueba de imagen, usar captura `2.12` en vez de `2.1234` y esperar almacenamiento `2.1200`. Conservar vista previa, sustitución, eliminación de imagen y conservación de los demás campos. La preservación de precios históricos con cuatro decimales se verifica por separado en la prueba nueva SQL. |

No se cambia ninguna expectativa de aritmética histórica, JSON, almacenamiento o seguridad. Esta autorización es independiente por la protección original sobre pruebas existentes. No se modificarán otros archivos de prueba.
