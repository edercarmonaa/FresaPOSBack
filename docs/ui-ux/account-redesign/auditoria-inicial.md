# Auditoría de cuenta y seguridad

9 de diciembre de 2026. Repositorio limpio en `main`, HEAD `4e42ddf4539f9192fbc8a43257d834e6d60c4c76`. No se encontraron archivos `AGENTS.md` en el repositorio. Se conservan los rediseños anteriores de cuenta, navegación, catálogo, POS, caja y reportes.

## Alcance real

Tres plantillas: `Modules/Auth/resources/views/account.blade.php`, `password.blade.php` y `livewire-sessions.blade.php`. Comparten `layouts.app`, `auth.css`, tokens, temas y controles locales. `/account` contiene el componente Livewire `auth.sessions`; `/auth/password` es una vista independiente usada también en el flujo de cambio obligatorio.

El encabezado anterior «Tu acceso» mezclaba identidad con accesos a configuración. Todos los formularios estaban desplegados, los botones de credenciales ocupaban el ancho completo y la consulta de sesiones era excesivamente alta. La tabla partía fechas y el texto «Revocar». Las capturas previas se generan con información ficticia y sin SQL.

## Contratos que se conservan

| Área | Contrato verificado |
|---|---|
| Identidad | El controlador inspecciona el ID de `Auth::guard('web')`. Después de un cambio de empleado, el contexto autenticado corresponde al nuevo empleado; el propietario de la terminal es otro dato interno que no se envía a esta vista. Se presenta exclusivamente la identidad recibida como empleado activo. |
| Roles | Nombres recibidos en `identity->roles`; sin deducción de permisos por etiquetas. |
| Administración | Enlace `auth.admin` condicionado por `users.view`; middleware y requisitos de contraseña completa no se alteran. |
| Contraseña | POST `auth.password.update`, campos `current_password`, `password`, `password_confirmation`, CSRF, validación y redirección existentes. No se añade un regreso que pueda interferir con cambio obligatorio. |
| Política | `PasswordStrength`: UTF-8 válido, mínimo 8 caracteres, máximo 72 bytes, mayúscula/minúscula Unicode, número, puntuación/símbolo, sin caracteres de control. La interfaz conserva la ayuda existente; no añade validación JavaScript ni medidor. |
| PIN | POST `auth.pin`: contraseña actual y PIN textual confirmado, regex de 4–6 dígitos. `auth.pin.disable` requiere contraseña actual. Campos password e inputmode numeric, sin conversión numérica ni valores precargados. |
| Terminal | Formulario `auth.terminal` condicionado por `cash.open`; contraseña actual, alcance y vigencia existentes. |
| Cambio de empleado | POST `auth.employee`, usuario entrante y PIN; el servicio exige terminal y permisos operativos y bloquea acceso administrativo por PIN. No hay selector ni enumeración de usuarios. |
| Consulta de sesiones | `wire:submit="consult"`, `wire:model="userId"`, longitud 26 y validación ULID en servidor. Formulario visible con `users.status`. Vacío consulta al actor. `selectedUserId` está bloqueado en Livewire; consultar no cambia el objetivo hasta autorizarlo. |
| Tabla | Seis columnas, hasta 50 registros, sin paginación adicional. Orden por defecto y cinco criterios existentes gestionados por `table-sorting.js` y `sortBy`, sin cambios. |
| Estados | `active`, `expired`, `revoked`, calculados por servidor. Activo no identifica sesión actual. No se usa reloj del navegador. |
| Revocación individual | Botón solo para estado active; `wire:click="revoke(id)"`, `wire:confirm` original y reautorización de servidor. ID de registro administrativo, no token reutilizable. |
| Cerrar mis otros accesos | `revokeOthers` usa siempre al actor y excluye el registro web actual; revoca los demás accesos entre canales. No usa al usuario consultado. |
| Revocar todos | `revokeAll` usa al objetivo autorizado consultado (o actor por defecto), sin exclusión del actual. Revoca sesiones y tokens según servicio existente; requiere autenticarse de nuevo. |
| Cierre de sesión | POST `auth.web.logout`, CSRF, invalidación real y redirección originales. El cierre de navegación global permanece intacto. |

No se reciben estados fiables de PIN configurado/deshabilitado, autorización actual de terminal o identificación del registro actual. Se omiten esas insignias en lugar de ampliar backend o inferirlas. El estado expirado sí existe y se conserva.

## Línea base ejecutada

- Feature + Architecture: **1,045 pruebas, 5,808 aserciones**, aprobadas, 04:35.234.
- SQL de autenticación y seguridad: **65 pruebas, 579 aserciones**, aprobadas, 03:29.233. Incluye `AuthenticationTest`, `AdvancedSecurityTest`, `UserSecurityTest` y la coincidencia `AdminBootstrapAuthenticationTest`.
- Pint aprobado; Larastan sin errores.
- Navegador: 360 comprobaciones iniciales; 24 fallos visuales del encabezado superpuesto a navegación, sin errores JavaScript.

Las referencias de las tres plantillas están congeladas en `tests/Fixtures/AccountRedesign/Before`. Se generan 30 HTML de prueba sin base de datos; no se utilizan contraseñas, PIN, tokens, cookies ni sesiones reales en las capturas. El marcador CSRF utilizado por el renderizador es ficticio y no funcional.
