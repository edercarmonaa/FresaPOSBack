# Application Shell — informe final

9 de diciembre de 2026. [Auditoría inicial](auditoria-inicial.md), [inventario y contrato](inventario-navegacion.md), [arquitectura y decisiones](arquitectura-visual.md), [resultados y comandos reales](resultados-pruebas.md).

## 1–3. Resumen, repositorio y diagnóstico

Se implementó una barra horizontal compacta, con variantes de dos filas y panel temporal, sobre el shell existente. El encabezado anterior y la navegación sumaban 133 px en la referencia de escritorio; ahora suman 69 px. Se diferencian módulo activo, menú abierto y foco. Se preservan rutas, permisos, identidad y operaciones.

Inicio: `main`, HEAD `9d7f5a31df3e243dadbb244c909d473d1926dc27`, árbol limpio. La auditoría confirmó un layout compartido con contexto POS y exclusiones específicas; selector de tema y preferencias completas tenían capacidades diferentes.

## 4–5. Inventario y arquitectura

El [inventario](inventario-navegacion.md) registra cada destino, método, parámetro, visibilidad y activo. Los mismos parciales de módulos siguen siendo la fuente única. El encabezado recibe un solo árbol de navegación autorizado y lo adapta por CSS; no se duplican permisos para móvil ni se añaden consultas.

## 6–8. Barra, menú y desplegables

Marca tipográfica FresaPOS y enlace original conservados. En 1280 px o más se presenta una fila; entre 1024 y 1279, dos filas compactas; bajo 1024, panel temporal. Caja permanece como acceso directo. Los cuatro grupos restantes mantienen todos sus destinos autorizados, incluidos los accesos que solo aparecen con permisos específicos.

Disclosures nativos con teclado, cierre fuera/Escape/selección, exclusión mutua, foco y estados diferenciados. Submenús de 280 px, contenido multilínea y límites de viewport; no dependen de hover. La detección de activo existente se conserva, incluido su límite histórico para el enlace Administración de Ventas.

## 9–11. Usuario, apariencia y móvil

Menú personal con la misma identidad autenticada, inicial decorativa y nombre completo accesible. El único cierre de sesión del encabezado conserva formulario POST y CSRF. Mi cuenta sigue en Administración bajo sus condiciones originales; no se agregan accesos personales con permisos distintos.

Apariencia compacta con icono/nombre del modo seleccionado, mismo select y acceso a todas las preferencias. `theme.js` y su clave de persistencia quedan intactos. El panel móvil temporal tiene cierre y fondo pulsable; gestiona foco y scroll sin declararse un modal ficticio ni duplicar formularios sensibles.

## 12–13. Componentes y archivos

Reutilizados layout, parciales, `x-ui.nav-group`, `x-ui.icon`, tokens, Inter local, script de preferencias y diálogo existente. Dos iconos nuevos dentro de la misma biblioteca: luna y monitor. Sin dependencias, solicitudes de assets ni herramientas de build nuevas para el producto.

Seis archivos de producto modificados:

- `resources/views/layouts/app.blade.php`
- `resources/views/layouts/partials/header.blade.php`
- `resources/views/components/ui/nav-group.blade.php`
- `resources/views/components/ui/icon.blade.php`
- `public/css/ui/layouts.css`
- `public/js/ui/layout.js`

Añadidos: `tests/Feature/ApplicationShellPresentationTest.php`, dos snapshots en `tests/Fixtures/ApplicationShell/Before`, esta documentación y evidencias. No se modifica ninguna prueba existente.

## 14–17. Compatibilidad con POS, caja, reportes y cuenta

POS conserva layout contextual, módulos visibles, empleado operativo, carrito, paneles, controles y scripts. Caja conserva apertura, movimientos, arqueo, cierre y sus modales. Reportes conserva los tres grupos, nueve reportes y todas las pestañas, filtros, tablas y exportaciones. Cuenta/contraseña mantienen formularios y navegación interna.

Los 26 contenidos renderizados `main` tienen SHA-256 idéntico antes/después, incluidos nueve reportes, POS, caja y cuenta. La integración SQL adicional verifica acceso HTTP real y carga única de recursos de estas superficies. No se alteran estructuras funcionales internas ni se simulan operaciones financieras para producir capturas.

## 18–20. Equivalencia, permisos y seguridad

121 pruebas nuevas comparan shell anterior/actual en doce combinaciones de permisos y diez contextos más invitado. Se mantienen enlaces, parámetros, activo, marca y salida; se verifican escape de identidad, CSRF, preferencias e IDs únicos, sin SQL en los renders. Las pruebas existentes de navegación pasan intactas.

No se envían opciones restringidas para esconderlas con CSS. No se cambian roles, permisos, middleware, identidad operativa, terminales, sesiones, cookies, tokens, redirecciones, auditoría ni mecanismos de seguridad. El JavaScript de navegación no hace solicitudes ni almacena identidad. El POST nativo se verificó interceptado; la invalidación real se cubre mediante las pruebas SQL existentes.

## 21–24. Pruebas, responsividad, accesibilidad y temas

- Feature + Architecture: **1,286 pruebas / 8,477 aserciones**, aprobado; línea base 1,165 / 6,434.
- SQL: **70 pruebas / 659 aserciones**, aprobado; incluye los mismos 65 / 579 de seguridad de la línea base más cinco casos operativos HTTP.
- Pint aprobado; Larastan sin errores.
- Navegador: **4,024 comprobaciones aprobadas**; interacción nativa adicional: **51 aprobadas**; sin errores JavaScript.
- `/up`: 200. Base independiente `fresapos_test`: 0 tablas de usuario tras las pruebas.

Chrome/Edge, seis resoluciones y claro/oscuro/automático. Se comprobaron teclado, foco, táctil, cierre, persistencia, preferencias, superposición y ausencia de overflow/IDs duplicados. WCAG 2.2 AA es objetivo de diseño; no se certifica una auditoría completa ni uso de lector de pantalla real.

## 25–26. Evidencias y Git final

40 capturas comparables en `evidencias/antes` y `evidencias/despues`. Cada carpeta incluye `summary.json` con medidas y comprobaciones. Logs aprobados, interacción nativa, hashes de contenido, salud y limpieza SQL en `evidencias/pruebas`.

HEAD permanece `9d7f5a31df3e243dadbb244c909d473d1926dc27`. Cambios locales únicamente; `git diff --check` aprobado. Módulos, backend, rutas, configuración, dependencias, `theme.js` y pruebas existentes sin cambios. Sin commits, pushes, merges, publicaciones ni despliegues.

## 27–29. Limitaciones, riesgos y observaciones

El navegador usa HTML real con fixtures aisladas; no representa una jornada operativa con Livewire hidratado y credenciales reales. La verificación HTTP/SQL complementa esa evidencia. No se ejecutaron toda Integration, concurrencia financiera ni impresión física. No se modificó su código y no se afirma haber repetido esas verificaciones.

Pendientes complementarios: evaluación con lector de pantalla, contraste exhaustivo y aceptación visual del usuario. El cambio de empleado en servidor mantiene su implementación; el encabezado no guarda una copia local de identidad. Los estados de terminal/caja y roles no se muestran si no están disponibles. Se preserva el límite histórico del activo para el acceso Administración de Ventas, sin introducir heurísticas nuevas.

Las herramientas visuales privadas requieren este entorno local; no forman parte de requisitos de hosting. Azure/cPanel no se despliegan ni verifican en esta entrega. No quedan decisiones de implementación que requieran autorización adicional.

## 30. Dictamen técnico

**ACEPTADO CON OBSERVACIONES.** Las comprobaciones de regresión, seguridad e interacción ejecutadas pasan, con equivalencia del contenido y sin cambios funcionales de negocio. Las observaciones son las verificaciones complementarias y límites documentados arriba. Este dictamen no sustituye la aprobación visual final del usuario.
