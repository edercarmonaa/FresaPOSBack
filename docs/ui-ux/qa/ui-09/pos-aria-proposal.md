# Corrección propuesta: destinos ARIA de errores del POS

La vista `Modules/Sales/resources/views/livewire/point-of-sale.blade.php` referencia tres mensajes de error que solo existen cuando hay validación fallida:

- `pos-sale-note-error`
- `pos-quantity-error`
- `pos-item-note-error`

Se propone conservar los atributos, mensajes y condiciones actuales y añadir, en la rama sin error de cada `@error`, un `<span id="…" hidden></span>` vacío. Así el destino referenciado existe también cuando el campo no tiene error, como ya ocurre con los mensajes del catálogo. No cambia la validación ni las operaciones de venta.

La prueba existente `tests/Feature/PosPresentationTest.php` compara la fuente completa y todos los nodos con la referencia histórica. Requiere una excepción concreta a la prohibición original de modificar pruebas:

1. Incluir estos tres spans en la transformación esperada de la prueba de fuente completa.
2. Excluir únicamente esos spans vacíos y ocultos de la comparación con el DOM histórico.
3. Agregar comprobaciones específicas de existencia, unicidad y contenido correcto de los destinos con y sin error. Las demás comprobaciones de acciones, permisos, importes, claves, scripts y formularios se conservan.

No se aplicará esta modificación de la vista ni de la prueba hasta recibir autorización. Las otras pruebas existentes permanecerán intactas.
