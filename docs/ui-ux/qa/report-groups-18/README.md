# Reportes organizados por Resumen, Ventas y Caja

Implementado y validado el 02/12/2026. La autorización de los tres ajustes de pruebas está registrada en [la propuesta](test-proposal.md).

## Navegación resultante

El menú principal Reportes contiene estos tres destinos, sujetos al permiso existente `reports.view`:

| Submenú | Destino inicial | Pestañas |
| --- | --- | --- |
| Resumen | `/reports` | Resumen general existente, sin pestañas adicionales |
| Ventas | `/reports/sales` | Ventas, Productos más vendidos, Métodos de pago |
| Caja | `/reports/cash-movements` | Movimientos de efectivo, Sesiones Cash, Arqueos y cierres, Descuentos, Correcciones |

Los nueve reportes aparecen una sola vez. El submenú y la pestaña activos se indican mediante `aria-current="page"`. Las pestañas son enlaces GET nativos: funcionan con teclado y conservan el período comercial consultado. En móvil tienen desplazamiento horizontal; en escritorio se presentan en una fila. Las rutas individuales, enlaces existentes, filtros, tablas ordenables, cálculos y exportaciones mantienen su comportamiento.

## Archivos

- `Modules/Reports/app/Http/ReportNavigation.php`: agrupación de presentación, sin lógica financiera.
- `Modules/Reports/resources/views/navigation.blade.php`: los tres submenús.
- `Modules/Reports/resources/views/tabs.blade.php`: pestañas del grupo actual.
- `Modules/Reports/resources/views/index.blade.php`: sustituye el selector plano de nueve reportes por el partial de pestañas.
- `public/css/ui/report-admin.css`: presentación y desplazamiento de las pestañas.
- Nueva prueba `tests/Feature/ReportGroupsTest.php`, helper explícito `tests/Support/ReportNavigationExpectations.php` y tres expectativas de navegación existentes adaptadas con autorización. Las fixtures históricas permanecen intactas.

No se modificaron servicios de consulta, controladores, rutas, permisos, autenticación, datos operativos, migraciones, dependencias ni configuración protegida. No se hicieron commits ni pushes.

## Validación ejecutada

| Comprobación | Resultado real |
| --- | --- |
| Línea base Feature + Architecture | 518 pruebas, 3051 aserciones; aprobado |
| Línea base Pint / Larastan | Ambos aprobados, salida 0 |
| Nueva cobertura de grupos, período y permisos | 11 pruebas, 169 aserciones; aprobado |
| Feature + Architecture final | 529 pruebas, 3220 aserciones; aprobado |
| SQL: páginas autorizadas, consultas y exportaciones | 22 pruebas, 558 aserciones; aprobado |
| Chrome 158 y Edge 158; 1366 y 390 px; claro y oscuro | 728 comprobaciones aprobadas, sin errores JavaScript |
| Pint completo / Larastan final | Aprobados, salida 0; sin errores de análisis |
| `git diff --check` | Salida 0; avisos CRLF/LF habituales |
| App `/up` y CSS administrativo en 8080 | HTTP 200 |
| Limpieza de la base independiente | `fresapos_test`, cero tablas de usuario restantes |

Comandos principales, ejecutados con PowerShell desde el repositorio:

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature tests/Architecture
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/ReportGroupsTest.php
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Integration/ReportAdministrationPresentationHttpTest.php tests/Integration/ReportsHttpTest.php tests/Integration/ReportExportsTest.php
.\scripts\local.cmd php vendor/bin/pint --test
.\scripts\local.cmd php vendor/bin/phpstan analyse --memory-limit=1G --no-progress
```

La primera ejecución de las tres pruebas históricas produjo 38 fallos de expectativas de navegación anterior. Tras la autorización se adaptaron solo esas expectativas. Una ejecución intermedia detectó espacios ausentes entre enlaces en el helper histórico; se corrigió el helper, conservando la comparación completa del contenido financiero. El nuevo test inicialmente usaba una expansión de array asociativo incompatible con `array_merge`; se corrigió antes de la validación final. Los resultados finales de la tabla están aprobados.

Los registros y XML están en [evidence](evidence/). [Las comprobaciones del navegador](browser/summary.json) y sus capturas usan vistas Blade con datos ficticios y sin conexión a SQL ni sesión operativa. Se probaron enlaces reales entre fixtures, teclado, menú móvil, pertenencia de pestañas, exportaciones presentes, dimensiones y ausencia de desbordamiento de página. Las peticiones autenticadas y las exportaciones reales se probaron aparte mediante PHPUnit contra SQL Server con `TestDatabaseGuard`.

La suite de integración completa y el navegador con sesión operativa real de extremo a extremo no se ejecutaron; no se presentan como aprobados. No quedan autorizaciones pendientes para este ajuste.
