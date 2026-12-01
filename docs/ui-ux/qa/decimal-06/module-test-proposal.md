# Excepción puntual: inventario de migraciones

La suite ejecutada tiene 121 fallos: 120 corresponden a las expectativas visuales de los ocho archivos ya autorizados; el restante es `ModuleRegistrationTest::test_routes_and_tests_are_discoverable_without_placeholder_endpoints`.

Se propone modificar únicamente `tests/Feature/ModuleRegistrationTest.php`, añadiendo `2026_12_01_000020_version_sale_monetary_precision.php` al final de la lista esperada de migraciones de Sales. No se cambia ninguna otra condición, ruta, proveedor ni comprobación de los trece módulos.

Motivo: la migración aditiva identifica operaciones nuevas con precisión de centavos y deja NULL en todas las ventas históricas, sin recalcularlas. La prueba mantiene el inventario exacto y debe reconocer ese archivo nuevo. Se solicita autorización independiente por la protección original sobre pruebas existentes.
