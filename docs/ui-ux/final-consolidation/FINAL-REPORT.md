# FresaPOS · Informe final de interfaz

## Cambios visibles

- **Navegación.** Se consolidó el ajuste de la barra iniciado antes de esta entrega. Reduce la altura en móvil y en la disposición de dos filas. El foco regresa al control adecuado al cambiar de ancho, pulsar el fondo del menú o cerrar con Escape. Los 59 escenarios de destinos conservan enlaces, grupos y estados activos. [Secuencias verificadas](evidence/tests/shell-focus.json)
- **Administración y cuenta.** La tabla de sesiones comparte estilo, fechas en dos líneas e indicadores con Mi cuenta. En las muestras de 360 y 390 px, el documento pasó de 552 px al ancho del dispositivo. La tabla conserva sus columnas dentro de una región desplazable con teclado. [Antes](evidence/before/accesos-movil.png) · [Después](evidence/after/accesos-movil.png)
- **POS y cobro mixto.** En escritorio, el carrito queda debajo de la barra al desplazarse. En móvil, el encabezado del carrito y su botón de cierre permanecen a la vista al bajar al cobro. Los métodos se distinguen por bloques numerados y el resumen de importes tiene un fondo propio. [Carrito](evidence/after/pos-carrito.png) · [Cobro](evidence/after/pos-cobro-mixto.png)
- **Caja.** Movimientos de efectivo y Arqueo y cierre comparten una fila cuando hay espacio. La vista de caja abierta usa menos separación vertical en móvil. [Antes](evidence/before/caja-movil.png) · [Después](evidence/after/caja-movil.png)

Se conservaron los diseños de Login, contraseña, PIN, terminal, Productos, Categorías, Motivos, Reportes, comprobantes y páginas de error. En POS se mantuvieron catálogo, cantidades, notas, ventas pagadas, descuentos, correcciones y cancelaciones. En Caja se mantuvieron la apertura, los movimientos, el arqueo ciego, el cierre y su historial. La homologación reutiliza Inter, iconos locales, tokens y tablas desplazables existentes.

## Repositorio

La rama de inicio fue **main**, con HEAD **bf89ac91c6d69f4fa983aface5b52e1c6527f9a0** y dos cambios preexistentes en el shell. La intervención de producto se hizo en auth.css, account-center.css, cash.css, pos.css y pos-finance.css. También se entregan los ajustes preexistentes de layouts.css y layout.js. Se compararon **109 rutas**, incluidas sus acciones y middleware, con igualdad de inventario. Los cambios se limitan a presentación y foco. [Estado inicial](evidence/tests/git-initial.txt) · [Comparación de rutas](evidence/tests/routes-comparison.json)

## Validación

| Ejecución | Resultado |
| --- | --- |
| PHPUnit, suites Feature, Architecture y Modules | 1295 pruebas y 8556 aserciones. [Registro](evidence/tests/phpunit.log) |
| Integración con SQL Server de prueba | 149 casos y 2700 aserciones. Pasaron 148. El fallo de la aserción de navegación después del PIN se reprodujo sobre HEAD. [Selección final](evidence/tests/sql-integration.log) · [Contraprueba sobre HEAD](evidence/tests/sql-pin-head.log) |
| Chrome con sesión real aislada | Un caso automatizado con dos perfiles. Administrador con acceso 200 a /admin, cajero con 403 y sin enlace directo. Ambos cerraron sesión mediante POST y volvieron a Login desde la ruta protegida. [Registro](evidence/tests/browser-auth.log) |
| Chrome con datos ficticios | 13 muestras por fase. En la revisión final ninguna amplió el ancho del documento. Los 12 recorridos del shell pasaron y se conservaron los destinos en 59 casos. [Geometría final](evidence/after/geometry.json) · [Foco y destinos](evidence/tests/shell-focus.json) |
| Pint, Larastan y sintaxis JavaScript | Correctos. [Pint](evidence/tests/pint.log) · [Larastan](evidence/tests/larastan.log) · [JavaScript](evidence/tests/javascript.exit) |

La selección SQL incluyó autenticación, PIN, sesiones, POS, carrito, cobros, pagos mixtos, caja, arqueo, conciliación, descuentos, correcciones, catálogo, reportes y exportaciones. La guarda comprobó la base aislada antes de ejecutar y registró cero tablas de usuario tras la limpieza. Las comparativas visuales usan fixtures Blade. [Escenarios ejecutados](evidence/tests/sql-scenarios.txt) · [Limpieza](evidence/tests/sql-browser-cleanup.log)

El único fallo SQL exige que el texto «Administración» esté ausente tras cambiar de empleado por PIN. Tanto en HEAD como en la entrega, ese grupo contiene «Mi cuenta». En la respuesta inspeccionada quedó ausente el enlace a /admin. El rechazo del snapshot del empleado anterior pasó antes de esa aserción. Las pruebas existentes se preservaron.

El registro maestro de consolidación estaba ausente de su ruta de trabajo al inicio. Se reutilizaron las pruebas recuperables como referencia y se conservó el respaldo anterior. Consulta los [pendientes](PENDING-ITEMS.md) y las [comparativas](README.md).
