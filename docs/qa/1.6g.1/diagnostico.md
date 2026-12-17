# Diagnóstico funcional y reproducción

Las referencias F01–F72 remiten a la [matriz](matriz-funcional.md). Los casos de uso probados por servicio acreditan persistencia en una muestra simplificada. Una acción que aparece en pantalla sigue pendiente de aceptación si falta su envío real.

## Administración y descubrimiento

|Tarea del propietario|Qué puede hacer hoy|Qué falta y dónde se comprobó|
|---|---|---|
|Encontrar un empleado, darlo de alta y cambiar su rol|La cuenta y el contexto del empleado ya autenticado son visibles.|No hay directorio, buscador, filtros, formulario de alta o edición, activación, baja, asignación ni actividad individual. No hay API CRUD de usuarios. Revisar [rutas](rutas.md) y [vistas](interfaces.md).|
|Ver roles y permisos|El sistema aplica los permisos web del catálogo de seguridad.|Faltan listados administrativos, detalle del rol, consulta de origen de permisos y editor. No hay endpoints de mantenimiento. Crear roles arbitrarios desde Web requiere decisión de alcance.|
|Consultar seguridad|Mi cuenta incluye sesiones, contraseña, PIN y terminal. Con users.view aparecen el enlace Acceso administrativo y la ruta /admin.|La pantalla de accesos usa un identificador de usuario. Falta selección por nombre, visión de actividad y consulta de auditoría. No existe un centro administrativo integral.|
|Crear una mesa|El TPV muestra la pestaña Mesas y el selector Ver mesas.|No ofrece altas, edición, estado ni orden administrativo. El catálogo real contiene cero mesas.|
|Generar reportes|Administrador con acceso y temporales disponibles puede consultar y descargar.|Un error al crear archivos temporales impide ambas descargas. El supervisor encuentra el enlace y recibe 403.|

### Usuarios, roles y seguridad

En Modules/Users, el contrato UserAdministration y Application/Services/ManageUsers incluyen create, find, list paginado, update, setActive, delete, assignRole, removeRole, roles, permissions, createRole y setRolePermissions. El modelo de persistencia usa ULID, borrado lógico, HasApiTokens y HasRoles. UserPolicy comprueba el actor activo y el permiso web. ManageUsers exige conservar un administrador activo y el conjunto protegido de ocho permisos administrativos. No se intentó retirar estos permisos. No se localizó un flujo administrativo para users.password.reset.

En Modules/Auth, WebAuthenticationController y el componente Login delegan la autenticación. SessionRegistry distingue canal web y API. La pantalla /admin, plantilla auth::admin, monta auth.sessions. SessionPolicy permite gestionar el propio acceso o los de terceros con users.status, sujeto a estado activo y cambio de contraseña. Consultar por ULID, ordenar, revocar, cerrar otros y revocar todos aparecen en la [captura](evidencias/flujo-sesiones.png). El servicio limita la lista a 50. La API incluye auth/me, auth/password, auth/sessions y auth/users/{userId}/sessions. Esta última ruta trabaja con accesos, no con el mantenimiento del empleado.

La cuenta operativa activa no exige cambio de contraseña. Su asociación users.user corresponde al mapa morfológico del proveedor. SQL confirmó admin, guard web, 44 permisos efectivos heredados y cero asignaciones directas. Las cuatro definiciones coinciden con Modules/Users/config/security.php y SecuritySeeder. El administrador recibe el catálogo explícito al crear el rol. Repetir la siembra respeta roles existentes. No se ejecutó. El registro Spatie usa el almacén por defecto con expiración de 24 horas. Las 81 asociaciones se distribuyen en 44 de admin, 18 de supervisor, 13 de cashier y 6 de waiter. Sin duplicidad observada en el catálogo. Las referencias literales sin uso detectado están en [permisos](permisos.md), incluidas audit.view y tickets.settings.manage. Un análisis literal no descarta nombres dinámicos. No se demostró incoherencia de guard ni falta de aprovisionamiento.

El 16 se llegó al máximo de cinco sesiones web de QA admin. El acceso adicional recibió 429. Tras revocar una sesión sintética propia con revokeAuthorized, se comprobó su estado revocado y volvió a funcionar el ingreso. La muestra registró una solicitud y una revocación. No se provocaron bloqueos por contraseña, no se alteraron credenciales ni se verificó revocación de terceros. AttemptGuard y SessionRegistry representan controles internos, no un panel de intentos fallidos.

### Navegación y acceso por rol

- El layout superior usa grupos desplegables. Ventas incluye Punto de venta y, con permisos, Administración. Esta entrada dirige a sesiones. Administración también agrupa Mi cuenta y motivos. Catálogo contiene productos y categorías. Caja lleva al módulo. Reportes agrupa Resumen, Ventas y Caja. En el POS el layout omite Catálogo y Reportes. Los submenús no son un inventario de módulos.
- Los cuatro perfiles llegaron a /account. La raíz autenticada terminó allí. Las ocho comprobaciones de URLs no registradas, incluida /dashboard, se detallan en [web.json](evidencias/web.json). El 404 aislado de una URL supuesta se contrastó con las rutas y componentes. No hay dashboard transversal de indicadores y tareas por rol. Resumen de reportes requiere privilegios financieros.
- /admin, /admin/catalog/categories, /admin/catalog/products y /admin/sales/reasons dieron 200 al administrador y 403 a los otros tres. El rol con lectura de productos puede consultarlos en API sin tener derecho al editor. /cash aceptó administrador, supervisor y cajero. El mesero recibió 403. El POS abrió para los cuatro.
- El supervisor tiene reports.view. La plantilla Modules/Reports/resources/views/navigation.blade.php lo usa para mostrar el enlace. QueryOperationalReports::authorize también exige cash.administrative.execute para todos los informes y los permisos específicos. El supervisor carece del primero. La [entrada real](evidencias/flujo-menu-supervisor.png) y el [rechazo](evidencias/flujo-supervisor-reportes.png) se reprodujeron desde el menú. El mismo rechazo se obtuvo por API. No debe concederse administración de caja solo para habilitar un enlace.
- Cada recorrido por rol usó un inicio independiente. Se comprobó la presencia de enlaces en HTML y el acceso directo, con interacción específica para el menú móvil y Reportes. No se ejercitaron todas las acciones de escritura por perfil ni se realizó una certificación de accesibilidad. El registro de Chrome recogió 24 errores HTTP en la fase de sondeo con rutas negativas y ninguna excepción de página en esa fase. No se descarta otra incidencia de consola.

### Operación comercial

|Área|Ejecución y evidencia|Límite|
|---|---|---|
|Catálogo|[Categoría](evidencias/flujo-categoria.png) y [producto](evidencias/flujo-producto.png) abiertos en Chrome. Por contrato se creó una categoría, se inactivó y reactivó. Se creó un producto a 12.50, se cambió a 14.00, se desactivó y reactivó.|Quedan envío web, validaciones completas, búsqueda y carga de imágenes.|
|Mesas|sales_tables enlaza con sales_sales.table_id. Hay nombre, orden y disponibilidad, y ocupación derivada. TableController expone listado con búsqueda, activo, ocupado y página, detalle, alta, actualización y estado. SalesRequest exige sales.view para lectura y settings.update para escritura. En servicio se creó, desactivó y reactivó una mesa, se cambió orden y se bloqueó inactivarla ocupada. El cobro la liberó. [Selector](evidencias/flujo-mesa.png).|La API de lectura respondió a los cuatro roles. No se envió el mantenimiento por HTTP ni se probaron todas las colisiones.|
|TPV|Chrome abrió mostrador, agregó producto, gestionó ventas, consultó un ticket y cobró una venta pendiente. El comprobante dejó cero elementos data-pos-active-sale. Por servicio se verificó pausa, recuperación y un cobro de mesa por 10 con 20 recibidos y 10 de cambio.|Búsqueda, categorías, notas, paginación de ventas y cobro mixto requieren aceptación completa.|
|Caja|Servicio registró entrada 15 y salida 5, cierre con arqueo y nueva apertura de fondo 50. Se verificaron movimientos, historial y [modal ciego](evidencias/flujo-supervisor-arqueo.png). El primer intento con venta pendiente no mostró el modal. Tras el cobro se abrió con supervisor. Varió también el perfil, de modo que no se atribuye el primer fallo exclusivamente a la venta.|No se envió cierre desde navegador. CashOperations admite activar la caja física, sin pantalla de mantenimiento equivalente.|
|Motivos|El administrador abrió el listado. SQL confirmó uno activo de sale_item_removal y uno de sale_cancellation. La ausencia histórica ya no describe el catálogo.|No se inventaron motivos, no se ejecutaron retiro ni cancelación. El sistema exige motivo válido y autorización.|
|Descuentos|Modal accesible. Por servicio, sobre 10 se aplicó 10 %, se sustituyó por fijo 2, se retiró y se aplicó 100 %. Totales 9, 8, 10 y 0. Se cerró la venta con cero pagos. Se observaron applied, replaced y removed en auditoría.|El componente exige sales.discounts.apply, sales.open.update y sales.special.authorize. Falta probar autorización con cambio de empleado y envío UI.|
|Correcciones|Desde ventas pagadas se abrió el panel. Por servicio se reabrió una venta, se cambió una nota en borrador, se confirmó y se comprobó igualdad de folio y pagos. Se descartó otro borrador. La venta de esa prueba tenía total cero.|No demuestra preservación de pagos no vacíos. Comparación visual, cobro adicional y rechazos financieros pendientes. Devoluciones y reclasificación histórica están excluidas por diseño.|
|Tickets|La ruta de vista previa devolvió 200. La petición de impresión explícita abrió el comprobante autorizado. Se simuló window.print y se registró una solicitud tickets.reprint.requested. El CSS reserva 74 mm de contenido en papel de 80 mm.|Sin prueba física ni búsqueda exhaustiva por folio. Los campos opcionales name, branch, address, phone, fiscal_id y footer están sin configurar y print_fiscal_id desactivado.|
|Audit y ajustes|AuditServiceProvider escucha SecurityEvent y delega en RecordSecurityEvent. Hay persistencia interna, tipos de evento, actor y tiempos. Se observaron eventos de caja, ventas, sesiones, tickets y reportes. Zona efectiva America/Mexico_City por config/pos.php y POS_BUSINESS_TIMEZONE.|No se halló visor de Audit ni mantenimiento general de Settings. No se verificaron retención ni protección frente a un administrador SQL.|

## PDF y XLSX

### Reproducción desde el navegador

1. En la copia de prueba, iniciar sesión como administrador y abrir Reportes → Ventas. El día de prueba tenía tres ventas. La consulta devuelve 200.
2. Usar Exportar PDF y Exportar Excel. La plantilla de cabecera presenta formularios POST con CSRF y parámetros, sin transporte de descarga por Livewire. El controlador revalida autorización y delega en ExportOperationalReport. Web y API comparten QueryOperationalReports, ReportData y ReportRenderer. El render precede al registro de reports.export.generated y a la respuesta de descarga.
3. Con temporales disponibles se obtuvieron 200, Content-Disposition de descarga y MIME del formato. Con un directorio temporal inexistente impuesto únicamente al proceso de ensayo, ambos POST devolvieron 500 HTML con «No se pudo completar el reporte. Los datos financieros permanecen conservados». Ver [PDF](evidencias/temporal-pdf.png), [Excel](evidencias/temporal-xlsx.png) y [estados](evidencias/temporal.json).
4. En servicio interno, tres filas generaron 25,040 bytes PDF y 7,864 bytes XLSX. Con el mismo fallo inducido, PDF produjo ValueError en FontLib/BinaryStream.php línea 68 y Excel RuntimeException en ReportRenderer.php línea 156. En los registros locales del 15 de diciembre aparecen esas dos firmas. Se separaron las excepciones sintéticas de ReportsHttpTest. La API se probó en entorno sano y frente a límites. No se reprodujo el 500 inducido por API.

### Por qué coinciden los fallos

Dompdf 3.1.6 utiliza DejaVu Sans, con ejecución PHP, JavaScript y recursos remotos desactivados. La fuente se encontró legible. En vendor/dompdf/dompdf/lib/Cpdf.php líneas 1266–1267 se crea un temporal para el subconjunto de fuente. Si tempnam falla, la apertura posterior no recibe un nombre correcto. En PhpSpreadsheet 5.11.0 la aplicación solicita tmpfile antes de guardar el libro. El fallo se produce incluso antes del envío HTTP. Se verificaron GD, ZIP, DOM, XML, mbstring y almacenamiento local escribible en CLI. Límite observado 256 MB.

El 17 se reprodujo en procesos PHP hijos el filtrado de entorno de Illuminate/Foundation/Console/ServeCommand::startProcess con archivo de entorno y recarga habilitada. scripts/local.cmd llama a local.ps1, que invoca artisan serve sin deshabilitar la recarga. La lista permitida de esta versión no incluye TEMP ni TMP. En el PHP de prueba sys_temp_dir no tenía valor explícito. Los tres procesos terminaron con código cero. [Resultado experimental](evidencias/entorno.json).

|Proceso|TEMP y TMP presentes|Directorio escribible|tmpfile|tempnam|
|---|---|---|---|---|
|Entorno heredado|Sí|Sí|Sí|Sí|
|Filtro de serve|No|No|No|No|
|Mismo filtro conservando ambas variables|Sí|Sí|Sí|Sí|

Queda demostrado el mecanismo en este equipo y su compatibilidad con los errores históricos. No se capturó el entorno del proceso que generó los errores el 15. La prueba de filtrado usó procesos auxiliares, no inspeccionó las variables privadas del servidor activo. No se modificaron PHP, .env, el script de arranque ni los generadores.

### Qué se validó en los documentos

- [Matriz de descargas](exportaciones.md) con 46 combinaciones por canal. Hubo 42 descargas Web y 42 respuestas API válidas. En las otras cuatro combinaciones el botón estaba deshabilitado y la API respondió 422. En ventas se probaron 0, 1, 3, 300, 301, 1000 y 1001 filas. PDF llegó a 300, Excel a 1000. El botón informa el máximo, pero el error de temporales no sugiere una acción.
- Las nueve consultas devolvieron datos o estados vacíos. Se repitieron movimientos, arqueos, descuentos y correcciones después de las operaciones de prueba con 2, 1, 1 y 2 filas respectivamente. Se obtuvieron otros ocho archivos Web. Se usaron dos documentos del servicio y un libro de texto especial. El total inspeccionado es 95 archivos, distinto del número de eventos de generación porque también hubo solicitudes de control.
- [45 PDF y 50 XLSX](evidencias/archivos.json). Se abrió cada PDF con pypdf, se revisaron firma, encabezado, páginas y extracción de texto de primera y última página. El de 300 ventas tenía 15 páginas. La inspección no certifica ajuste visual de cada hoja ni impresión física.
- En los [50 libros](evidencias/libros.json) se verificaron contenedor ZIP, XML, apertura por PhpSpreadsheet, hoja Reporte, fechas y números tipados. El de 1000 ventas conservó 1000 folios como texto. El nombre sintético «=2+2 Ñ & té» se conservó como texto. No se encontraron fórmulas ni macros. Pendiente Microsoft Excel de escritorio y comparación celda a celda.
- Se probó fecha personalizada y el periodo del día, consulta ascendente por servicio y ventas con segunda página ordenada por total y 25 filas. Los filtros especializados dependen de ReportDefinition. No se agotaron todas las combinaciones ni se conciliaron todas las métricas frente a datos reales.

## Alcance y control de los ensayos

Los primeros ensayos de Chrome tuvieron esperas incompletas y un alias incorrecto del modelo sintético. Se descartó la matriz de 403 de esa preparación. Se reprodujo el alias users.user definido en UsersServiceProvider exclusivamente en la muestra, sin añadir permisos. Se distinguieron los intentos de selector incorrecto en arqueo y menú de los resultados posteriores con selectores reales. Se conservan [primer recorrido](evidencias/flujos.json), [segundo recorrido](evidencias/flujo2.json), [primer selector de supervisor](evidencias/supervisor.json) y [comprobación final](evidencias/supervisor-menu.json). El 429 por acumulación de sesiones afectó intentos intermedios. No se elevó el límite.

En los datos de prueba hubo 96 eventos de exportación, tres confirmaciones de cobro, un cierre de caja, dos movimientos, una corrección confirmada y una solicitud de reimpresión. Las pruebas HTTP automatizadas que solo verifican un servicio o un código de estado no observan el entorno de procesos hijos, el menú ni necesariamente el archivo abierto por el cliente. La presencia de pruebas o una entrada en OpenAPI no garantiza la tarea completa desde Web.
