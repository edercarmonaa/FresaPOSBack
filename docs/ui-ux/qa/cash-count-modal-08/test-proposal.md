# Ajuste propuesto de la prueba histórica de Caja

Estado: autorizado expresamente mediante «Sí, autorizar ese ajuste» y aplicado únicamente al archivo indicado. Véase `authorization.md`.

Archivo único: `tests/Feature/CashPresentationTest.php`.

El encargo original de modernización protege las «Pruebas funcionales existentes» y exige «solicitar autorización independiente» para modificarlas. Las excepciones anteriores se limitaron a sus cambios respectivos.

Cambios propuestos exclusivamente para este encargo:

- Adaptar el HTML esperado antiguo a Apertura, fechas visibles `Y-m-d H:i:s`, la eliminación del párrafo sobre el fondo inicial y el nombre del responsable (o Usuario no disponible si la fixture no aporta identidad).
- Reconocer la envoltura del nuevo modal de arqueo, su título, el aviso de errores dentro del modal y Cancelar, sin eliminar la comparación del formulario, campos, validación, permisos, importes, referencias ni protección del conteo ciego.
- Actualizar la expectativa del botón a Confirmar arqueo y cerrar caja.

Se conservan las fixtures originales, las pruebas financieras y de seguridad y la comparación byte a byte del script operativo y las claves de los componentes hijos. Las nuevas pruebas de presentación y SQL se agregan en archivos independientes.
