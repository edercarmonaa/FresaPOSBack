# Excepción autorizada para UI-09

El responsable respondió **«Sí, autorizar solo esa prueba»** a la solicitud de actualizar `tests/Feature/PosPresentationTest.php` conforme a [la propuesta ARIA](pos-aria-proposal.md).

La excepción permite admitir los tres destinos de error vacíos y ocultos del POS en la comparación histórica y agregar comprobaciones de existencia, unicidad y contenido. Se conservan las verificaciones de operaciones, permisos, importes, claves, scripts y formularios. No autoriza modificar otras pruebas existentes.
