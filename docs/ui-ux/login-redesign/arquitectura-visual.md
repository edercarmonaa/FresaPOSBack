# Diseño y contratos conservados

## Acceso público

Se reutiliza `layouts.app` y la barra de apariencia del Application Shell. Para la ruta `login`, el layout no renderiza el árbol privado y el encabezado no presenta el menú de usuario, incluso al visitar el login desde una sesión existente. Es una decisión de presentación pública: no invalida, sustituye ni modifica la sesión. Una prueba con usuario en memoria comprueba ausencia de identidad privada y conservación del guard.

`login.css` se carga únicamente desde la vista de login, una vez. Todas sus reglas se limitan a `.ui-login-page` o al encabezado de ese contexto. No altera contraseña, cuenta, POS, caja ni reportes. La barra pública mide 64 px; la autenticada conserva el diseño anterior. Marca, enlace raíz y agrupación de apariencia se reutilizan.

Desde 900 px hay dos áreas: información corporativa aproximada 44 % y acceso 56 %, con formulario de ancho máximo 440 px. La izquierda usa texto y los iconos locales de funciones reales, sin enlaces protegidos, datos operativos, fotografías ni estadísticas. En pantallas menores se omite ese panel informativo y se prioriza el formulario. El layout usa altura mínima y flujo desplazable, sin una altura fija que corte campos cuando hay poco espacio.

## Formulario

`Modules/Auth/resources/views/livewire-login.blade.php` y `Login.php` permanecen intactos. No se modifican campo, tipo, name, wire:model, maxlength, required, autocomplete, CSRF, POST, endpoint, wire:submit, errores ni deshabilitación de procesamiento existente. El texto del botón sigue siendo Entrar, permitido por el encargo. Se mejora la jerarquía con Bienvenido y contexto de acceso, bordes, foco y errores.

Se decidió conservar la contraseña siempre protegida y no añadir el control opcional de visibilidad: no se introduce JavaScript que lea, copie o almacene credenciales. Tampoco se añaden recordarme, recuperación, registro ni restricciones de complejidad en login. Los mensajes genéricos y la limpieza de password después de intentar acceso siguen siendo responsabilidad del componente existente.

## Preferencias

Se conserva un único diálogo nativo `ui-preferences`, compartido con el resto del sistema. Apariencia tiene tres botones de selección con miniaturas conceptuales, icono, etiqueta, check visible y `aria-pressed`. Los botones llaman a `FresaUITheme.set`; el select original permanece oculto como adaptador de compatibilidad con sus mismos valores. No hay un segundo motor ni almacenamiento paralelo.

`theme.js` permanece byte a byte intacto. Conserva carga previa al CSS, clave `fresapos.ui.visual.v1`, detección del sistema, eventos, valores y defaults. La selección se aplica inmediatamente; Listo no añade un paso de guardado. Densidad (standard/compact/comfortable), texto (normal/large), movimiento (auto/reduce) y sidebar anterior (expanded/collapsed, deshabilitado y oculto) conservan su semántica. La ayuda sigue limitando la densidad a tablas compatibles.

El diálogo tiene cabecera y acciones visibles, con cuerpo desplazable y altura máxima dependiente del viewport. El scroll de fondo se bloquea por CSS solo mientras el diálogo nativo está abierto. Apertura, Escape, cierre, Restablecer y Listo reutilizan el script y foco del shell. No afectan el formulario ni envían datos. El restablecimiento mantiene otras claves del navegador.

## Temas, accesibilidad y alcance

Se reutilizan tokens, Inter y SVG local. Claro, oscuro y automático funcionan en ambos tamaños de texto, sin reducir las escalas existentes para encajar contenido. Las tarjetas no dependen solo del color; conservan nombre, check y estado accesible. No se añaden recursos externos ni dependencias/builds.

Producto modificado: `routes/web.php` (único cambio funcional), `Modules/Auth/resources/views/login.blade.php`, `resources/views/layouts/app.blade.php`, `layouts/partials/header.blade.php`, `layouts/partials/preferences.blade.php`, `public/css/ui/layouts.css`, `public/js/ui/layout.js`; añadido `public/css/ui/login.css`.

Pruebas nuevas: `LoginRedesignTest` (ocho casos) y `RootEntrySqlServerTest` (ocho casos). Se conservan cinco snapshots Blade previos. Cinco pruebas existentes recibieron exclusivamente el ajuste autorizado en [la propuesta](test-proposal.md). No se modifica ningún servicio, controlador, middleware, proveedor de identidad, contrato, ruta de módulo, dependencia, configuración ni base de datos operativa.
