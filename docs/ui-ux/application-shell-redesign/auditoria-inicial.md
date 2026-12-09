# Auditoría inicial del Application Shell

9 de diciembre de 2026. Rama `main`, HEAD `9d7f5a31df3e243dadbb244c909d473d1926dc27`, árbol inicialmente limpio. Se preserva el rediseño de cuenta ya incorporado. No se encontraron archivos AGENTS.md aplicables. No hay commits ni operaciones remotas en este encargo.

## Arquitectura existente

`resources/views/layouts/app.blade.php` sirve POS, caja, catálogo, administración, reportes y Auth. El contexto es `pos` exclusivamente para `sales.pos`, `auth` para login/contraseña y `admin` para los demás. Tickets imprimibles/exportaciones conservan su presentación propia. El encabezado es sticky, mínimo 72 px; la navegación ocupa otra fila en flujo normal. Bajo 1024 px se abre una lista temporal, inicialmente cerrada.

La fuente de enlaces son los parciales de cada módulo; `layouts.partials.navigation` los agrupa mediante `x-ui.nav-group`. En POS se omiten Catálogo, Reportes y motivos autorizados. Caja es un enlace directo. El permiso se evalúa en Blade/servidor; no se enviarán opciones restringidas para ocultarlas mediante CSS.

El nombre del encabezado procede de `auth('web')->user()->name`. No equivale necesariamente al propietario de terminal ni a toda identidad presentada por un módulo. No se consultan roles ni estados adicionales. Marca: enlace tipográfico FresaPOS a `url('/')`, sin recurso gráfico oficial en este componente.

El selector de tema y el diálogo no son redundantes: el diálogo incluye tema, densidad, tamaño de texto, movimiento y compatibilidad con la antigua preferencia lateral. `theme.js` aplica preferencias antes del CSS y usa `fresapos.ui.visual.v1`; se conservará byte a byte. `layout.js` gestiona interacción visual, sin llamadas HTTP. Capas existentes: contenido 0, sticky 20, overlay 40, diálogo 60 y aviso 80; los diálogos nativos ocupan la capa superior del navegador. Algunas vistas ya elevan el encabezado a 21.

## Línea base ejecutada antes de cambiar producto

- Feature + Architecture: 1,165 pruebas, 6,434 aserciones, aprobado, 03:12.266.
- Integración SQL: 65 pruebas, 579 aserciones, aprobado, 01:59.916. Filtro `AuthenticationTest|AdvancedSecurityTest|UserSecurityTest`, incluye AdminBootstrapAuthenticationTest; base independiente protegida.
- Pint aprobado; Larastan sin errores.
- Navegador: 432 comprobaciones aprobadas, sin errores JavaScript, Chrome y Edge; seis resoluciones, tres temas, cuatro superficies. Capturas y medidas en `evidencias/antes`.

Los renders de QA usan fixtures ya existentes, identidad en memoria y conexiones SQL deshabilitadas. Se corrigió en el exportador privado el nombre del componente POS para sustituirlo antes del render; el intento inicial fue bloqueado por no existir conexión configurada. No se ejecutaron operaciones ni se accedió a datos operativos.

## Plan de archivos

Modificar solamente layout, encabezado, componente de grupo y sus estilos/interacción globales de presentación. Conservar parciales de módulos, condiciones de autorización, rutas, formularios de seguridad, tema, backend, esquema y dependencias. Añadir pruebas de equivalencia y evidencias. Las pruebas existentes se conservan intactas.
