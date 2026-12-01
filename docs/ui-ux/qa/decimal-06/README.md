# Dos decimales: presentación, captura y operaciones nuevas

Fecha: 01/12/2026. Regla financiera y excepciones recibidas: [autorizaciones](authorization.md). Decisión técnica completa: [precisión monetaria](../../../precision-monetaria.md).

## Implementación

- Presentación con dos decimales en Caja, POS, catálogo, descuentos, correcciones, tickets, reportes web, PDF y formato de celdas XLSX. El archivo Excel mantiene el valor numérico original.
- Formularios web con patrón, longitud máxima y validación del servidor que rechaza más de dos decimales antes de registrar una intención.
- Ventas nuevas con precio y descuento redondeados a centavos, mitades hacia arriba. Ejemplo aprobado: 1.10 − 0.06 = 1.04. Pagos y efectivo recibido no admiten fracciones de centavo en estas ventas.
- Migración aditiva aplicada exclusivamente a `fresapos`. Ventas anteriores mantienen NULL/versión 4, sin UPDATE ni recálculo. Nuevas ventas usan versión 2; restricciones SQL de descuento y centavos activas y versión inmutable.
- Edición de nombre/imagen de un producto conserva el precio histórico si el precio no fue editado. Instantáneas, revisiones e intenciones antiguas conservan su compatibilidad.
- Almacenamiento y contratos JSON técnicos mantienen cuatro posiciones; la precisión económica de ventas nuevas es de centavos. Las cantidades enteras continúan siendo enteras. No se transforman notas, identificadores, fechas o coordenadas.

## Integridad operativa

Las huellas SHA-256 y cantidades de filas de ocho tablas operativas coinciden exactamente antes y después de la migración: ventas, líneas, pagos, correcciones, productos, sesiones, movimientos y arqueos. [Antes](operational-before.json), [después](operational-after.json). No había ventas abiertas/pausadas con fracciones de centavo. Una venta histórica que sí las tuviera se bloquea expresamente para cobro web, sin cambiar su saldo.

Los históricos pueden mostrar diferencias entre suma de filas redondeadas y agregado redondeado; no se reescriben para forzar conciliación visual. La regla de nuevas ventas evita el desacuerdo del ejemplo original, conservado como evidencia en [rounding-example.json](rounding-example.json).

## Validación ejecutada

| Comprobación | Resultado real |
| --- | --- |
| Línea base Feature + Architecture | 463 pruebas, 2803 aserciones, aprobadas; [JUnit](baseline.xml). |
| Estado intermedio solo presentación | 478 pruebas, 108 fallos por expectativas antiguas; [JUnit](presentation.xml). No representa el estado final. |
| Feature + Architecture tras política de pagos | 493 pruebas, 2858 aserciones, aprobadas. |
| Nuevas pruebas de centavos antes de añadir comprobación de ticket | 22 pruebas, 79 aserciones, aprobadas; incluyen 7 pruebas SQL y 15 de política/captura. |
| Validación financiera final | 64 pruebas, 538 aserciones, aprobadas; [JUnit](financial-final.xml). |
| Regresión financiera inicial | 109 pruebas, 850 aserciones, 3 fallos de expectativas visibles; no hubo errores. XLSX ya ajustado con autorización. Las dos expectativas HTML están incluidas en la consulta de integración. |
| Regresión de los siete archivos autorizados | **86 pruebas, 1295 aserciones: 85 aprobadas y 1 fallo de navegación**, sin errores; [JUnit](integration-authorized.xml). Todas las expectativas de decimales ajustadas pasan. |
| Revisión adicional de captura | 73 pruebas, 1060 aserciones, 6 fallos; cinco corresponden a captura/presentación antigua y otro a la condición de navegación indicada abajo. |
| Pint completo | Código 0, aprobado. |
| Larastan | Código 0, sin errores. |
| Chrome y Edge 158 | 137 comprobaciones sobre 104 vistas actuales, sin errores de JavaScript ni incumplimientos de formato/captura; [resumen](browser/summary.json). |
| Aplicación local | `/up` y `/login`: HTTP 200. `/api/v1/health` fue sondeado y devolvió 404; no existe una ruta de salud API registrada. [Sondeo real](local-health.json). |

La revisión de navegador usa datos ficticios, sin SQL, sesión ni hidratación Livewire. Los valores de captura se representan estáticamente con dos decimales; el rechazo real y los efectos financieros se verifican aparte mediante PHPUnit y SQL Server. Se revisaron visualmente ticket móvil, Caja, tabla de cierres y modal. Capturas en [browser/](browser/).

## Cierre y observación pendiente

La [propuesta de integración](integration-test-proposal.md) de siete archivos fue autorizada expresamente y aplicada. Se conservaron las aserciones SQL y las condiciones de seguridad. La regresión terminó con 85/86 pruebas aprobadas; el único fallo es la condición de navegación descrita a continuación, que quedó intacta. No quedan autorizaciones pendientes para los ajustes de decimales.

La prueba `PointOfSaleTest::test_pin_switch_rejects_snapshot_of_previous_employee_and_removes_admin_navigation` exige que no exista el texto «Administración» para el mesero. La navegación actual contiene «Mi cuenta» dentro de Administración por una instrucción anterior del responsable. No se modificó navegación ni esta condición de seguridad en la iteración decimal. Su resolución requiere una intervención separada; no se declara la suite SQL completa aprobada.

La validación final ampliada terminó aprobada: **64 pruebas SQL, 538 aserciones**, incluidas las siete nuevas de centavos y tickets reales, exportación PDF/XLSX, cobros y correcciones. [JUnit final financiero](financial-final.xml). La base independiente terminó con cero tablas de usuario, [comprobado al cierre](test-database-final.json). Azure SQL y cPanel no se probaron.

## Alcance conservado

Se conservaron los cambios previos del cierre de Caja en ESTADO.md, CSS y evidencias `cash-history-05`. Los diez archivos protegidos de configuración y dependencias no presentan diferencias de esta iteración. Sin instalaciones de dependencias, commits o pushes; sin migraciones destructivas ni modificación de credenciales.