# Ventas, Productos y Métodos de pago — informe de especialización

08/12/2026. Continuación del [rediseño compartido de Reportes](../README.md). Esta carpeta amplía su documentación, sin reemplazar el informe anterior ni crear una entrega oficial nueva.

## Resumen ejecutivo

Implementadas vistas especializadas para `/reports/sales`, `/reports/products` y `/reports/payments`, reutilizando Blade, tokens, temas, pestañas, iconos, formularios y componentes existentes. No se incorporan dependencias ni cambios de negocio.

## Estado inicial y diagnóstico

Rama `main`, HEAD `9776a231078f4acd61a122b8781bcd34260b2187`, Git limpio. El Resumen estaba completo; las otras vistas usaban una distribución genérica. Ventas no destacaba el descuento; Productos separaba sus dos métricas en niveles distintos; Pagos no tenía prioridad específica para pagos aplicados y diferencia. No existía una visualización comercial adecuada al alcance paginado.

Línea base: **782 pruebas / 4,619 aserciones** web/arquitectura y **53 pruebas / 899 aserciones** SQL, aprobadas; Pint y Larastan aprobados. Se verificó una superposición inicial del encabezado en Productos mediante seis comprobaciones fallidas de navegador, conservadas como evidencia. [Auditoría y contratos](auditoria.md).

## Cambios compartidos y componentes

- Encabezado específico con descripción, período, generación, zona y las exportaciones originales.
- Filtros principales adecuados a cada vista; todos los demás conservados en el panel avanzado nativo. Aviso de cambios aún no consultados, sin consultas automáticas ni cambios de exportación.
- Tabla con números a la derecha, participaciones recibidas representadas mediante barras y texto, encabezados ordenables y desplazamiento localizado. Ninguna columna eliminada.
- Vacío contextual reutilizable. Etiquetas visibles en español y signo monetario negativo `-$590.00`, conservando valor, precisión y formateador.
- Corrección del orden de capas del encabezado únicamente cuando está presente una de estas tres páginas; layout global sin modificar.

Se reutilizan seis parciales existentes y se agregan tres: `commercial-cell`, `commercial-empty` y `product-visual`. Los cambios de CSS y el aviso JS se limitan a `.ui-report-commercial-page`; no hay un sistema visual paralelo.

## Ventas

Cuatro KPI: ingreso confirmado, ventas pagadas, ticket promedio con su aclaración de ventas cero y descuento confirmado. Los seis indicadores restantes se agrupan en información financiera y actividad comercial. Barras independientes de mostrador, mesa y descuento, sin calcular porcentajes de categorías superpuestas.

Se conservan las **13 columnas**, incluido detalle autorizado, sesión, corregida y corrección activa. Folio fijo durante el desplazamiento horizontal y estados del enum real, con su texto existente. No se agregan acciones de negocio ni filtros nuevos. `reopened` conserva su texto heredado y no se incorpora como filtro nuevo.

## Productos

Dos KPI compactos junto a una gráfica de cantidades de la página, en el orden consultado. Alcance explícito; no es un Top global. Nombres y categorías históricos, ID completo, cantidades, importe bruto y participación conservados. Se aclara que el bruto histórico es anterior al descuento y distinto al ingreso neto, utilidad o cobro.

Las **siete columnas** permanecen. La participación visual usa el porcentaje recibido, sin recalcularlo a partir de la página y sin consultar el catálogo para reconstruir historia.

## Métodos de pago

Cuatro KPI: ingreso confirmado, pagos aplicados, diferencia de ventas menos pagos y ventas pagadas. Ocho indicadores complementarios conservados una vez. La conciliación no se confunde con caja: cero sin operaciones es neutral y las diferencias no atribuyen un origen.

La distribución se integra en las **cinco columnas** de su tabla, con barras de participación, método, aplicaciones e importe aplicado. Se muestran los métodos reales, incluidos códigos adicionales, y se identifica el alcance de página. No se repiten importes en otra leyenda. Total cero, valores no disponibles o participaciones incompatibles no generan barras ficticias. No se calculan porcentajes nuevos ni se equiparan aplicaciones con ventas.

## Archivos modificados

| Área | Archivos y motivo |
| --- | --- |
| Composición y tabla | `Modules/Reports/resources/views/index.blade.php`: clase de ámbito, etiquetas, distribución de pagos integrada y columnas intactas |
| Parciales compartidos | `header`, `filters`, `indicators`, `metric`: descripciones, prioridades, agrupación y presentación monetaria |
| Parciales nuevos | `commercial-cell`, `commercial-empty`, `product-visual`: insignias/barras, vacíos y gráfica de productos de página |
| CSS | `public/css/ui/report-admin.css`: densidad, encabezados, folio fijo, capas, breakpoints y estilos acotados |
| JS visual | `public/js/ui/report-filters.js`: aviso de selecciones modificadas; mecanismo funcional de fechas original conservado |
| Pruebas autorizadas | Imports y extractor en ReportPresentationTest, ReportAdministrationPresentationTest y ReportDashboardTest; demás métodos/aserciones intactos |
| Pruebas nuevas | CommercialReportPresentationTest, CommercialReportContract, CommercialFixture y copia aislada de vistas previas |
| Documentación | Esta carpeta y enlace desde el informe compartido |

## Validación financiera y funcional

Sin cambios en dominio, SQL, contratos, controladores, rutas, API, autenticación, permisos, auditoría, configuración, dependencias, migraciones ni exportaciones. Se comparan nombres/valores/opciones de controles, CSRF, acciones, métodos, límites, todas las métricas, columnas, filas, participaciones, enlaces y contexto temporal.

Los datos JSON de las 45 variantes comerciales tienen el mismo SHA-256 antes/después. Se verifica que renderizar no muta el DTO. La suite SQL prueba consultas, filtros, históricos, pagos mixtos, HTTP y exportaciones en `fresapos_test`. [Matriz, comandos y límites](validacion.md).

## Pruebas y evidencias

| Verificación | Línea base | Resultado definitivo |
| --- | --- | --- |
| Feature + Architecture | 782 pruebas / 4,619 aserciones | **878 pruebas / 5,075 aserciones, aprobado** |
| SQL, cinco clases de reportes | 53 pruebas / 899 aserciones | **53 pruebas / 899 aserciones, aprobado** |
| Suite comercial nueva, incluida arriba | No existía | **96 pruebas / 456 aserciones, aprobado** |
| Pint y Larastan | Aprobados | **Aprobados, sin errores** |
| Navegador | 432 comprobaciones, seis superposiciones | **3,312 comprobaciones, cero fallos y errores JavaScript** |

Las líneas base, el fallo histórico de 72 expectativas y los resultados finales se guardan en `evidencias/pruebas/`; no se reducen casos ni aserciones. [Autorización aplicada](test-proposal.md). No hubo fallos preexistentes en las suites funcionales seleccionadas. Las superposiciones visuales iniciales quedaron corregidas. `/up` responde 200 y la base independiente quedó sin tablas de usuario remanentes. `git diff --check` aprobado.

Medición con el mismo estado normal ficticio, Chrome claro a **1366 × 768**:

| Vista | Altura del contenido antes / después | Inicio de tabla antes / después | Fin de los KPI principales |
| --- | --- | --- | --- |
| Ventas | 1,248 / 1,189 px | 963.97 / 911.20 px | 592.02 px |
| Productos | 988 / 980 px | 847.47 / 838.92 px | 697.30 px |
| Pagos | 1,140 / 1,132 px | 978.47 / 980.80 px | 613.61 px |

Los KPI principales caben en la primera pantalla del caso medido. La reducción de altura es de 59 px en Ventas y 8 px en las otras dos vistas; es modesta y no se extrapola a otros datos o estados. En Pagos la tabla comienza 2.33 px más abajo aunque el contenido total disminuye; no se afirma una mejora de esa posición.

Capturas y JSON en [antes](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/reports-redesign/commercial/evidencias/before/summary.json) y [después](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/reports-redesign/commercial/evidencias/after/summary.json), con datos ficticios: 12 capturas iniciales y 72 posteriores, incluidos 12 pares normales comparables. La matriz ampliada comprende vacíos, filtros activos, página parcial, ceros, diferencias positivas/negativas, no disponible, participaciones inválidas, cifras grandes y permiso de exportación. Se revisaron visualmente las tres vistas de escritorio, Pagos claro/oscuro y Productos en móvil con página parcial.

## Temas, responsividad y accesibilidad

Chrome y Edge, claro/oscuro/automático, preferencias de sistema emuladas y las seis resoluciones solicitadas: 1920 × 1080, 1440 × 900, 1366 × 768, 1024 × 768, 768 × 1024 y 390 × 844. Controles nativos, etiquetas, foco, teclado, encabezados y texto equivalente a las barras. Contraste medido sobre texto y estados seleccionados; no se afirma certificación WCAG completa.

## Estado final de Git

Se conserva rama `main` y HEAD `9776a231078f4acd61a122b8781bcd34260b2187`. Cambios pendientes del rediseño, pruebas autorizadas y documentación. Sin commits, pushes, merges, despliegues ni publicaciones. Estado completo en `evidencias/pruebas/git-status.txt`.

## Limitaciones y riesgos

- Los gráficos de productos y pagos usan las filas recibidas; su alcance de página está identificado. No existen datos completos para un ranking global ni nuevas series por fecha/empleado/estado, y no se agregan consultas.
- El navegador utiliza HTML controlado y responde al GET con una fixture estática. La suite SQL/HTTP valida por separado el backend; no se ejecuta una sesión operativa autenticada completa.
- Pendientes complementarios: lector de pantalla real y auditoría integral WCAG. No se ejecuta carga/concurrencia ni la suite SQL de módulos ajenos al cambio. No se afirma mejora de rendimiento.
- PDF/XLSX conservan contenido/generadores y pruebas SQL reales; no se repite inspección manual de sus documentos. No se despliega a Azure o cPanel.

## Dictamen técnico

**ACEPTADO CON OBSERVACIONES.** No se detectan regresiones funcionales en las verificaciones ejecutadas. Las autorizaciones solicitadas están aplicadas y no quedan decisiones pendientes sobre estos cambios. Permanecen las verificaciones complementarias indicadas: sesión operativa completa en navegador y auditoría integral de accesibilidad. El dictamen técnico no sustituye la aprobación visual final del usuario.
