# Matriz de equivalencia funcional

La línea base SQL y la regresión posterior ejecutaron las mismas cinco clases, **53 pruebas / 899 aserciones**, todas aprobadas. Datos controlados en `fresapos_test`; no se escribieron operaciones en `fresapos`.

| Contrato | Evidencia |
| --- | --- |
| Consulta y parámetros GET | Comparación de controles antes/después en 180 combinaciones; envío GET nativo en navegador con selecciones y selector externo de filas |
| Filtros individuales/combinados, IDs y rangos | `ReportFiltersSqlServerTest`, `ReportsHttpTest`; comparación exacta de nombres, opciones, valores, seleccionados y habilitación |
| Avanzados abiertos/cerrados | FormData idéntico en navegador; expansión inicial si existe valor avanzado activo; operación con Enter y foco conservado |
| Fechas y presets | Fechas solo visibles/habilitadas/enviadas en Personalizado; máximo de 366 días queda en el backend original |
| Ordenamiento | JSON de campos permitidos y parámetros exacto en los nueve reportes; enlaces de encabezado conservan filtros, dirección y página 1 |
| Paginación y filas | Enlaces, página, per_page y opciones originales comparados; selector vinculado al formulario GET original |
| Totales, ticket promedio y 19 métricas | Comparación exacta de valores y etiquetas, todas una vez; `OperationalReportsTest` contra SQL |
| Pagos mixtos, descuentos y ventas cero | Pruebas SQL de reportes y filtros sin cambios; estados visuales cero/no disponible diferenciados |
| Cierres y diferencias | Consultas intactas; importes originales comparados, signos conservados y textos de revisión para faltante/sobrante |
| PDF/Excel, auditoría y límites | `ReportExportsTest` y `ReportsHttpTest`; mismos formularios POST, filtros y CSRF; 300/301/1,000/1,001 y permisos presentes en la matriz de presentación |
| Permisos y detalle autorizado | Variantes con/sin exportación; enlaces, tabla completa y columnas comparados; pruebas HTTP y SQL sin cambios |
| API, días comerciales y zona horaria | Controlador, rutas, contrato, consultas y servicios intactos; regresión HTTP y contexto temporal comparado |
| Temas y navegación global | Estilos acotados; temas claro/oscuro/automático existentes, sin cambiar persistencia ni menú |
| Esquema y reglas de negocio | Ninguna migración ni cambio en archivos de dominio, servicios, persistencia o configuración |

`ReportRedesignContract` preserva multiplicidades, atributos funcionales, opciones, acciones, métodos y datos; solo hace independiente la comparación de su posición visual. Pruebas de mutación comprueban que detecta cambios de importes, destino de exportación, empleado, controles deshabilitados y significado de una columna. No transforma el HTML actual ni actualiza las fixtures históricas.

Las dos adaptaciones de pruebas existentes fueron autorizadas expresamente; solo cambian imports y el extractor usado en dos comparaciones. Las comparaciones de errores y de JavaScript original permanecen intactas. Véase [alcance autorizado](test-proposal.md).

La automatización visual usa HTML de las vistas actuales con datos ficticios. El GET de prueba recibe HTML estático controlado y valida los parámetros de la petición; no representa una sesión autenticada operativa de extremo a extremo. La regresión SQL/HTTP comprueba por separado el backend real en la base independiente. No se ejecutaron pruebas de concurrencia, carga ni la suite completa de otros módulos contra SQL; no se alteró su lógica.
