# Adaptación acotada de tres pruebas de presentación

Estado: autorizado y aplicado. El usuario confirmó «Sí, autorizar esos tres ajustes». Únicamente se agregaron los imports y se adaptaron las tres comparaciones descritas; los helpers anteriores no se modificaron.

El rediseño registra 72 diferencias en 225 casos históricos: seis variantes de ReportPresentationTest, seis de ReportAdministrationPresentationTest y 60 de ReportDashboardTest. Son las tres vistas comerciales, donde ahora hay etiquetas en español, insignias, porcentajes con barra y estados vacíos específicos. El resto de los casos conserva su contrato.

Se propone modificar únicamente:

1. `tests/Feature/ReportPresentationTest.php`.
2. `tests/Feature/ReportAdministrationPresentationTest.php`.
3. `tests/Feature/ReportDashboardTest.php`.

En cada archivo se importa `CommercialReportContract` y se utiliza ese extractor en los dos argumentos de la comparación de HTML anterior/actual. Los dos imports anteriores que quedaron sin uso se retiraron para conservar Pint aprobado. No se cambian el resto de métodos, casos, aserciones, fixtures, comparaciones de scripts, errores o verificaciones financieras. En ReportDashboardTest el extractor anterior continúa usándose en las pruebas de mutación originales.

El helper nuevo delega en ReportRedesignContract después de normalizar exclusivamente:

- Cuatro equivalencias de etiquetas visibles, solo en encabezados, rótulos de controles, opciones de ordenamiento, etiquetas de métricas y chips. No renombra datos históricos, empleados, métodos, IDs ni parámetros.
- Envoltorios de insignias y participación marcados explícitamente como presentación.
- Barras y signo porcentual decorativos, conservando el número recibido.
- El nuevo componente de vacío, convertido a su texto histórico para comparar el resto de la tabla.
- El orden visual de signo y símbolo monetario (`-$590.00` frente a `$-590.00`), manteniendo signo, magnitud y decimales.

No transforma importes, participaciones, métodos, orden de filas, columnas, vínculos, controles, CSRF, permisos ni límites. No altera el HTML de la aplicación. Se agrega una suite independiente contra una copia de las vistas inmediatamente anteriores: 90 combinaciones, más prioridad/totalidad de métricas, históricos y alcance de página, ceros, signos, mutaciones detectadas y equivalencia de los otros seis reportes.

La autorización se solicita por la protección original de pruebas funcionales existentes. No se pide permiso para modificar lógica financiera ni contratos: permanecen fuera del alcance.
