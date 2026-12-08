# Resultados de pruebas y límites

## Comandos ejecutados

Desde el repositorio con PowerShell y el PHP local existente:

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature tests/Architecture
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/ReportDashboardTest.php
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/ReportPresentationTest.php tests/Feature/ReportAdministrationPresentationTest.php
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Integration/OperationalReportsTest.php tests/Integration/ReportFiltersSqlServerTest.php tests/Integration/ReportsHttpTest.php tests/Integration/ReportExportsTest.php tests/Integration/ReportAdministrationPresentationHttpTest.php
.\scripts\local.cmd php vendor/laravel/pint/builds/pint --test --format=json
.\scripts\local.cmd php vendor/phpstan/phpstan/phpstan analyse --memory-limit=512M --no-progress
git -c core.safecrlf=false diff --check
```

Los registros y XML están en `evidencias/pruebas/`. Resultado definitivo: **782 pruebas / 4,619 aserciones** de Feature + Architecture y **53 pruebas / 899 aserciones** SQL, todas aprobadas. Pint aprobado, Larastan sin errores y diff sin errores de espacios. La base independiente quedó sin tablas de usuario remanentes y `/up` respondió 200.

## Línea base comprobada

- Feature + Architecture: 597 pruebas, 4,164 aserciones, aprobado.
- SQL: 53 pruebas, 899 aserciones, aprobado, usando cinco clases de reportes.
- Pint: aprobado. Larastan: sin errores.
- Navegador previo: 1,020 comprobaciones sin fallos ni errores JavaScript; datos ficticios, Chrome/Edge y los tres temas.
- Git inicialmente limpio, rama main y HEAD registrados en la auditoría.

## Fallos intermedios y correcciones

- 36 de las 40 pruebas históricas de presentación fallaron inicialmente por la nueva estructura/secuencia visual. La comparación rígida exigía la distribución anterior; se conserva el registro y solo se adaptaron los dos extractores autorizados. Las cuatro comprobaciones de error y JavaScript no fallaron ni se editaron.
- La primera compilación del atributo de alineación de encabezados detectó una comilla faltante. Se corrigió antes de avanzar y se renderizaron las 38 variantes del montaje.
- El montaje de navegador inicialmente utilizó `system` en lugar del valor real `auto`; se corrigió solo el script privado. Posteriormente se sustituyó una navegación GET abortada por una respuesta estática controlada, evitando el error de navegación de Chrome. Ninguno de estos fallos afectó lógica de la aplicación.
- La primera captura de QA dejaba abiertos los filtros después de comprobar su FormData; se restauró su estado antes de capturar. Se agregó una comprobación de semántica `dl/dt/dd` y se validó el estado definitivo.

## Cobertura visual

38 variantes generadas desde las vistas reales sin SQL: nueve reportes y estados de vacío, cero, no disponible, discrepancia positiva/negativa, filtros activos, serie de 90 días, límites y permiso de exportación. Anchos 1,920, 1,366, 1,024, 768 y 390 px; a 1,366 px altura de 768. Claro, oscuro y automático. El tema automático también se somete a preferencias de sistema claras y oscuras.

La matriz completa de estados se revisa a 1,366/390 px; en los otros anchos se revisan Resumen normal/activo y Ventas. Se comprueba desbordamiento global, asociación de etiquetas, datos enviados al cerrar filtros, fechas, GET nativo con filas por página, teclado del panel, enlaces de ordenamiento con todos los filtros, permiso de exportación, 19 métricas y diferencia entre cero y ausencia. Medición de contraste del texto seleccionado en Resumen usando colores computados: objetivo AA. Las tablas y series largas pueden desplazarse dentro de sus regiones.

Resultado definitivo: **3,686 comprobaciones aprobadas, cero fallos y cero errores JavaScript**, Chrome 158.0.8127.108 y Edge 158.0.4370.61. Hay 24 capturas antes y 24 después, además de mediciones de altura y posición en ambos JSON. Se revisaron visualmente Resumen claro, sobrante en oscuro, filtros activos en móvil, tabla de Ventas móvil y la captura inicial comparable. Las mediciones no representan una evaluación general de rendimiento ni una auditoría completa de accesibilidad.

## No ejecutado / limitaciones

- Sesión autenticada operativa en navegador de extremo a extremo: pendiente; QA visual controlada y pruebas SQL/HTTP se ejecutan por separado.
- Lector de pantalla real y auditoría completa WCAG 2.2 AA: pendiente; no se afirma certificación.
- Pruebas de carga, concurrencia y suite SQL de otros módulos: fuera de esta intervención visual, no ejecutadas. No se afirma mejora de rendimiento.
- Inspección manual de archivos PDF/XLSX exportados: no repetida; sus generadores, plantillas y contratos no se modificaron y las pruebas SQL de exportación reales pasaron antes/después.
- No se conectó a Azure ni se desplegó a cPanel. No hay cambios de infraestructura.
