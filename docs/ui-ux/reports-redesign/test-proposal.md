# Adaptación puntual de dos pruebas protegidas

Estado: autorizado y aplicado. El usuario confirmó «Sí, autorizar esos dos ajustes». Se modificaron exclusivamente los imports y la comparación de reportes descritos a continuación; errores y JavaScript permanecen intactos.

El rediseño conserva los controles, indicadores, tablas, enlaces y exportaciones, pero cambia su ubicación y jerarquía HTML. La ejecución histórica registró **36 fallos en 40 pruebas**: 18 variantes de cada comparación de la estructura anterior. Las cuatro comprobaciones de errores y scripts permanecen aprobadas.

Se propone modificar únicamente:

- `tests/Feature/ReportPresentationTest.php`: agregar el import de `Tests\Support\ReportRedesignContract` y usar `ReportRedesignContract::from` en los dos argumentos de la comparación del reporte renderizado.
- `tests/Feature/ReportAdministrationPresentationTest.php`: el mismo ajuste, exclusivamente en la comparación del reporte renderizado.

No se cambia ninguna fixture histórica, el método privado usado para comparar errores, la comparación byte a byte del JavaScript, la matriz de casos, los límites ni el número de aserciones existentes.

El helper nuevo compara contratos funcionales independientemente de su posición visual: formularios, métodos, acciones, CSRF, valores, nombres, tipos, obligatoriedad, máximos, opciones y selecciones, estados deshabilitados, texto de botones, enlaces y sus parámetros, etiquetas y valores de todas las métricas, estructura/atributos/contenido completos de la tabla salvo clases CSS, fechas e importes originales de la serie y contexto temporal. Solo normaliza el orden visual de formularios, controles, enlaces y métricas; conserva sus multiplicidades. Reconoce la asociación nativa del selector de filas con su formulario. No modifica el HTML actual ni sustituye los valores financieros esperados.

Se agregó además `ReportDashboardTest`, independiente de las pruebas protegidas: 180 combinaciones de nueve reportes, diez estados y dos permisos comparadas con una copia de la vista inmediatamente anterior al rediseño, más pruebas de los 19 indicadores, filtros activos/asociación de formulario y distinción entre ceros, faltantes, sobrantes y datos no disponibles. Las comprobaciones del navegador verifican el FormData real con los filtros avanzados abiertos/cerrados, fechas, envío, temas y responsividad.

La autorización es necesaria por la protección original de pruebas existentes del encargo previo; no se solicita modificar reglas financieras, seguridad, permisos ni exportaciones.
