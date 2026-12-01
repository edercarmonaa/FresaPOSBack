# Fecha y encabezado del historial de cierres

Estado: autorizado expresamente mediante «Sí, autorizar ese ajuste» y aplicado al archivo indicado. Véase [authorization.md](authorization.md).

Implementación: la columna Cierre UTC pasa a Cierre y su texto visible usa `yyyy-mm-dd hh:mm:ss`, conservando UTC, el valor original de `datetime` y los datos históricos.

Archivo único de prueba cuya modificación se solicita: `tests/Feature/CashHistoryPresentationTest.php`.

La instrucción original protege las «Pruebas funcionales existentes» y exige «solicitar autorización independiente». Se propone actualizar exclusivamente la expectativa del texto de `closed_at` al formato solicitado, y comprobar el encabezado Cierre y la conservación del atributo `datetime`. Se conservan importes, referencias, permisos, resumen, modalidades, controles y el resto de las expectativas. Sin cambios en fixtures ni otras pruebas existentes.
