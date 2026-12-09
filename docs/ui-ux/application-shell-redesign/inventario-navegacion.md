# Inventario y contrato de navegación

Todas las entradas son enlaces GET sin parámetros adicionales, salvo el cierre POST descrito abajo. Los roles no se infieren en la interfaz: se conservan exactamente los permisos efectivos recibidos por Gate. En escritorio y móvil se renderiza un único árbol con estos mismos parciales.

| Identificador / módulo | Etiqueta | Ruta / parámetros | Visibilidad existente | Activo existente |
|---|---|---|---|---|
| sales.pos / Ventas | Punto de venta | `sales.pos` | Web autenticado + `sales.view` + `catalog.products.view` | `sales.pos` |
| auth.admin / Ventas | Administración | `auth.admin` | Anterior + `users.view` | El enlace original no declara aria-current; se conserva |
| cash.desk / Caja | Caja | `cash.desk` | Web autenticado + `cash.view` | `cash.desk` |
| catalog.products / Catálogo | Productos | `catalog.products` | Fuera de POS, autenticado, `catalog.products.view` y alguno de create/update/deactivate/restore | `catalog.products` |
| catalog.categories / Catálogo | Categorías | `catalog.categories` | Fuera de POS, autenticado + `catalog.categories.manage` | `catalog.categories` |
| auth.account / Administración | Mi cuenta | `auth.account` | Autenticado y acceso POS (sales.view + catalog.products.view), o fuera de POS con categoría administrable/producto editable como arriba | `auth.account` |
| sales.reasons / Administración | Motivos autorizados de ventas | `sales.reasons` | Fuera de POS, autenticado + `settings.update` + `sales.view` | `sales.reasons` |
| reports.summary / Reportes | Resumen | `reports.index` | Fuera de POS + `reports.view` | `reports.*` y grupo summary |
| reports.sales / Reportes | Ventas | `reports.show`, report=sales | Anterior | `reports.*` y grupo sales |
| reports.cash / Reportes | Caja | `reports.show`, report=cash-movements | Anterior | `reports.*` y grupo cash |
| brand / Marca | FresaPOS | `url('/')` | Siempre | Sin estado añadido |
| logout / Usuario | Cerrar sesión | `auth.web.logout`, **POST**, campo `_token` | Web autenticado | No aplica |

Grupos vacíos no se muestran. En POS siguen presentes solo los enlaces autorizados de Ventas, Caja y Administración (Mi cuenta); se conservan las exclusiones de los parciales actuales. `ReportNavigation::GROUPS` sigue siendo la fuente de los tres accesos y las nueve pestañas internas permanecen intactas.

## Seguridad y contexto

Las rutas mantienen sus middleware actuales: Auth usa `auth.no-store`/`auth.access.web`; administración añade `can:users.view`, POS añade `PosAccess`, motivos añade `can:settings.update`, caja añade `CashAccess`. No se altera el mecanismo de terminal/cambio de empleado ni las redirecciones. Los menús no sustituyen la autorización de ruta. Tampoco se añaden accesos personales alternativos con condiciones diferentes: Mi cuenta conserva su ubicación y visibilidad en Administración; el menú del usuario agrupa identidad recibida y el cierre ya existente.

Los controles de apariencia son exclusivamente locales: tema claro/oscuro/automático, diálogo de preferencias y restablecimiento, con las mismas claves y valores. Apertura/cierre de navegación nunca envía solicitudes ni modifica datos operativos.
