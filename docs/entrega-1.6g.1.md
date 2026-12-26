# FresaPOSBack · Bloque 05A · Auditoría funcional 1.6g.1

**ETAPA 1.6g.1: AUDITORÍA COMPLETADA CON LIMITACIONES**

Ejecución del 16 de diciembre de 2026 y cierre documental y técnico del 17. [Índice de evidencias](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/README.md) · [Matriz maestra](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/matriz-funcional.md) · [Plan de corrección](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/plan-correctivo.md)

## A. Resumen ejecutivo

**La aplicación requiere correcciones antes de su aceptación operativa integral.** El propietario tiene una cuenta administradora activa con los 44 permisos. La causa principal de que no encuentre Usuarios, Roles y Mesas es que faltan sus interfaces de administración. Seguridad está repartida entre cuenta y sesiones. Los fallos de descarga se reprodujeron cuando PHP no pudo crear temporales. La ruta normal de arranque local contiene un mecanismo capaz de producir exactamente esa condición.

|Problema comunicado|Conclusión|Prueba decisiva|
|---|---|---|
|Usuarios|Solo servicios de administración|Sin rutas CRUD de usuarios. /admin monta Sessions.|
|Roles y permisos|Servicios internos sin editor ni consulta Web|ManageUsers y catálogo SQL frente al inventario de rutas.|
|Seguridad|Parcial|Sesiones por ULID y controles de cuenta disponibles. Sin directorio ni visor de auditoría.|
|Mesas|API y selección operativa, sin administración Web|Mesa sintética visible en TPV. Sin editor. Catálogo operativo vacío.|
|PDF|Reproducido con temporales inaccesibles|Consulta 200, descarga 500, ValueError en BinaryStream.php línea 68.|
|Excel|Reproducido con temporales inaccesibles|Consulta 200, descarga 500, RuntimeException en ReportRenderer.php línea 156.|

### Resultado cuantitativo

72 capacidades o escenarios diferenciados. No equivalen a 72 módulos ni a casos de prueba. El éxito del entorno normal y el fallo inducido de cada formato se clasifican por separado. Una escritura verificada por servicio sin recorrer el formulario puede quedar J.

|Estado|Cantidad|Estado|Cantidad|
|---|---:|---|---:|
|A · Funcional en el alcance probado|28|B · Implementada pero inaccesible|1|
|C · Solo backend o API|13|D · Parcial|1|
|E · Defectuosa en la condición reproducida|2|F · Configuración pendiente|1|
|G · Sin implementación suficiente|3|H · Bloqueo intencional|4|
|I · Fuera de alcance|4|J · Sin verificación completa|15|

## B. Contexto y límites

Se interrumpió el avance del Bloque 06 para investigar seis obstáculos del uso diario. Se examinó persistencia, dominio, API, Web, navegación y operación real. La etapa 1.7a mantiene su valoración histórica. Este corte no inicia 1.7b ni 1.6g.2. Se permiten documentación y diagnósticos aislados. No se actualizaron dependencias ni se modificaron implementación, navegación, configuración o pruebas.

## C. Diagnóstico inicial

|Comprobación|Resultado|
|---|---|
|Git|Rama main, HEAD fd9ccb0. Inicio limpio. Al cierre solo documentación nueva. Sin commits, pushes ni despliegue.|
|Runtime|Windows, PHP 8.3.36 NTS y Laravel 13.42.0. Livewire 4.4.8, nwidart 13.3.0, Sanctum 4.4.0 y Spatie Permission 8.5.0 según lock.|
|SQL|SQL Server Express 17.0.1165.4, instancia .\AUDITORIA, autenticación integrada. sqlsrv y pdo_sqlsrv presentes. 28 tablas, 18 migraciones registradas. ULID nchar(26), decimales de escala fija y zona comercial America/Mexico_City.|
|Servidor|scripts/local.cmd → scripts/local.ps1 → PHP local y artisan serve en 127.0.0.1:8080. Inicialmente sin respuesta. Más tarde se verificaron PHP del repositorio, proceso de servidor, /up y /api/v1/ping con 200. No se reinició el servicio. No se confirmó la versión de cada archivo cargado en el proceso ajeno.|
|Configuración|Sesiones y caché file. Sin caché de configuración ni de rutas al corte. CLI 256 MB. Servidor de pruebas separado con clave, carpeta de sesiones y conexiones aisladas.|
|Exportación|Dompdf 3.1.6 y PhpSpreadsheet 5.11.0. ZIP, DOM, XML, GD y mbstring disponibles. El contexto del proceso afecta la escritura temporal.|

## D. Documentación histórica

El [índice](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/historia.md) rastrea 216 archivos Markdown mediante búsqueda textual. Se contrastaron las entregas de arquitectura, usuarios, autenticación, catálogo, ventas, caja y reportes con código registrado y pruebas de esta auditoría. El barrido no implica revalidación individual de cada informe.

|Origen|Objetivo e implementación documentada|Estado al corte|
|---|---|---|
|1.2a–c|Monolito modular, persistencia y API|13 módulos registrados. El registro administrativo depende del contenido de cada módulo.|
|1.3a–c|Servicios de usuarios, seguridad, roles y autenticación. 1.3a ya señalaba una administración Web inexistente.|Autenticación y sesiones presentes. Sin directorio ni editor de roles.|
|1.4a–d|Catálogo, API, formularios e imágenes|Listados y modales visibles. Altas y estados probados en servicio. Falta aceptación completa de imágenes y formularios.|
|1.5a–c|Persistencia, API de ventas y mesas, TPV|Selector de mesas presente. La obligación de un catálogo administrativo Web no se infiere de la entrega de API.|
|1.5d.1–5|Caja, idempotencia, cobro, arqueo y conciliación|Se probaron operaciones sintéticas. No se repitieron todas las carreras ni las cargas históricas.|
|1.6a–d|Motivos, descuentos, reapertura y tickets|Cambió la situación operativa de motivos. Se observaron dos activos. Descuentos, correcciones y reimpresión con cobertura desigual.|
|1.6e–f|Nueve consultas, descargas y consolidación|La generación funciona bajo condiciones válidas. La prueba interna no cubre el filtrado de entorno del arranque local.|
|1.7a|906 pruebas y 11,653 aserciones en la referencia aportada|No se reutilizan como evidencia actual. La selección ejecutada ahora no es equivalente. La intermitencia histórica no se declaró resuelta.|

## E. Módulos

[Inventario de módulos](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/modulos.md). Audit, Auth, Cash, Catalog, Core, Reports, Sales, Tickets y Users tienen responsabilidades implementadas. Devices, Notifications, Settings y System conservan estructura inicial sin flujo propio registrado. Los 13 aparecen habilitados. No hay módulo deshabilitado que explique los accesos que faltan.

## F. Rutas

[Inventario por método, URI, acción y middleware](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/rutas.md). Se registraron 109 entradas, 74 bajo /api/v1 y 35 restantes, incluidas nueve de Livewire y otras técnicas. Sin duplicados exactos de método y URI ni referencias literales de menú sin destino. Los 74 pares de método y plantilla de URI coinciden con docs/openapi.yaml. Esta comparación textual no valida los esquemas ni reproduce las 683 respuestas históricas. No se probó cada combinación de autorización de los 109 registros.

## G. Interfaces

[108 archivos de vistas y componentes](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/interfaces.md). La matriz identifica el límite de cada pantalla. Un botón visible no prueba una operación financiera. La prueba por perfil distingue acceso permitido, rechazo y ausencia de ruta.

## H. Dashboard

La raíz redirige a /account. El Centro de cuenta no ofrece un tablero global de indicadores. La página de resumen financiero está bajo Reportes. No hay /dashboard registrado. Se trata de una oportunidad de orientación y no de una obligación previa demostrada.

## I. Usuarios

UserAdministration y ManageUsers permiten consultas, altas, edición, estado, baja y asignación de roles. Faltan listado, filtros, edición y administración de empleados por Web. No se identificaron rutas REST CRUD de usuarios. El administrador no dispone de una URL oculta de mantenimiento.

## J. Roles

El catálogo operativo tiene admin, supervisor, cashier y waiter, todos web. Se comprobaron los cuatro roles contra la definición inicial. La aplicación protege la continuidad de un administrador activo y los permisos críticos. La creación libre por interfaz se mantiene fuera del alcance aprobado.

## K. Permisos

[44 permisos y asociaciones](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/permisos.md). Admin tiene 44, supervisor 18, cajero 13 y mesero 6. No se encontraron asignaciones directas ni discrepancias con las listas iniciales. Los servicios aplican requisitos acumulativos. reports.export sirve para los dos formatos y settings.update es el control de mantenimiento de mesas. No se alteraron permisos ni se reinició caché operativa.

## L. Seguridad

El centro personal, PIN, terminal, cambio de contraseña, accesos web y tokens API existen en distintos niveles. Para consultar accesos se puede entrar desde Mi cuenta → Acceso administrativo o Ventas → Administración. /admin exige users.view. Gestionar accesos de terceros exige users.status. El formulario depende del identificador del usuario. [Diagnóstico de seguridad](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/diagnostico.md).

## M. Cuenta administradora

Una cuenta activa, sin cambio de contraseña pendiente, asociada a admin mediante users.user. Se comprobó el guard y la unión efectiva de permisos por SQL. Las pruebas interactivas usaron exclusivamente perfiles sintéticos. No se inició sesión como el propietario ni se manipularon sus credenciales.

## N. Catálogo

Cuatro categorías y cinco productos operativos. Listados y modales de categoría y producto disponibles para el administrador. Alta, estados y modificación del precio se probaron en servicio. Los perfiles con permiso de lectura para vender no reciben automáticamente acceso administrativo.

## O. Mesas

Se puede consultar por API y seleccionar en el TPV. La creación, actualización, orden y estado están en Sales. La mesa ocupada rechazó la desactivación y se liberó al pagar. No existe pantalla de mantenimiento. Las cero mesas operativas y la falta de editor son problemas distintos.

## P. POS

Se abrió con los cuatro perfiles. Se probó agregar artículo, consultar el historial, entrar a corrección, mostrar descuento y cobrar con cambio. El carrito se vació tras la confirmación y se pudo consultar el ticket. Pausa y recuperación tuvieron prueba de servicio. Pendientes las variantes detalladas en F27–F30 y F68.

## Q. Cash

Admin, supervisor y cajero entraron. Mesero recibió 403. Se verificaron apertura, movimientos, cierre y conciliación por servicio, historial web y modal ciego con supervisor. No se sometió el arqueo final desde navegador. La administración de la caja física no tiene pantalla equivalente.

## R. Motivos

Hay un motivo activo para retiro y otro para cancelación. Se abrió el catálogo administrativo. No se fabricaron motivos ni se alteraron ventas operativas. Los dos procedimientos quedan sin recorrido de autorización completo.

## S. Descuentos

En la muestra se comprobó por servicio porcentaje, sustitución por monto fijo, retiro, descuento total y cierre en cero. Se abrió el modal. No se certifica el ciclo completo con autorización por PIN.

## T. Correcciones

Acceso desde venta pagada, borrador de nota confirmado sin cambiar folio ni pagos de una venta a cero, segundo borrador descartado. Falta comprobar pago adicional, preservación de pagos no vacíos y controles de rechazo desde Web. No se habilitaron devoluciones.

## U. Tickets

Vista previa, solicitud de reimpresión autorizada, evento y llamada de impresión simulada. CSS de 74 mm para rollo de 80 mm. Sin verificación de impresora física. Los datos opcionales del negocio no tienen valores configurados.

## V. Reports

[Pruebas por consulta, filtro y formato](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/exportaciones.md). Resumen, ventas, productos, pagos, movimientos, sesiones, arqueos, descuentos y correcciones devolvieron 200 como administrador. En las 46 combinaciones por canal hubo 42 descargas correctas y cuatro bloqueos de límite. El supervisor ve la opción y recibe 403 por la condición adicional de administración de caja.

## W. PDF

Con temporales disponibles se abrieron 45 PDF entre canales y pruebas adicionales. La muestra de 300 ventas produjo 15 páginas. A partir de 301 filas el rechazo es intencional. En el fallo inducido la creación del temporal de fuente falló antes del envío. [Prueba y cadena técnica](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/diagnostico.md).

## X. XLSX

Se abrieron 50 libros sin macros ni fórmulas. Se comprobaron fechas, importes numéricos, un texto con inicio de fórmula y 1000 folios como texto en el límite. Con 1001 filas la API rechazó la operación. En el escenario de fallo, tmpfile devolvió falso. Excel de escritorio no fue verificado.

## Y. Navegación

La barra agrupa funciones operativas y administrativas. El POS oculta enlaces de catálogo y reportes por contexto. El enlace Administración dentro de Ventas lleva a sesiones, mientras Mi cuenta y Motivos aparecen en Administración. Se verificó el menú móvil y se reprodujo el enlace rechazado de supervisor. No se constató acceso financiero indebido.

## Z. Configuración

La zona comercial sale de config/pos.php. La identidad del comprobante se define en Modules/Tickets/config. Nombre, sucursal, dirección, teléfono, identificador fiscal y pie son opcionales y no están informados. No se inventaron valores. No se encontró panel general de configuración.

## AA. Audit

Existen registro persistente, eventos y suscriptor interno. No hay visor identificado por Web ni API de consulta administrativa. El permiso audit.view por sí solo no proporciona esa función. No se evaluó la retención ni la resistencia a cambios de un operador privilegiado de SQL.

## AB. Pruebas por rol

[Resultados por perfil](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/roles.md). Ingreso Web y API comprobado en cuatro perfiles con el catálogo real reproducido sin privilegios adicionales. Se verificaron rutas permitidas y rechazadas. Los casos no cubren todas las mutaciones negativas de cada perfil.

## AC. Navegador

Chrome real en 127.0.0.1:18761, 59 capturas en [evidencias](https://github.com/edercarmonaa/FresaPOSBack/tree/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/evidencias). Se examinaron escritorio 1440 × 900, tablet 1024 × 768 y 768 × 1024, y móvil 390 × 844. No se detectó desbordamiento horizontal global en las muestras medidas. No todas las pantallas se recorrieron en cada combinación.

## AD. Regresión y límites de cobertura

|Comando o control|Resultado del corte|
|---|---|
|git diff --check|Sin errores sobre archivos rastreados|
|composer validate --strict y composer check-platform-reqs|Correctos|
|composer lint y composer analyse|Correctos con la configuración existente|
|composer test -- --testsuite Feature,Architecture,Modules --log-junit .tools/g1/unit.xml|1,302 casos, 7,703 aserciones, 1,162 satisfactorios, 123 fallos y 17 errores. Código 2.|
|Suite Integration y regresión total|No ejecutadas por uso de migraciones en la preparación. El encargo las excluye.|
|Pruebas auxiliares|SQL y Chrome sobre fresapos_test. Sin migraciones. No sustituyen la regresión de restricciones y concurrencia.|

[Detalle de pruebas](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/regresion.md). Dieciséis errores de PosPresentationTest indican que la vista de prueba no recibe paidId. El restante intenta leer un nodo ausente de cuenta. Los 123 fallos se reparten entre cuenta, caja, motivos, POS y autenticación. Deben separarse los contratos HTML antiguos de regresiones reales antes de cambiar expectativas. No se modificó el runner ni se reiteró la suite para obtener un resultado verde.

## AE. Hallazgos

No se demostró P0. Los P1 afectan al directorio y las autorizaciones, la administración de mesas y las exportaciones cuando el temporal no es utilizable. P2 abarca localización de sesiones, navegación inconsistente, configuración y regresión. P3 corresponde a orientación inicial. La severidad y las condiciones de verificación están en el [registro H01–H09](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/plan-correctivo.md).

## AF. Integridad

[Comparativa SQL y archivos protegidos](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/integridad.md). Los diez SHA-256 coincidieron. El día 16 cambiaron dos tablas de acceso durante actividad concurrente. Se observó una sesión adicional y eventos de login, logout y revocación. No se atribuyó identidad ni se revirtió actividad. Las tablas financieras y el esquema comparado permanecieron iguales. El día 17 coincidieron las 28 tablas con el cierre anterior. La auditoría utilizó consultas de solo lectura en fresapos. La base de prueba regresó a cero tablas.

## AG. Próxima etapa recomendada

Priorizar **1.6g.5** para contrastar el arranque real y restablecer exportaciones antes de ampliar administración. Después, 1.6g.2, 1.6g.3, 1.6g.4, 1.6g.6 y 1.6g.7. [Objetivos, dependencias, exclusiones y criterios de salida](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/qa/1.6g.1/plan-correctivo.md). No se inició ninguna corrección.

## AH. Conclusión

**Aceptación integral detenida.** La operación básica es demostrable en laboratorio. Los huecos administrativos, la condición reproducible de exportación y la regresión impiden recomendar producción o avance de infraestructura. El filtro de variables explica cómo puede fallar el arranque local. No se obtuvo el entorno histórico del proceso del propietario. Quedan pendientes Azure SQL, cPanel, ODBC y firewall de destino, ionCube, scheduler, impresora física, Excel de escritorio y la causa última de la intermitencia de 1.7a.
