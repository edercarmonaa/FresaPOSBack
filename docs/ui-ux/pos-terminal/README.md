# Rediseño del Punto de Venta de FresaPOS

El POS de escritorio presenta el catálogo y el carrito en paralelo. En móvil, el botón de venta actual muestra el total y abre el carrito. Desde el carrito se puede cobrar, consultar una operación y abrir los formularios autorizados.

- **Ventas y mesas.** El gestor reúne ventas abiertas, pausadas y pagadas, la búsqueda por folio y la selección de mesas. El catálogo conserva la búsqueda, categorías, imágenes y paginación.
- **Productos y notas.** Los diálogos reutilizan las acciones de Livewire para agregar un producto, modificar la cantidad y guardar notas. Cancelar cierra el formulario sin enviar la operación.
- **Cobros.** El diálogo separa la captura de métodos y el resumen financiero. «Preparar cobro» inicia el flujo existente. Cerrar el diálogo conserva el componente, la captura y la intención. «Consultar estado del cobro» recupera el resultado que devuelve el servidor.
- **Operaciones autorizadas.** Descuento, retiro o cancelación y corrección se abren en diálogos independientes con los controles del servidor.
- **Comprobante.** El diálogo carga la vista previa autorizada al abrirse. La página completa sigue disponible y utiliza el mismo documento y flujo de impresión de 80 mm.

## Archivos

- [Espacio de trabajo](../../../Modules/Sales/resources/views/livewire/point-of-sale.blade.php), [diálogos](../../../Modules/Sales/resources/views/partials/pos-dialogs.blade.php) y [aviso de conexión](../../../Modules/Sales/resources/views/partials/pos-network.blade.php).
- [Captura y resumen del cobro](../../../Modules/Sales/resources/views/livewire/checkout-panel.blade.php), [carga de recursos](../../../Modules/Sales/resources/views/pos.blade.php), [interacción visual](../../../public/js/ui/pos-workspace.js) y [estilos](../../../public/css/ui/pos.css).
- [Documento del ticket](../../../Modules/Tickets/resources/views/receipt.blade.php), con ajustes de estilo de pantalla.

## Evidencia

Rama inicial `main`, HEAD `8fed0aff8b6059f2c7248d06cf3790e63826a85a` y directorio de trabajo limpio. Las capturas corresponden a datos ficticios del entorno de pruebas. La validación SQL comprobó la identidad de la base antes de ejecutar los casos.

- [POS sin venta](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/pos-terminal/capturas/01-sin-venta.png) y [catálogo con carrito activo](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/pos-terminal/capturas/02-carrito.png).
- [Gestor de ventas](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/pos-terminal/capturas/03-gestor.png), [mesas](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/pos-terminal/capturas/14-mesas.png) y [modal de producto](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/pos-terminal/capturas/04-producto.png).
- [Pago mixto](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/pos-terminal/capturas/05-pago-mixto.png), [cobro confirmado](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/pos-terminal/capturas/06-cobro-confirmado.png) y [resultado recuperado](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/pos-terminal/capturas/08-cobro-recuperado.png).
- [Descuento calculado](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/pos-terminal/capturas/09-descuento.png), [preparación de retiro](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/pos-terminal/capturas/10-retiro.png), [preparación de cancelación](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/pos-terminal/capturas/11-cancelacion.png) y [correcciones](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/pos-terminal/capturas/12-correcciones.png).
- [Ticket](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/pos-terminal/capturas/13-ticket.png) y [carrito móvil en tema oscuro](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/pos-terminal/capturas/07-movil-oscuro.png).

## Verificación

| Comprobación | Resultado |
| --- | --- |
| Chrome con Livewire y SQL Server mediante `php .tools/pos-terminal/isolated-browser.php.txt` | 1 caso y 6 aserciones PHPUnit. El guion de Chrome verificó apertura, pausa, recuperación y selección de venta, gestor con una mesa, carrito, notas, descuento preliminar, retiro y cancelación preparados, cobro mixto y estado recuperado al repetir la consulta tras un fallo de transporte. También abrió correcciones y preparó la reimpresión en el ticket de 80 mm y regresó desde el visor a la venta en la pantalla principal. [Registro](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/pos-terminal/navegador-final.log). |
| Interfaz en Chrome | 1 920 × 1 080, 1 440 × 900, 1 366 × 768, 1 280 × 800, 1 024 × 768, 768 × 1 024, 390 × 844 y 360 × 800, en claro, oscuro y automático. Se comprobó el foco al cerrar con Escape, la acción «Cobrar» visible a 1 366 × 768, el carrito táctil y un tamaño de texto del 125 % en tablet. |
| `php vendor/phpunit/phpunit/phpunit --testsuite Feature --filter 'PosPresentationTest|PosFinancePresentationTest'` | 67 casos, 109 aserciones y los mismos 26 casos fallidos en HEAD y en el rediseño. |
| `php vendor/phpunit/phpunit/phpunit --testsuite Feature,Architecture,Modules` | 1 302 casos y 7 719 aserciones. Se reprodujeron los mismos 139 fallos y un error en la copia del HEAD inicial. |
| PHPUnit `--testsuite Integration` con filtro de cobros, motivos, descuentos, correcciones, tickets y presentación del POS | 252 casos y 3 496 aserciones en la primera ejecución. Dos fallos de presentación pasaron en la repetición tras ajustar la vista. El tercer fallo, la comparación de revisión en `SaleReasonsHttpTest.php:126`, también se reprodujo en HEAD. |
| PHPUnit `--testsuite Integration` con filtro complementario y `-d memory_limit=768M` | 441 casos y 7 665 aserciones. Pasó la prueba de límites de exportación con 1 001 ventas sintéticas. La repetición puntual sobre la vista final ejecutó 5 casos y 80 aserciones. Pasaron los casos de caja, navegación, carga inicial y ticket. El fallo sobre la etiqueta «Administración» después del cambio de empleado se reprodujo en HEAD. |
| `GET http://127.0.0.1:8080/up` | HTTP 200. |
| `php vendor/laravel/pint/builds/pint --test` y `php vendor/phpstan/phpstan/phpstan analyse --memory-limit=512M --no-progress` | Ambos pasaron. |
| `php artisan view:cache`, `node --check public/js/ui/pos-workspace.js` y `git diff --check` | Pasaron. Git informó la normalización de finales de línea en Windows. |

La primera pasada del bloque de 441 casos alcanzó el límite de 256 MiB de PHP al generar un PDF. Se verificaron las 29 tablas y las 1 001 ventas sintéticas y se revirtieron mediante las migraciones del fixture. El reintento con 768 MiB dejó la base de pruebas vacía. El límite se aplicó al proceso de PHPUnit.

El navegador usó una base temporal `_test` del SQL Server local. Su retiro se comprobó al terminar. La preparación de la reimpresión y los estilos de papel se validaron en Chrome. La impresión en una impresora térmica física queda pendiente.
