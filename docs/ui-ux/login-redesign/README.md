# Login y preferencias — informe final

9 de diciembre de 2026. [Auditoría inicial](auditoria-inicial.md), [diagnóstico y corrección de raíz](diagnostico-url-raiz.md), [arquitectura visual](arquitectura-visual.md), [pruebas y comandos reales](resultados-pruebas.md), [excepción autorizada de pruebas](test-proposal.md).

## 1–2. Resumen y repositorio inicial

Se rediseñaron el acceso público y las preferencias visuales, y se corrigió la raíz para entrar al flujo de acceso existente. Se reutilizan el Application Shell, tokens, Inter local, iconos y preferencias. Sin dependencias ni mecanismos de autenticación nuevos.

Inicio: `main`, HEAD `6d5fd807b2050d03919494dce997e717c06676cd`, árbol limpio. Se preservó el rediseño anterior. No se realizaron commits, pushes, merges ni despliegues.

## 3–7. Diagnóstico, causa y corrección funcional

No se reprodujo una página totalmente blanca: `/` respondía 200 con la vista provisional welcome, sin formulario ni redirección. La causa confirmada era `Route::view('/', 'welcome')`. Se reemplazó únicamente esa entrada por redirección a `auth.account` bajo `auth.no-store` y `auth.access.web`.

Invitado: **302 a `/login`**. Sesión válida: destino existente Mi cuenta; cambio obligatorio: contraseña. Expirada/revocada: limpieza y salida de sesión existentes. No se decide POS/admin por rol ni se aceptan destinos de parámetros. La cadena no genera bucles y mantiene permisos de destino. La respuesta anónima real incluye `Cache-Control: no-store, private`; Chrome y Edge llegaron desde `/` al login real.

Ocho pruebas SQL nuevas confirman esos escenarios, incluidos roles cashier/waiter/admin y terminal con cambio de empleado. Se conservan identificador de sesión, identidad, propietario y método de acceso en navegación válida. No cambian redirecciones posteriores al login, políticas ni servicios.

## 8–10. Arquitectura, barra pública y login

Barra pública de **64 px**, sin navegación ni identidad privada incluso al visitar login desde una sesión existente. En escritorio: panel corporativo aproximado 44 % y acceso 56 %, formulario máximo 440 px. En tablet vertical/móvil se prioriza el formulario. Sin estadísticas ficticias, imágenes externas ni accesos públicos a módulos protegidos.

Título Bienvenido, ayuda, campos cómodos y errores semánticos. El formulario Livewire permanece intacto: mismos nombres, POST, endpoint, CSRF, bindings, validaciones, autocomplete y Entrar. Se decidió conservar la contraseña protegida sin añadir el control opcional de visibilidad. No se crean recuperación, registro, recordarme ni restricciones nuevas.

## 11–13. Preferencias, reutilización y archivos

Diálogo compartido con tarjetas Claro/Oscuro/Automático, iconos, check y estado accesible. Se mantiene el motor `theme.js` intacto, la clave, valores y aplicación inmediata. Densidad, texto, movimiento, compatibilidad lateral anterior, Restablecer y Listo conservan semántica. Cabecera y acciones visibles, cuerpo desplazable y foco nativo. No hay envío del login al usar preferencias.

Producto modificado: `routes/web.php`, vista `Modules/Auth/resources/views/login.blade.php`, layout `app.blade.php`, parciales `header.blade.php`/`preferences.blade.php`, `public/css/ui/layouts.css` y `public/js/ui/layout.js`. Añadido `public/css/ui/login.css`, cargado solo en login. Los estilos internos de otros módulos se conservan.

QA: ocho casos Feature y ocho SQL nuevos, cinco snapshots Blade, documentos y evidencias. Con autorización expresa se ajustaron únicamente las entradas de cinco pruebas históricas según el parche acordado; se conservaron todas sus comprobaciones. Sin cambios de dependencias, configuración, conexión, autenticación ni esquema.

## 14–17. Equivalencia, autenticación, autorización y seguridad

La única modificación funcional es `/`. Controladores, componente Login, middleware, contraseñas, intentos/bloqueos, cookies, tokens, sesiones, expiración, revocación, permisos, auditoría y destinos postlogin permanecen intactos. El uso de middleware existente en raíz aplica su actualización normal de actividad, sin reglas nuevas.

Se mantienen errores genéricos, escape, asociación de campos y limpieza de contraseña del componente. No se añaden scripts que lean o almacenen credenciales. Tarjetas de tema llaman a la API visual existente; Restablecer mantiene claves ajenas. La privacidad del login con guard autenticado está probada sin limpiar esa sesión. No hay redirecciones abiertas ni enlaces corporativos a módulos protegidos.

## 18–21. Pruebas, responsividad, temas y accesibilidad

- **1,294 pruebas / 8,554 aserciones** en Feature + Architecture, aprobado; línea base 1,286 / 8,477.
- **73 pruebas / 650 aserciones** SQL de seguridad y raíz, aprobado; línea base 65 / 579.
- Pint aprobado; Larastan sin errores tras la adaptación autorizada.
- **2,076 comprobaciones visuales** y **33 nativas** aprobadas, sin errores JavaScript.
- Raíz real 302 a login; base `fresapos_test` con cero tablas de usuario al terminar.

Chrome/Edge, siete resoluciones de 1920×1080 a 360×800, tres temas y ambos tamaños de texto. Se verifican errores extensos, foco, teclado, tarjetas, persistencia, viewport corto, Enter/POST y ausencia de exposición privada. WCAG 2.2 AA se mantiene como objetivo; no se certifica una auditoría completa.

## 22–23. Evidencias y Git final

40 capturas comparables en `evidencias/antes` y `evidencias/despues`; JSON de estados/medidas y logs en `evidencias/pruebas`. Se registran también intentos intermedios de QA y los cinco fallos históricos resueltos con la autorización. Ninguna aserción fue retirada.

HEAD permanece `6d5fd807b2050d03919494dce997e717c06676cd`. `git diff --check` aprobado. Solo cambios locales del alcance descrito; las únicas pruebas existentes modificadas son las cinco autorizadas. Sin publicaciones ni despliegues.

## 24–26. Limitaciones, riesgos y observaciones

La matriz visual usa HTML estático controlado; no sustituye la autenticación real validada por SQL. El POST nativo del navegador se intercepta antes del servidor con datos sintéticos. Las visitas reales de navegador a raíz/login son anónimas y de solo lectura. No se realizaron operaciones comerciales reales ni se ejecutaron todas las suites financieras/concurrencia, cuyo código no cambia.

Pendientes complementarios: lector de pantalla, gestor de contraseñas externo, teclado virtual físico, contraste exhaustivo y aprobación visual del usuario. No se verificaron despliegues Azure/cPanel. Las herramientas privadas de QA requieren este entorno; el hosting no requiere Node/Vite ni nuevos recursos externos.

No quedan decisiones de implementación ni autorizaciones pendientes para este alcance.

## 27. Dictamen técnico

**ACEPTADO CON OBSERVACIONES.** La raíz y los mecanismos conservados están probados; regresión completa, seguridad, formato, análisis y navegador pasan. Las observaciones corresponden a las verificaciones complementarias y límites documentados. El dictamen técnico no sustituye la aprobación visual final del usuario.
