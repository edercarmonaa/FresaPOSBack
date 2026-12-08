# Filtros de Reportes por nombre y período

Implementado y validado el 08/12/2026. La autorización de las dos pruebas existentes está registrada en [la propuesta](test-proposal.md).

## Comportamiento

Aplicado a los nueve reportes de Resumen, Ventas y Caja, según los filtros admitidos por cada reporte:

- Desde y Hasta aparecen únicamente cuando Período está en Personalizado. En los cinco períodos predefinidos quedan ocultos y deshabilitados, por lo que no se envían fechas explícitas incompatibles con ese período.
- El controlador conserva en pantalla el período solicitado. Las fechas normalizadas del resultado y de las exportaciones siguen usando el contrato anterior; no se alteraron los cálculos del rango comercial.
- «Ventas que usaron este método» se cambió por «Tipo de pago», manteniendo el significado del filtro para ventas con pagos mixtos.
- «Hoy / limpiar» ahora se llama «Limpiar» y conserva el destino sin parámetros del reporte actual.
- Empleado, Producto y Categoría usan selectores con nombres. El valor enviado sigue siendo el ULID del registro, evitando coincidencias ambiguas por texto o cambios en los contratos de consulta y exportación.
- Los nombres son los actuales del registro, incluidos los inactivos y eliminados lógicamente, para permitir consultas históricas. Los snapshots financieros conservan sus nombres históricos. Si una selección previa ya no tiene nombre disponible, se conserva su identificador interno con una etiqueta «no disponible», evitando ampliar silenciosamente la consulta a todos los registros.

## Arquitectura y seguridad

`ReportFilterOptions`, en Core, define un contrato mínimo de nombres para filtros. Users y Catalog registran sus propias lecturas mediante servicios etiquetados. Reports coordina esas lecturas con `ReportFilterChoices`, sin importar ni modificar modelos internos de otros módulos. La matriz de dependencias no cambia.

El coordinador comprueba la autorización específica del reporte. Cada fuente vuelve a comprobar el estado del actor y los permisos financieros necesarios, y devuelve exclusivamente identificadores y nombres. La fuente de catálogo solo se consulta cuando el reporte admite productos o categorías; Caja no recibe filtros adicionales incompatibles con su contrato. No se requiere conceder permisos de administración de usuarios o catálogo para leer nombres dentro de un reporte financiero autorizado.

El script inline histórico de filtros se conserva byte a byte. El recurso local `public/js/ui/report-filters.js` añade la visibilidad de las fechas; la vista ya entrega el estado inicial oculto/deshabilitado desde el servidor. El CSS evita que las reglas de los labels anulen el atributo `hidden`.

No se modificaron cálculos, operaciones financieras, tablas, migraciones, motor SQL, autenticación, API, exportaciones, dependencias, configuración protegida ni fixtures históricas. No se hicieron commits ni pushes.

## Resultados reales

| Comprobación | Resultado |
| --- | --- |
| Línea base Feature + Architecture | 529 pruebas, 3220 aserciones; aprobado |
| Línea base Pint / Larastan | Ambos con salida 0 |
| Nueva cobertura de filtros | 55 pruebas, 913 aserciones; aprobado |
| Feature + Architecture final | 584 pruebas, 4133 aserciones; aprobado |
| SQL: filtros, páginas autorizadas, consultas y exportaciones | 25 pruebas, 673 aserciones; aprobado |
| Dos contratos históricos de presentación adaptados | 40 pruebas, 392 aserciones; aprobado |
| Chrome 158 y Edge 158, 1366 y 390 px, claro/oscuro | 976 comprobaciones aprobadas, sin errores JavaScript |
| Pint completo / Larastan | Aprobados, salida 0; sin errores |
| `git diff --check` | Salida 0; aviso CRLF/LF habitual |
| `/up` y nuevo recurso JS en 8080 | HTTP 200 |
| Base independiente al terminar | `fresapos_test`, cero tablas de usuario restantes |

Comandos ejecutados con PowerShell desde el repositorio:

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature tests/Architecture
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/ReportFiltersTest.php
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/ReportPresentationTest.php tests/Feature/ReportAdministrationPresentationTest.php
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Integration/ReportFiltersSqlServerTest.php tests/Integration/ReportAdministrationPresentationHttpTest.php tests/Integration/ReportsHttpTest.php tests/Integration/ReportExportsTest.php
.\scripts\local.cmd php vendor/bin/pint --test
.\scripts\local.cmd php vendor/bin/phpstan analyse --memory-limit=1G --no-progress
```

Las pruebas SQL comprueban las nueve páginas, períodos predefinidos y personalizados, selección por identificadores, nombres de registros renombrados/inactivos/eliminados, denegación de acceso y ausencia de cambios financieros. Usan exclusivamente la base protegida por `TestDatabaseGuard`.

La ejecución inicial de las pruebas históricas produjo 36 fallos de expectativas, porque exigían las etiquetas y campos anteriores. Tras la autorización se adaptaron sus expectativas con un helper explícito que transforma solo HTML histórico. Se corrigieron también entidades HTML y espacios de ese helper; la vista actual nunca se normaliza para ocultar diferencias. El resultado final conserva las verificaciones completas de contenido financiero, filtros, tablas, enlaces, límites PDF/XLSX, scripts, permisos, errores y paginación.

Los registros y XML están en [evidence](evidence/). [Las 976 comprobaciones de navegador](browser/summary.json) utilizan vistas Blade con datos ficticios y sin sesión ni SQL operativo. Verifican cambios de período, visibilidad y envío de fechas, nombres visibles, identificadores enviados, etiquetas, enlace Limpiar y dimensiones. Las consultas autenticadas y exportaciones reales se comprueban separadamente con PHPUnit SQL.

No se ejecutó la suite de integración completa ni el navegador con una sesión operativa real de extremo a extremo. No se presentan como aprobados. No quedan decisiones o autorizaciones pendientes para este ajuste.
