# Raíz: causa, corrección y evidencia

## Antes

GET anónimo a `http://127.0.0.1:8080/`: **200**, 7,288 bytes, `main` y `h1` presentes, sin formulario de login. El contenido era la vista provisional `welcome`, «Entorno base del monolito modular». Por tanto, no se confirmó una pantalla totalmente blanca, una excepción ni un fallo de entrada del servidor. La causa comprobada de no llegar a autenticación era la definición `Route::view('/', 'welcome')` sin derivación al acceso.

## Cambio mínimo

```php
Route::get('/', fn () => redirect()->route('auth.account'))
    ->middleware(['auth.no-store', 'auth.access.web']);
```

No se crean servicios ni decisiones por rol. La cadena existente realiza estas salidas:

| Contexto | Respuesta de `/` | Continuación comprobada |
|---|---|---|
| Invitado | 302 a `login` | `/login` responde 200 |
| Sesión válida de cajero/mesero/admin | 302 a `auth.account` | Cuenta responde 200; restricciones administrativas conservadas |
| Contraseña obligatoria | 302 a `auth.password` desde el middleware | Formulario existente responde 200 |
| Expirada o revocada | 302 a `login` desde el middleware | Retiro y limpieza existentes; cuenta continúa protegida |
| Terminal autorizada / empleado por PIN | 302 a `auth.account` | Conserva sesión, empleado, propietario y método de acceso |

Las redirecciones son temporales y gestionadas por Laravel. No hay JavaScript, meta refresh ni destinos procedentes de query string. El login POST y Livewire siguen eligiendo `auth.password`/`auth.account` exactamente como antes. No se redirige indiscriminadamente al POS ni se concede acceso administrativo por haber iniciado sesión.

Al proteger también la raíz se ejecuta la actualización normal de actividad del middleware existente, igual que al visitar Mi cuenta; no se crean reglas de expiración ni se alteran sus duraciones.

## Pruebas reales

Ocho casos SQL nuevos, **71 aserciones**, aprobados antes del rediseño y en la regresión posterior. Usan SQL Server y `fresapos_test` con su salvaguarda; no credenciales operativas. Roles cashier/waiter y bootstrap admin reales del proyecto; se verifican expiración/revocación y terminal/cambio de empleado. Las credenciales de fixtures permanecen solo en pruebas, nunca en la evidencia de navegador.

La solicitud HTTP anónima final a `127.0.0.1:8080/` con seguimiento desactivado confirma **302**, Location local `/login`, Cache-Control privado no almacenable: [root-after.json](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/login-redesign/evidencias/pruebas/root-after.json). Chrome y Edge, en contextos anónimos separados, navegaron desde la raíz real hasta el formulario de login sin bucles ni errores JavaScript.

Las cinco pruebas que esperaban 200 en raíz se adaptaron únicamente tras autorización expresa. Conservan todas las comprobaciones del documento público sobre `/login` y añaden redirección de raíz. No se eliminaron ni redujeron aserciones para esconder fallos.
