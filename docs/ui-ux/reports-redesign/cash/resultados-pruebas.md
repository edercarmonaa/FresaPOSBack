# Resultados reales de validación

Fecha: 9 de diciembre de 2026. PHP 8.3.36; comandos PowerShell desde la raíz. Ninguna suite SQL se ejecuta en paralelo con otra suite SQL. Las capturas usan HTML de Laravel con fixtures ficticias y conexión SQL deshabilitada; las pruebas de integración usan `sqlsrv_testing` y su salvaguarda `_test`.

## Línea base y comparación

| Verificación | Resultado inicial | Resultado posterior |
|---|---|---|
| PHPUnit Feature + Architecture | 878 pruebas, 5,075 aserciones, aprobado; 03:07.684 | **1,045 pruebas, 5,808 aserciones, aprobado**; 06:23.249 |
| Nuevas pruebas de caja | No existían | Primera repetición corregida: 166 pruebas/721 aserciones aprobadas. La suite completa incorpora también un caso adicional de nulos/estados desconocidos: 167 pruebas nuevas en total. |
| Pint | Aprobado | Aprobado después de corregir formato de archivo nuevo y finales de línea en ajuste autorizado. |
| Larastan | Sin errores, 447 unidades | **Sin errores**, 451 unidades. |
| Navegador inicial | 720 comprobaciones; 18 fallos visuales de superposición preexistentes, sin errores JavaScript | Primera matriz posterior: 5,940 aprobadas. Repetición con orden DOM y columnas móviles: **6,150 aprobadas**, sin errores JavaScript. |
| Salud local | No modificada | GET `http://127.0.0.1:8080/up`: **200**. |
| Integridad del diff | Árbol limpio | `git diff --check` aprobado; sin diferencias en backend, rutas, contratos, configuración, dependencias ni layout global. |

Las duraciones corresponden a ejecuciones reales con cargas paralelas diferentes; no son una comparación de rendimiento del producto.

## Comandos

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit --testsuite Feature,Architecture
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/CashReportPresentationTest.php
.\scripts\local.cmd php vendor/laravel/pint/builds/pint --test
.\scripts\local.cmd php vendor/phpstan/phpstan/phpstan analyse --memory-limit=512M
```

La selección SQL inicial fue `--testsuite Integration --filter Report`. La inspección posterior con `--list-tests` confirmó **57 casos**, incluidos dos de aceptación, uno de concurrencia y uno de carga con 1,001 ventas sintéticas, además de los 53 casos de las cinco clases principales. Por eso tardó más que la selección acotada habitual. Comenzó antes de la implementación y continuó durante los cambios visuales; no se interpreta su tiempo como rendimiento del nuevo diseño. Los componentes funcionales SQL permanecieron intactos.

La regresión final se acota a las cinco clases, usando `--%` de PowerShell para conservar las comillas del filtro al atravesar el lanzador `.cmd`:

```powershell
.\scripts\local.cmd --% php vendor/phpunit/phpunit/phpunit --testsuite Integration --filter "OperationalReportsTest|ReportFiltersSqlServerTest|ReportsHttpTest|ReportExportsTest|ReportAdministrationPresentationHttpTest"
```

El inventario de este comando confirmó **53 casos**: 28 + 3 + 12 + 9 + 1. No se repite la carga de 1,001 ventas.

Las herramientas privadas de QA se ejecutaron con:

```powershell
.\scripts\local.cmd php .tools/cash-redesign-export.php before
.\scripts\local.cmd php .tools/cash-redesign-export.php after
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' .tools/cash-redesign-browser.cjs before
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' .tools/cash-redesign-browser.cjs after
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' .tools/cash-redesign-browser.cjs after layout
```

Las herramientas `.tools` son recursos locales de QA; las referencias, fixtures, pruebas y evidencias necesarias para la revisión quedan en el repositorio.

## Fallos encontrados y tratamiento

- La primera invocación SQL perdió las comillas del filtro al atravesar `.cmd`: terminó con código 255 antes de ejecutar correctamente el comando previsto. Se corrigió el lanzamiento; no es un resultado de validación SQL.
- La ejecución paralela de renderizadores provocó `rename(...): Acceso denegado` sobre la caché compilada de Blade. Se aisló la caché privada del exportador y se repitieron las pruebas en secuencia. El generador inicial de capturas falló por ese conflicto; no se usaron páginas incompletas para emitir aceptación.
- Dos aserciones nuevas de QA utilizaban una búsqueda de texto inadecuada: signo separado por marcado y cifra sin separador de miles. Se corrigieron para comparar el texto DOM y el formato real. No se cambió el comportamiento financiero para satisfacerlas.
- La ejecución histórica intermedia de reportes registró 577 pruebas, 2,844 aserciones, un error de caché y 74 fallos. Dos eran las aserciones nuevas anteriores; **72 casos históricos** exigían etiquetas/estructura visual previas. Los ajustes de cinco archivos se aplicaron después de la autorización expresa del usuario. La suite completa final pasa, conservando todas las comprobaciones de errores, JavaScript, permisos, cifras y límites.
- La primera comprobación final de Pint señaló dos archivos: importaciones del archivo nuevo y finales de línea del ajuste comercial autorizado. Corregidos; Pint aprobado.
- Las 18 superposiciones iniciales se concentraban en movimientos, sesiones y arqueos a 1920 px, en ambos navegadores y los tres temas. La corrección es local a caja.

## Cobertura y límites

Se comparan datos, controles, opciones, atributos funcionales, enlaces, tablas, métricas, identidades, observaciones y límites. Las pruebas nuevas verifican nulos de sesiones abiertas/correcciones activas, tipos y unidades de descuentos, estados desconocidos, escenarios de compensación de diferencias, signos, escala con datos originales y ausencia de mutación del DTO. Las cuatro vistas anteriores conservan su contrato.

La matriz visual cubre ambos navegadores, seis resoluciones y los tres temas. Comprueba desbordamiento, filtros avanzados por teclado, fechas personalizadas, asociación de tamaño de página, GET nativo, filtros aplicados en exportación, estados vacíos, signos, nulos, valores grandes, contenido extenso, permisos de exportación y contraste de textos seleccionados. Las peticiones GET se interceptan con HTML estático; no se ejecutan operaciones financieras en el navegador.

Pendientes complementarios: sesión operativa autenticada de extremo a extremo, lector de pantalla real, auditoría completa WCAG, despliegue Azure/cPanel e inspección manual renovada de documentos PDF/XLSX. No se certifica accesibilidad ni se atribuye una mejora de rendimiento al rediseño.

## Cierre de ejecuciones

La selección SQL amplia completó **57 pruebas, 1,014 aserciones, aprobadas**, en 29:16.123. Incluye carga de 1,001 ventas y concurrencia. La matriz final extendida completó **6,150 comprobaciones, sin fallos ni errores JavaScript**, en Chrome 158.0.8127.108 y Edge 158.0.4370.61.

Tras observar el último ajuste visual necesario en el folio se añadió ancho mínimo y texto sin corte. La revisión posterior de layout completó **2,742 comprobaciones aprobadas**, sin errores JavaScript, nuevamente con ambos navegadores, seis resoluciones y tres temas. Los folios permanecen en una línea y la columna identificadora no cubre otras columnas en móvil.

La regresión SQL acotada terminó con **53 pruebas, 899 aserciones, aprobadas**, en 03:05.679. Las cinco clases conservan los resultados de permisos, arqueo ciego, datos históricos, errores seguros, filtros, exportaciones PDF/XLSX y acceso HTTP.

La comprobación posterior de limpieza devolvió exactamente `{"database":"fresapos_test","remaining_user_tables":0}`. No quedaron tablas de usuario de las pruebas. No se ejecutaron operaciones destructivas ni se insertaron fixtures en `fresapos`.

## Comparación visual medida

Misma fixture, Chrome, tema claro, 1366×768. Altura del contenido `main` y posición superior de tabla, en píxeles CSS; no se mide rendimiento ni se extrapola a otras resoluciones.

| Vista | Altura antes → después | Tabla antes → después | Extremo inferior de KPI |
|---|---|---|---|
| Movimientos | 940 → 867 | 777.69 → 731.20 | 613.11 |
| Sesiones | 928 → 867 | 765.69 → 731.20 | 613.11 |
| Arqueos | 1,101 → 895 | 805.69 → 759.00 | 622.91 |
| Descuentos | 1,126 → 1,037 | 963.97 → 900.80 | 602.11 |
| Correcciones | 1,298 → 970 | 765.69 → 720.20 | 602.11 |

En estas cinco muestras los KPI principales quedan dentro de la primera pantalla de 768 px y el contenido requiere menos altura. La tabla de descuentos sigue debajo de la primera pantalla porque se conservan las diez métricas; no se ocultan para mejorar artificialmente la medición.

Evidencias: 20 capturas iniciales, 120 de estados posteriores y 20 del layout definitivo, en `evidencias/before`, `after` y `after-layout`. Las comparaciones finales usan `after-layout` para las vistas normales; `after` conserva los estados extensos y filtros activos. Registros de comandos completados en `evidencias/pruebas`.

## Estado final

`git diff --check`: aprobado. HEAD permanece en `7de954db9670b3fe1bc031c9a1854ff52bc1edec`. Cambios locales sin commits, pushes, merges ni despliegues. Se verificó ausencia de diferencias en `Modules/Reports/app`, rutas de Reports, módulos Cash y Sales, configuración, `.env`, Composer, layout global y sus estilos. Las cinco pruebas históricas modificadas corresponden exactamente a la autorización de esta etapa. Los helpers y fixtures anteriores permanecen intactos.

**ACEPTADO CON OBSERVACIONES.** No se detectaron regresiones en las suites ejecutadas. Las observaciones son las verificaciones complementarias de sesión operativa autenticada y accesibilidad completa enumeradas arriba; no se presentan como ejecutadas. No hay decisiones de implementación ni permisos pendientes.
