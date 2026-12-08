# Validación funcional, financiera y visual

## Matriz de protección

| Área | Comprobación |
| --- | --- |
| Consultas de las tres vistas | Mismas clases SQL/HTTP antes/después; ninguna consulta o servicio modificado |
| Parámetros, filtros individuales/combinados, fechas y sesión | Comparación exacta de controles, opciones y FormData; GET nativo y asociación del selector de filas; reglas backend intactas |
| Navegación, ordenamiento y paginación | Enlaces, rutas, parámetros, columnas, dirección y opciones comparados; script de ordenamiento global intacto |
| Totales, descuentos y promedio | Diez métricas de Ventas y doce de Pagos, sin duplicarlas ni perder valores; promedio nulo distinto de cero |
| Productos históricos y cantidades | Datos, nombres, categorías, ID, orden de filas, cantidades e importes comparados con la vista anterior; ninguna consulta al catálogo añadida |
| Participaciones | Ancho SVG igual al porcentaje recibido; valor numérico conservado, sin sumar página ni calcular porcentajes nuevos |
| Pagos individuales/mixtos y aplicaciones | `OperationalReportsTest`, `ReportFiltersSqlServerTest`, `ReportsHttpTest`; conteos de aplicaciones separados de ventas |
| Diferencias positivas/negativas/cero | Magnitud y signo preservados; cero sin operaciones neutral y causas no inferidas |
| Exportaciones, límites, permisos y auditoría | `ReportExportsTest` y HTTP; mismos POST, CSRF, parámetros aplicados y límites de 300/301/1,000/1,001 |
| Seguridad de texto | Fixtures con contenido malicioso en productos, categorías, empleados y métodos; comparación y navegador sin HTML ejecutable |
| Otros seis reportes | Prueba explícita de equivalencia con las vistas previas; nuevos estilos/listeners limitados a las tres vistas |

La suite nueva contiene **96 pruebas / 456 aserciones**, todas aprobadas: 90 combinaciones de vista, estado y permiso, más comprobaciones de prioridades, alcance/historia, ceros/participaciones inválidas, signos/mutaciones, protección de otros reportes y todos los estados del enum de ventas. La primera ejecución aprobó 95 pruebas / 446 aserciones; se añadió después la comprobación de los cinco estados reales, incluido `reopened`. Resultado completo definitivo: **878 pruebas / 5,075 aserciones**, aprobado; SQL seleccionado **53 / 899**, aprobado.

Los datos JSON usados en las 45 variantes comerciales tienen el mismo SHA-256 antes/después: `D7386167D7EC0673DE84D5B67AEFB0D510EE65570AB56DD65F8D89CA0F6E6A57`. Además, cada caso comprueba que renderizar no muta el DTO recibido. Los datos son exclusivamente ficticios para QA; no representan operaciones reales ni se escriben en `fresapos`.

Las tres adaptaciones de pruebas históricas fueron [autorizadas expresamente](test-proposal.md). Solo se cambian imports y el extractor de las comparaciones señaladas. El helper nuevo reconoce equivalencias visuales explícitas y delega en el anterior. Las pruebas de mutación detectan cambios de importes, participaciones, método y ruta de exportación; no se normalizan datos financieros para ocultar diferencias.

## Ejecuciones

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature tests/Architecture
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/CommercialReportPresentationTest.php
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Integration/OperationalReportsTest.php tests/Integration/ReportFiltersSqlServerTest.php tests/Integration/ReportsHttpTest.php tests/Integration/ReportExportsTest.php tests/Integration/ReportAdministrationPresentationHttpTest.php
.\scripts\local.cmd php vendor/laravel/pint/builds/pint --test --format=json
.\scripts\local.cmd php vendor/phpstan/phpstan/phpstan analyse --memory-limit=512M --no-progress
git -c core.safecrlf=false diff --check
```

Las pruebas SQL usan la base independiente y las salvaguardas existentes. No se ejecuta migración ni operación destructiva sobre `fresapos`. Los logs/XML se conservan en `evidencias/pruebas/`.

## Fallos diferenciados

- Línea base automatizada funcional/SQL: sin fallos.
- Línea base visual: seis superposiciones verificadas en Productos a 1920 × 1080; registradas en `before/summary.json`.
- 72 comparaciones históricas exigían etiquetas y nodos de la presentación previa. Se registró el fallo y se adaptaron con autorización sin quitar casos ni aserciones. Las nuevas pruebas independientes ya estaban aprobadas.
- Pint detectó dos imports sin uso tras la adaptación. Se retiraron únicamente esos imports en los archivos autorizados y la ejecución final quedó aprobada. Larastan sin errores.

## Cobertura y límites

Navegador con vistas reales y datos ficticios, Chrome/Edge, temas claro/oscuro/automático y resoluciones exactas: 1920 × 1080, 1440 × 900, 1366 × 768, 1024 × 768, 768 × 1024 y 390 × 844. Matriz ampliada de estados a 1366 y 390 px; las demás resoluciones usan el estado normal. El modo automático se prueba cambiando preferencias del sistema emuladas.

La prueba GET del navegador recibe una respuesta estática controlada: verifica el envío nativo y los parámetros, mientras la suite SQL/HTTP valida por separado el backend real. No equivale a una sesión autenticada operativa de extremo a extremo. El contraste se mide sobre texto y estados seleccionados; teclado, etiquetas y tablas se prueban con los controles reales. No constituye certificación completa WCAG ni validación manual con lector de pantalla.

Resultado final de navegador: **3,312 comprobaciones aprobadas**, sin errores JavaScript. Chrome 158.0.8127.108 y Edge 158.0.4370.61. Se verifican apertura real mediante Enter y foco conservado, valores de filtros al colapsar, GET con per_page 50, fechas personalizadas, exportaciones aún ligadas a filtros aplicados, tema automático ante cambios de preferencia, no desbordamiento global, contraste seleccionado y alcance de página. La distribución final de pagos se encuentra integrada en su tabla; no duplica datos en un gráfico separado.

No se ejecutan carga/concurrencia ni la suite SQL de módulos ajenos al cambio. No se modifica la generación de PDF/XLSX; sus pruebas de exportación reales se repiten. No se hace nueva inspección manual de sus documentos. No se conecta a Azure, no se despliega a cPanel ni se publica información. No se afirma mejora de rendimiento.
