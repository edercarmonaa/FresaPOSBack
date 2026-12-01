# Autorización puntual de la prueba histórica

El usuario respondió «Sí, autorizar ese ajuste» a la solicitud de adaptar únicamente `tests/Feature/CashPresentationTest.php` según `test-proposal.md`.

Se actualiza exclusivamente el HTML esperado del formulario histórico: Usuario de cierre y Caja son selectores con opción de todos, y se incorpora Limpiar filtros. Se conservan los identificadores, bindings, fecha, estados, acción de búsqueda, paginación, permisos, validaciones financieras, arqueo ciego, fixtures y comprobación byte a byte del script operativo y las claves Livewire.

No se modifican otras pruebas existentes ni el código funcional de los filtros durante esta aplicación de la excepción.
