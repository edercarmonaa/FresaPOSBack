# Centro de cuenta y seguridad — informe

9 de diciembre de 2026. Véanse [auditoría](auditoria-inicial.md), [decisiones de diseño](decisiones-diseno.md), [pruebas y evidencias](resultados-pruebas.md) y [adaptación puntual autorizada](test-proposal.md).

## 1–3. Resumen, estado inicial y diagnóstico

Rediseño de `/account` y `/auth/password`, exclusivamente de presentación. Repositorio inicialmente limpio en `main`, HEAD `4e42ddf4539f9192fbc8a43257d834e6d60c4c76`. Los formularios permanentes y botones de ancho completo alargaban la cuenta y diluían acciones sensibles; la tabla partía fechas y el texto Revocar.

## 4–5. Arquitectura, identidad y navegación

Encabezado «Centro de cuenta y seguridad», inicial decorativa, empleado activo, usuario y roles recibidos, con enlace administrativo bajo el mismo permiso. Cuatro enlaces nativos a secciones existentes: Mi cuenta, Seguridad, Terminal y Sesiones. No hay rutas, persistencia ni consultas nuevas. El usuario autenticado de navegación y el empleado presentado no se sustituyen por un propietario de terminal supuesto.

## 6. Contraseña

Vista especializada, formulario de anchura adecuada, ayuda original verificada contra `PasswordStrength` y acciones diferenciadas. Se conservan campos, autocompletado, CSRF, POST, reglas, redirecciones y cambio obligatorio. No hay medidor ni validación JavaScript paralela. Los errores se asocian a campos y reciben foco nativo.

## 7. PIN

Configuración y deshabilitación en desplegables independientes. Se conserva PIN textual protegido de 4–6 dígitos, confirmación y contraseña actual. No se muestra un estado de PIN que no llega del backend. No se copian ni repueblan credenciales. Las operaciones sensibles mantienen su reautenticación.

## 8–9. Terminal y cambio de empleado

Panel específico con la misma condición `cash.open` para autorizar terminal y el formulario original de cambio de empleado. La explicación mantiene la diferencia entre acceso operativo y administrativo. No hay selector de usuarios, enumeración ni estado de terminal supuesto; vigencia y contexto operativo permanecen en servidor.

## 10. Sesiones

Barra compacta para ULID, objetivo autorizado y tabla de seis columnas, con encabezados legibles, estados recibidos y fechas UTC separadas visualmente. Se conservan microsegundos y cadena original accesible. No se identifica falsamente una sesión activa como actual. Se mantienen los cinco criterios de ordenamiento, límite de 50 y todas las filas; no se añade paginación ni filtros funcionales.

## 11. Revocaciones

Revocar individual aparece solamente donde ya aparecía y conserva `wire:click`/`wire:confirm`. Cerrar mis otros accesos y Revocar todos mantienen alcances distintos, sus confirmaciones originales y autorizaciones de servidor. Se agrupan con textos basados en el contrato inspeccionado, sin nuevas confirmaciones obligatorias.

## 12. Cierre de sesión

Acción compacta en un panel final, conservando POST, CSRF e invalidación real. El cierre global de navegación no se modifica.

## 13–14. Componentes y archivos

Se reutilizan layout, fuente, iconos, tokens, temas y controles Auth. Modificados únicamente tres archivos de producto: `Modules/Auth/resources/views/account.blade.php`, `password.blade.php` y `livewire-sessions.blade.php`. Añadidos `partials/session-date.blade.php` y `public/css/ui/account-center.css`. No se añade JavaScript de producto ni dependencias.

QA nuevo: `tests/Feature/AccountCenterPresentationTest.php`, `tests/Support/AccountPresentationContract.php` y `tests/Fixtures/AccountRedesign` con referencia congelada. Con autorización expresa del usuario, `AuthPresentationTest.php` cambia únicamente una importación y la comparación de contratos. Las demás pruebas existentes y sus fixtures permanecen intactas.

## 15–18. Equivalencia, autenticación, autorización y seguridad

Se conservan controles, contratos, métodos, campos, validación, permisos, confirmaciones, estados, fechas y alcance de acciones. **120 pruebas nuevas pasan**. Las **65 pruebas SQL de seguridad pasan antes y después**, con sus 579 aserciones. No se modifican backend, rutas, API, esquema, hashing, cookies, tokens, límites, expiración, auditoría ni políticas de acceso.

Credenciales vacías/protegidas y formularios independientes. Sin scripts nuevos que lean o almacenen credenciales. Todo nombre, rol, dispositivo y mensaje se escapa con Blade. El objetivo de sesiones continúa bloqueado y reautorizado por el componente existente. No se trasladan datos de sesión restringidos al navegador.

## 19–20. Pruebas y evidencia

[Resultados reales](resultados-pruebas.md): regresión final **1,165 pruebas y 6,434 aserciones aprobadas**, frente a 1,045 y 5,808 de la línea base. Matriz visual final de **2,116 comprobaciones aprobadas**, 14 comprobaciones nativas aprobadas, Pint aprobado y Larastan sin errores. Salud local `/up`: 200. La base `fresapos_test` quedó con cero tablas de usuario.

Capturas comparativas en `evidencias/before` y `evidencias/after`; mediciones y verificaciones en `summary.json`. Los registros exitosos están en `evidencias/pruebas`, con datos ficticios y sin credenciales, cookies ni tokens reales.

## 21–23. Responsividad, temas y accesibilidad

Dos navegadores, seis resoluciones y los tres temas existentes. Cuenta compacta en escritorio y secciones apiladas en móvil. Desplazamiento horizontal limitado a navegación contextual/tabla; foco visible, teclado nativo, fechas completas accesibles, mensajes asociados y desplegables abiertos ante errores. Se verificaron contraste de textos seleccionados y foco nativo del resumen de error.

WCAG 2.2 AA es objetivo de diseño; no se afirma auditoría completa ni prueba con lector de pantalla real.

## 24. Git

Cambios locales, sin commits, pushes, merges, publicaciones ni despliegues. HEAD sin modificar. `git diff --check` aprobado; backend, configuración, dependencias, layout global y JavaScript de producto intactos.

## 25–27. Limitaciones, riesgos y observaciones

No se amplía backend para mostrar estados de PIN, terminal o registro actual. Las fechas permanecen UTC. La matriz de navegador usa HTML controlado e intercepta el envío nativo; las pruebas SQL ejercitan los servicios y solicitudes reales. La sesión operativa autenticada completa y la auditoría integral de accesibilidad permanecen como verificaciones complementarias.

La adaptación de `AuthPresentationTest` fue autorizada expresamente y aplicada según [la propuesta](test-proposal.md). Los dos fallos de la regresión intermedia quedaron resueltos; la suite completa final pasó. No quedan decisiones de implementación ni permisos pendientes para este alcance. Permanecen las verificaciones complementarias indicadas arriba.

## 28. Dictamen técnico

**ACEPTADO CON OBSERVACIONES.** La suite completa, las pruebas SQL de seguridad, Pint, Larastan y las comprobaciones de navegador ejecutadas pasan; no se identificó regresión de autenticación o autorización. Las observaciones corresponden a la sesión operativa autenticada completa y la auditoría integral de accesibilidad, que no se ejecutaron. Este dictamen técnico no sustituye la aprobación visual final del usuario.
