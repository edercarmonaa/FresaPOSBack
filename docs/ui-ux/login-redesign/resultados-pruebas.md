# Pruebas y evidencia real

9 de diciembre de 2026. Comandos PowerShell desde la raíz. Integración exclusivamente en SQL Server `sqlsrv_testing`, con salvaguarda de nombre y base independiente `fresapos_test`. No se ejecutaron suites SQL simultáneas ni operaciones en datos comerciales.

| Verificación | Línea base | Final |
|---|---|---|
| Feature + Architecture | 1,286 pruebas / 8,477 aserciones; aprobado, 03:42.769 | **1,294 pruebas / 8,554 aserciones; aprobado**, 02:03.967 |
| Presentación nueva | No existía | **8 pruebas / 67 aserciones**, aprobado |
| Raíz SQL nueva | No existía | **8 pruebas / 71 aserciones**, aprobado |
| Autenticación/seguridad SQL | 65 pruebas / 579 aserciones; aprobado, 02:34.017 | Mismos casos + raíz: **73 pruebas / 650 aserciones; aprobado**, 02:37.321 |
| Pruebas existentes focalizadas | Incluidas en la línea base | 127 pruebas / 2,078 aserciones, aprobado sin adaptaciones de esos casos |
| Propuesta autorizada, copias aisladas | No aplica | 60 pruebas / 455 aserciones, aprobado antes de aplicar a originales |
| Pint | Aprobado | Aprobado tras ajuste autorizado |
| Larastan | Sin errores | Sin errores tras ajuste autorizado |
| Navegador | **840 comprobaciones aprobadas** en repetición sincronizada | **2,076 comprobaciones aprobadas**, sin errores JS |
| Interacción nativa | No ejecutada separadamente | **33 comprobaciones aprobadas**, sin errores JS |
| Raíz HTTP real | 200, vista provisional, sin formulario | **302**, Location `http://127.0.0.1:8080/login`, `no-store, private` |
| Limpieza | Base independiente | **0 tablas de usuario** en `fresapos_test` |

Los tiempos reflejan condiciones de ejecución, no mejoras de rendimiento del producto. Los recuentos de suites focalizadas/copias se superponen con la suite completa y no deben sumarse como pruebas distintas.

## Comandos ejecutados

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit --testsuite Feature,Architecture
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/LoginRedesignTest.php
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Integration/RootEntrySqlServerTest.php
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/AuthPresentationTest.php tests/Feature/ApplicationShellPresentationTest.php tests/Feature/HeaderAccountPresentationTest.php
.\scripts\local.cmd php vendor/laravel/pint/builds/pint --test
.\scripts\local.cmd php vendor/phpstan/phpstan/phpstan analyse --memory-limit=512M
.\scripts\local.cmd --% php vendor/phpunit/phpunit/phpunit --testsuite Integration --filter "AuthenticationTest|AdvancedSecurityTest|UserSecurityTest"
.\scripts\local.cmd --% php vendor/phpunit/phpunit/phpunit --testsuite Integration --filter "AuthenticationTest|AdvancedSecurityTest|UserSecurityTest|RootEntrySqlServerTest"
git -c core.safecrlf=false diff --check
```

El filtro incluye `AdminBootstrapAuthenticationTest`. Conserva pruebas de credenciales válidas/inválidas, campos y errores, bloqueo, sesiones, CSRF, revocación, terminal, empleado, permisos y auditoría. Los ocho casos SQL nuevos ejercitan la raíz con contextos reales del sistema, sin sustituir el mecanismo de autenticación. Se verifica que cajero/mesero no accedan a administración, que admin mantenga su destino de cuenta, que el cambio obligatorio se imponga y que terminal/empleado no cambien por visitar `/`.

Las ocho pruebas nuevas Feature cubren redirección y método, cinco variantes de validación/escape, privacidad pública incluso con guard autenticado en memoria y equivalencia de todas las preferencias. El formulario Livewire de login se conserva intacto y se compara su contrato. Se corrige en la prueba nueva un XPath inicial que interpretaba `wire:submit` como un namespace XML: ahora usa el nombre literal del atributo. No se cambia producto para resolver ese error de QA.

## Adaptación autorizada de pruebas históricas

La regresión intermedia de originales terminó con **1,294 pruebas, 8,500 aserciones y cinco fallos**, todos «200 esperado / 302 recibido» en `/`. Se preparó [la propuesta](test-proposal.md), se probaron copias aisladas y el usuario autorizó los cinco ajustes. Los originales mantienen todos sus controles sobre `/login` y añaden la redirección. La regresión completa posterior pasó con 8,554 aserciones. No se deshabilitaron casos ni se redujeron aserciones.

## Navegadores, estados y evidencia

Chrome **158.0.8127.108** y Edge **158.0.4370.61**. Siete resoluciones: 1920×1080, 1440×900, 1366×768, 1024×768, 768×1024, 390×844 y 360×800. Claro, oscuro y automático; texto normal y ampliado. Matriz ampliada con errores y mensajes extensos en laptop y móvil. Hay **40 capturas comparables**, 20 por fase, con las mismas condiciones de referencia; resumen completo en los JSON de cada carpeta.

Se comprueban overflow global/local, privacidad, campos protegidos/vacíos, etiquetas/autocomplete, POST/CSRF, errores escapados, botón visible sin scroll inicial en escritorio, diálogo dentro del viewport, tarjetas y selección accesible, modo automático y restauración del foco. La primera matriz inicial tuvo 31 lecturas prematuras de foco entre 840 comprobaciones; al esperar el evento nativo close, las 840 pasaron. No se alteró producto ni se retiraron comprobaciones para ello.

Las 33 comprobaciones nativas adicionales verifican teclado en tarjetas, aplicación inmediata, valores existentes, ausencia de envíos del login al usar preferencias, Escape/foco, conservación de credenciales dentro del formulario sin atributos value adicionales, ausencia de credenciales en almacenamiento, Enter con un único POST y los mismos tres campos, persistencia, Restablecer sin limpiar otra clave, viewport reducido de 360×360 y acciones del diálogo accesibles.

El POST nativo usa datos sintéticos dentro del proceso y se intercepta con respuesta 204 antes del servidor. Solo se archiva un resultado booleano de coincidencia de método, endpoint, nombres y valores; no se guardan el cuerpo ni credenciales. No se afirma que esa prueba haya iniciado una sesión real. En cambio, contextos anónimos separados de ambos navegadores visitaron la raíz real en `8080` y llegaron a `/login` sin bucles, con formulario protegido y sin datos privados.

## Mediciones y tooling

Chrome, 1366×768, claro, texto normal, sin errores: barra pública **69 → 64 px**; altura del formulario **226 → 246 px**; borde inferior del botón **504.5 → 616.28 px** dentro de los 768 px disponibles. No se afirma reducción de altura del formulario: mejora su anchura, distribución y jerarquía. La matriz también confirmó botón visible en escritorio con texto ampliado.

Herramientas privadas de QA, con conexiones SQL deshabilitadas para capturas y Playwright ya disponible, sin dependencias instaladas:

```powershell
.\scripts\local.cmd php .tools/login-export.php before
.\scripts\local.cmd php .tools/login-export.php after
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' .tools/login-browser.cjs before
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' .tools/login-browser.cjs after
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' .tools/login-native.cjs
```

`.tools` es tooling privado de este entorno. No es requisito de hosting ni etapa de build distribuida. Los snapshots Blade, pruebas PHPUnit y evidencias quedan en el repositorio; el tooling privado de captura requiere este entorno local.

## Límites y pendientes complementarios

No se ejecutaron toda Integration ni suites financieras/de concurrencia, sin cambios en esos módulos. La matriz visual usa Blade estático; el SQL de autenticación y las visitas anónimas reales complementan esa evidencia. No se usaron credenciales operativas ni se realizaron ventas/cobros reales.

No se probó un gestor de contraseñas externo, un lector de pantalla ni un teclado virtual físico. Se conservan autocomplete, Enter y pegado; el viewport corto simula disponibilidad de espacio, no certifica un dispositivo real. Tampoco se realizó auditoría exhaustiva de contraste o WCAG 2.2 AA, ni despliegues Azure/cPanel. Se mantienen como verificaciones complementarias y no se declara certificación de accesibilidad. La aprobación visual del usuario sigue pendiente de su revisión.
