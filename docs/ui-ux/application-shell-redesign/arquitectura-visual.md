# Arquitectura visual y decisiones

## Barra y componentes reutilizados

El layout existente renderiza una sola vez `layouts.partials.navigation`; el encabezado recibe ese HTML autorizado. Se trasladó su contenedor al encabezado, sin reconstruir los enlaces ni mantener configuraciones móviles paralelas. Marca y enlace a `/` permanecen iguales. Se reutilizan Inter local, tokens, `x-ui.icon`, `x-ui.nav-group`, preferencias y los parciales de módulos. Solo se añaden dos trazos SVG (luna/monitor) a la biblioteca existente; no se incorpora otra biblioteca ni recursos remotos.

Desde 1280 px: marca, módulos y controles en una fila. Entre 1024 y 1279 px: dos filas compactas. Bajo 1024 px: botón de navegación y panel temporal. El punto de corte evita comprimir los cinco módulos y el usuario. La altura se mide con ResizeObserver, sin consultar servidor; se comparte como variable CSS para el panel y el salto accesible al contenido. No hay un offset fijo supuesto para todos los contextos.

## Navegación y desplegables

Se conservan `details`/`summary` nativos, enlaces reales y la detección existente de activo a partir de `aria-current`. El activo mantiene subrayado y peso; el abierto usa borde/superficie suave; hover y foco siguen separados. La navegación convencional no usa roles ARIA de menú de aplicación.

`layout.js` amplía su interacción existente: un solo disclosure del shell abierto, cierre fuera/Escape/selección, retorno de foco, `aria-expanded` sincronizado y cierre tras navegación Livewire/cambio de breakpoint. No usa fetch, XHR, almacenamiento de identidad ni interceptores de enlaces. El cierre de panel tras seleccionar un enlace no cancela su GET. No se cambian los criterios de activo de los parciales: el acceso histórico Administración de Ventas no declara `aria-current`; se documenta ese límite, sin inferir un módulo por heurísticas.

Los submenús miden 280 px y admiten texto multilínea y desplazamiento local. Los últimos se alinean hacia dentro; los personales se alinean al borde derecho. Su altura máxima respeta la altura medida y el viewport. No dependen de hover.

## Identidad y acciones personales

Se conserva exactamente `auth('web')->user()->name`, escapado. La inicial es decorativa y deriva de ese mismo nombre. No se consultan roles ni estados de caja/terminal; tampoco se sustituye el usuario por una identidad operativa supuesta. En móvil la inicial compacta conserva el nombre completo en el nombre accesible del activador y en el desplegable; en escritorio los nombres extensos tienen además representación completa allí.

El menú personal agrupa identidad y el formulario de salida existente. Conserva POST, ruta, `_token`, semántica submit y ausencia de confirmaciones nuevas. No presenta formularios de contraseña/PIN ni enlaces personales con condiciones nuevas. Mi cuenta permanece en Administración con exactamente su visibilidad original. Cambiar empleado sigue actualizando el nombre mediante la respuesta/contexto existentes; no hay estado local de usuario que pueda quedar desincronizado.

## Apariencia

Un disclosure compacto sustituye la presencia permanente del select y el botón de preferencias. Dentro están el mismo select auto/light/dark y el acceso al diálogo existente. El icono corresponde al modo elegido; su nombre accesible también informa Automático/Claro/Oscuro. El diálogo conserva densidad, texto, movimiento, restablecimiento y compatibilidad con la preferencia lateral anterior.

`theme.js` no se modifica. Se conserva `fresapos.ui.visual.v1`, valores, evento `ui:preferences`, detección del sistema y aplicación previa al CSS. El nuevo script solo actualiza etiquetas visuales y accesibles a partir de la API existente. Al cerrar preferencias, el foco vuelve al activador visible de apariencia, aunque el disclosure se haya cerrado.

## Panel móvil y foco

Un solo árbol de enlaces pasa a panel temporal; no hay sidebar permanente. Tiene botón cerrar y fondo pulsable. Al abrir se enfoca el primer activador/enlace autorizado; Escape cierra primero un submenú y después el panel. Botón/fondo restauran el foco al activador. El desplazamiento de fondo se bloquea únicamente mientras está abierto.

Es navegación temporal **no modal**: no declara aria-modal ni atrapa el foco. Si el teclado sale del panel hacia otro control, el panel se cierra y libera el desplazamiento. Se evitan regiones modalizadas de forma ficticia o controles de seguridad duplicados. Al ampliar a escritorio se elimina el estado temporal.

## Capas y compatibilidad

El encabezado usa el nivel sticky existente + 1 (21), igual que los ajustes ya adoptados por cuenta/reportes. El panel móvil y el fondo se ordenan dentro de ese contexto; no superan diálogos operativos (60) ni avisos (80). Los diálogos nativos conservan la capa superior del navegador. Submenús y superficies no quedan recortados por overflow del encabezado.

POS conserva su contexto, sus exclusiones de navegación, carrito, paneles, atajos y scripts. Caja conserva pestañas/modales. Los nueve reportes conservan encabezados, filtros, gráficas, tablas, exportaciones y navegación contextual. Cuenta y contraseña conservan sus formularios sin modificación. No se cambian estilos ni componentes internos de estos módulos. El nuevo offset del salto al contenido contempla también la fila adicional en laptop intermedia.

## Alcance de archivos

Producto: `resources/views/layouts/app.blade.php`, `layouts/partials/header.blade.php`, `components/ui/nav-group.blade.php`, `components/ui/icon.blade.php`, `public/css/ui/layouts.css`, `public/js/ui/layout.js`.

QA: `tests/Feature/ApplicationShellPresentationTest.php`, dos referencias congeladas en `tests/Fixtures/ApplicationShell/Before`, documentación y evidencia. Ninguna prueba existente se modifica. Sin cambios de dependencias, backend, módulos, rutas, consultas, esquema, configuración ni tema. No hay nueva solicitud de assets en el layout: se reutilizan los archivos ya cargados.
