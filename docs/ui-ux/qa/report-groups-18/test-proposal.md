# Reportes: submenús y pestañas

Estado: autorizado y aplicado. El usuario confirmó «Sí, autorizar esos tres ajustes». Solo se adaptaron las expectativas de navegación delimitadas abajo; las fixtures históricas permanecen intactas.

El encargo original protege las «Pruebas funcionales existentes» y exige «solicitar autorización independiente». Se propone modificar únicamente:

- `tests/Feature/LayoutNavigationTest.php`: sustituir la expectativa del enlace único Reportes por los tres destinos Resumen (`reports.index`), Ventas (`reports.show/sales`) y Caja (`reports.show/cash-movements`), solo cuando la fixture anterior incluía Reportes. Mantener los casos de permisos, invitados, POS y todos los otros destinos.
- `tests/Feature/ReportPresentationTest.php` y `tests/Feature/ReportAdministrationPresentationTest.php`: adaptar solo la navegación esperada de las fixtures históricas: Resumen sin pestañas; Ventas con Ventas, Productos más vendidos y Métodos de pago; Caja con Movimientos de efectivo, Sesiones Cash, Arqueos y cierres, Descuentos y Correcciones. Las expectativas usarán un helper explícito que transforma únicamente el HTML histórico de navegación; nunca normalizará la vista actual ni utilizará el partial de producción para generar la expectativa.

Se conservarán las verificaciones de contenido financiero, filtros, enlaces de exportación, límites PDF/XLSX, paginación, scripts, permisos y mensajes escapados. No se editarán fixtures históricas ni otras pruebas existentes. Las nuevas pruebas comprobarán pertenencia exclusiva de los nueve reportes, período conservado, pestaña activa y visibilidad por permisos.
