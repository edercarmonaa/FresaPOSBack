# Auditoría inicial

9 de diciembre de 2026. Rama `main`, HEAD `6d5fd807b2050d03919494dce997e717c06676cd`, árbol limpio. El Application Shell previo está incorporado. No se encontraron instrucciones AGENTS.md aplicables. No se realizan commits, pushes ni despliegues.

## Diagnóstico de `/`

Se reprodujo GET `http://127.0.0.1:8080/` sin credenciales: **200**, respuesta de 7,288 bytes, con `main` y `h1`, sin formulario de login. **No se reprodujo una página completamente blanca.** La ruta real es `Route::view('/', 'welcome')`; la vista contiene FresaPOS y «Entorno base del monolito modular». No tiene decisión de acceso ni redirección. Esta vista provisional, no una ruta ausente ni un fallo SQL, explica que no conduzca al acceso. El HTML renderiza el shell y las capturas de referencia no presentan errores JavaScript.

## Contrato de autenticación

`/login` GET muestra la vista con componente Livewire. El formulario conserva POST a `auth.web.login`, CSRF, `wire:submit=login`, username requerido/maxlength 64/autocomplete username y password protegido requerido/maxlength 72/autocomplete current-password. Sin recordarme, registro ni recuperación pública. No se cambian nombres, límites, mensajes ni validaciones.

Tanto `WebAuthenticationController::login` como `Login::login` conducen al mismo destino: `auth.password` si `mustChangePassword`, o `auth.account`. No se elige POS/admin por rol. El componente limpia password en finally y conserva el mensaje genérico de credenciales. No se modifica su código.

`auth.access.web` (`EnsureWebAccess`) comprueba guard, SessionRegistry e IdentityAccess; retira contexto inválido y utiliza la salida existente para expiración/revocación. También impone cambio de contraseña. `auth.no-store` conserva sus reglas HTTPS fuera de local/testing y respuesta privada no almacenable. La corrección de raíz reutilizará ambos middleware y redirigirá a la ruta de cuenta: así la decisión de sesión permanece en el mecanismo actual, no en una autenticación paralela.

## Preferencias y visual

Layout compartido `layouts.app`, contexto auth en login/contraseña. Tema aplicado en head por `theme.js`, clave `fresapos.ui.visual.v1`: theme auto/light/dark; density standard/compact/comfortable; text normal/large; motion auto/reduce; sidebar expanded/collapsed por compatibilidad. Los cambios son inmediatos; Listo solo cierra. Restablecer aplica los mismos defaults sin limpiar otras claves. El rediseño conservará este script y API.

Se reutilizan tokens, Inter local, biblioteca SVG, disclosures, diálogo nativo y restauración de foco del shell. Se conservan las escalas de texto y las capacidades de los controles existentes. El nuevo diseño público no mostrará navegación ni identidad privada incluso si se visita el login desde una sesión existente; no cambia esa sesión.

## Línea base técnica ejecutada

- Feature + Architecture: **1,286 pruebas / 8,477 aserciones**, aprobado, 03:42.769.
- SQL seguridad: **65 pruebas / 579 aserciones**, aprobado, 02:34.017; conexión independiente protegida `sqlsrv_testing`.
- Pint aprobado; Larastan sin errores.
- Capturas públicas con conexiones SQL deshabilitadas, datos de validación ficticios y sin credenciales operativas. La primera matriz visual tuvo 31 lecturas prematuras de restauración de foco de 840 comprobaciones, sin otros fallos ni errores JS; se repite esperando el evento nativo close antes de evaluar.

La repetición visual aprobó las **840 comprobaciones**, esperando el evento nativo de cierre; no hubo errores JavaScript. No se cambió producto para resolver la lectura prematura del test.

Cinco pruebas históricas esperan 200 en `/`: BootstrapTest, DesignSystemRenderingTest, LayoutNavigationTest, ApiConventionsTest y AdminComponentsTest. No se modificarán sin la excepción correspondiente a la protección de pruebas existente; se entregará una propuesta puntual que preserve sus verificaciones de recursos/web/Livewire sobre `/login` y añada la redirección de raíz.
