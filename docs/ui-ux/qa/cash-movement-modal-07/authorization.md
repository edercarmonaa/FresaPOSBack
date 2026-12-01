# Autorización de ajuste de prueba

El 01/12/2026 el responsable respondió «Sí, autorizar ese ajuste» a la consulta sobre modificar únicamente `tests/Feature/CashPresentationTest.php` según [la propuesta](test-proposal.md).

Se aplica exclusivamente la normalización del contenedor del modal, su título, apertura, copia de errores y sustitución del botón de preparación por Cancelar. Se conservan las comparaciones de formulario, campos, importes, historial, permisos y mensajes, así como las comprobaciones de apertura, arqueo ciego, cierre, scripts y claves de componentes. Las pruebas nuevas verifican expresamente la estructura y los botones del modal.

Esta excepción no autoriza cambios en otras pruebas existentes ni en reglas financieras.
