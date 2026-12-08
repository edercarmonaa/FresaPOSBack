# Separadores de miles en importes y conteos

Estado: autorizado y aplicado. El usuario confirmó «Sí, autorizar esos cuatro ajustes». Solo se adaptaron las expectativas delimitadas de esos cuatro archivos; las fixtures y helpers históricos permanecen intactos.

La instrucción original protege las «Pruebas funcionales existentes» y exige «solicitar autorización independiente». Se propone modificar únicamente:

- `tests/Feature/ReportPresentationTest.php` y `tests/Feature/ReportAdministrationPresentationTest.php`: adaptar solo las cifras del HTML histórico esperado a separadores de miles, incluido el texto visible del límite de Excel. Mantener filtros, importes originales, permisos, enlaces, límites efectivos, scripts, fechas, identificadores y paginación.
- `tests/Feature/PosPresentationTest.php`: permitir exclusivamente las llamadas de presentación que agrupan cifras en el componente y el texto de paginación. Los scripts, claves, eventos, atributos de controles y el partial de estilos seguirán comparándose sin cambios.
- `tests/Feature/PosFinancePresentationTest.php`: permitir exclusivamente los argumentos de agrupación y envoltorios de conteos visibles en las comprobaciones de fuente de los paneles. Mantener todos los controles y valores financieros de las comparaciones renderizadas.

Se usará un helper nuevo: transformará solo las cifras de las expectativas históricas y, en las comprobaciones de fuente del POS, retirará únicamente los envoltorios explícitos de presentación para conservar la comparación de toda la lógica restante. No se transformará el HTML actual para ocultar diferencias. No se editarán fixtures históricas ni otros tests o helpers existentes.

La línea base fue 584 pruebas y 4133 aserciones, aprobadas. Las once nuevas pruebas independientes de números agrupados también están aprobadas; comprueban exactitud, signos, conteos grandes y conservación de folios, identificadores y valores de captura. El formateador decimal por defecto, usado en captura y cálculos, se mantiene sin separadores.
