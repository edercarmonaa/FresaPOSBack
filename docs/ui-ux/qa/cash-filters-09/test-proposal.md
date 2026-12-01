# Ajuste puntual de la prueba histórica de Caja

Estado: autorizado expresamente mediante «Sí, autorizar ese ajuste» y aplicado únicamente al archivo indicado. Véase [authorization.md](authorization.md).

Archivo único propuesto: `tests/Feature/CashPresentationTest.php`.

El encargo original de modernización protege las «Pruebas funcionales existentes» y exige «solicitar autorización independiente». Las autorizaciones anteriores se limitan a sus respectivos cambios.

Se propone adaptar únicamente el formulario esperado de filtros del historial para que Usuario de cierre y Caja sean selectores por nombre con opción de todos, y agregar Limpiar filtros. Se conservan los bindings `closedBy` y `registerId`, los identificadores de controles, fecha UTC, estados, acción `filterHistory`, paginación, permisos, controles financieros y protección del arqueo ciego.

Las nuevas pruebas independientes comprobarán los nombres escapados, los valores de selección, la búsqueda combinada y el restablecimiento de filtros sin cambiar el conteo, el recibo ni la intención de cierre. No se modifican las fixtures originales ni otras pruebas existentes.
