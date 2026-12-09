# Resultados reales y evidencias

9 de diciembre de 2026. PowerShell, comandos desde la raíz. No se ejecutaron suites SQL simultáneas. Las pruebas de integración usan exclusivamente `sqlsrv_testing` y su salvaguarda de base `_test`; ninguna captura usa datos operativos ni credenciales reales.

| Verificación | Antes | Después |
|---|---|---|
| Feature + Architecture | 1,165 pruebas / 6,434 aserciones; aprobado, 03:12.266 | **1,286 pruebas / 8,477 aserciones; aprobado**, 04:32.233 |
| Pruebas nuevas de equivalencia | No existían | **121 pruebas / 2,043 aserciones; aprobado** |
| Navegación/encabezado existentes | Incluidas en línea base | 18 pruebas / 165 aserciones; aprobado, sin cambiar su código |
| SQL seguridad | 65 pruebas / 579 aserciones; aprobado, 01:59.916 | Mismos 65 casos + cinco HTTP operativos: **70 pruebas / 659 aserciones; aprobado**, 03:49.374 |
| Pint | Aprobado | Aprobado |
| Larastan | Sin errores | Sin errores |
| Matriz de navegador | 432 comprobaciones, sin fallos/errores JS | **4,024 comprobaciones, sin fallos/errores JS** |
| Interacción nativa adicional | No ejecutada como suite separada | **51 comprobaciones aprobadas**, Chrome y Edge |
| Contenido de módulos | Referencia renderizada | **26 main idénticos por SHA-256**, antes/después |
| Salud local | Sin cambio de servidor | `http://127.0.0.1:8080/up`: **200** |
| Limpieza SQL | Base independiente | `fresapos_test`, **0 tablas de usuario** restantes |

Los tiempos no son una medición de rendimiento del producto. Las matrices de navegador anterior/posterior tienen diferente número de comprobaciones porque se añadieron verificaciones explícitas para la nueva organización; las resoluciones, contenidos comparables y temas se conservaron.

## Comandos ejecutados

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit --testsuite Feature,Architecture
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/ApplicationShellPresentationTest.php
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/HeaderAccountPresentationTest.php tests/Feature/LayoutNavigationTest.php tests/Feature/AccountNavigationPlacementTest.php
.\scripts\local.cmd php vendor/laravel/pint/builds/pint --test
.\scripts\local.cmd php vendor/phpstan/phpstan/phpstan analyse --memory-limit=512M
.\scripts\local.cmd --% php vendor/phpunit/phpunit/phpunit --testsuite Integration --filter "AuthenticationTest|AdvancedSecurityTest|UserSecurityTest"
.\scripts\local.cmd --% php vendor/phpunit/phpunit/phpunit --testsuite Integration --filter "AuthenticationTest|AdvancedSecurityTest|UserSecurityTest|PosPresentationHttpTest|PosFinancePresentationHttpTest|CashPresentationHttpTest|CatalogPresentationHttpTest|ReportAdministrationPresentationHttpTest"
git -c core.safecrlf=false diff --check
```

El filtro de seguridad incluye `AdminBootstrapAuthenticationTest`. Los cinco casos HTTP adicionales verifican acceso real y carga de recursos de POS/finanzas, caja, productos/categorías y nueve reportes más error. No equivalen a ejecutar toda la suite financiera ni a realizar cobros operativos. Las pruebas de autenticación y seguridad mantienen su código original y ejercitan solicitudes, sesiones, terminales, empleado, permisos, CSRF y revocaciones existentes.

Los 120 casos autenticados nuevos combinan los doce conjuntos de permisos existentes de `LayoutNavigationTest` con diez contextos de ruta; el caso 121 cubre invitado. Los nombres de escenarios describen conjuntos de permisos, no inventan asignaciones de roles en el producto. Se comparan enlaces/destinos/activo contra el shell congelado, nombre recibido escapado, POST de salida con CSRF, controles de apariencia, unicidad de IDs y semántica sin menús ARIA ficticios. Las conexiones SQL se deshabilitan para que un acceso nuevo a datos haga fallar estos renders.

## Evidencia de navegador

Chrome **158.0.8127.108** y Edge **158.0.4370.61**. Resoluciones 1920×1080, 1440×900, 1366×768, 1024×768, 768×1024 y 390×844; claro, oscuro y automático. Se renderizan layout y contenido Blade real, con fixtures en memoria. Las 26 páginas incluyen los nueve reportes, POS, caja, cuenta, contraseña, permisos aislados, invitado y nombre extenso. Las capturas comparables son 20 antes y 20 después; se revisaron visualmente escritorio, dos filas, móvil, POS y reporte oscuro.

La matriz comprueba overflow, flujo del contenido, grupos autorizados presentes, opciones accesibles, límites de submenú, Escape/foco, exclusión mutua, cierre fuera, preferencias nativas por encima del shell, estado automático y ausencia de IDs duplicados. La prueba nativa adicional verifica Tab/Enter/Escape, activo mientras se explora otro grupo, ausencia de navegación HTTP al abrir menús, persistencia tras recarga, clave y restablecimiento originales, densidad/texto/movimiento, sticky, GET nativo de Caja, táctil, fondo/cierre del panel, liberación del scroll, cambio de breakpoint y nombre largo escapado.

El cierre de sesión se envía mediante el formulario nativo y se **intercepta antes de llegar al servidor**, devolviendo 204: solo se registra que método/ruta/CSRF coinciden, sin guardar el cuerpo. No se afirma haber invalidado una sesión operativa con esa comprobación; la invalidación real queda cubierta por las pruebas SQL existentes. No se introducen credenciales, cookies ni tokens reales en evidencias.

Herramientas privadas locales reutilizan Playwright ya disponible, sin instalar dependencias ni crear una fase de build. Comandos de reproducción local en este entorno:

```powershell
.\scripts\local.cmd php .tools/shell-export.php before
.\scripts\local.cmd php .tools/shell-export.php after
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' .tools/shell-browser.cjs before
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' .tools/shell-browser.cjs after
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' .tools/shell-interaction.cjs
.\scripts\local.cmd php .tools/shell-content-check.php
```

`.tools` es tooling privado de QA de este espacio y no dependencia distribuida del producto. Las referencias Blade, pruebas PHPUnit y los resultados quedan dentro del repositorio; el tooling privado requiere este entorno local. No se requieren Node/Vite ni recursos externos en hosting.

## Medidas comparables

Misma fixture de navegación completa, Chrome, claro, texto normal, menú cerrado; píxeles CSS desde el inicio de la página hasta el contenido. Las medidas de otros contextos están en los JSON de cada fase.

| Resolución | Altura total antes | Después | Espacio vertical recuperado |
|---|---:|---:|---:|
| 1920×1080 | 133 | 69 | 64 |
| 1440×900 | 133 | 69 | 64 |
| 1366×768 | 133 | 69 | 64 |
| 1024×768 | 133 | 117 | 16 |
| 768×1024 | 72 | 69 | 3 |
| 390×844 | 125 | 69 | 56 |

## Intentos y correcciones de QA

La línea base no presentó fallos. El primer exportador de referencia no sustituyó el nombre real `<livewire:sales.pos />`; se corrigió exclusivamente el tooling tras bloquearse la consulta por conexiones deshabilitadas. El primer intento del navegador pulsó una zona del contenido ocupada precisamente por el submenú abierto; se eligió un punto realmente exterior para probar el cierre. La primera ejecución de las pruebas nuevas detectó que la fixture no inicializaba CSRF (null frente a atributo vacío); se fijó un marcador sintético explícito antes de ambos renders, conservando la comprobación del token.

La primera matriz posterior completa tuvo 47 fallos de sincronización del test de tema automático entre 4,024 comprobaciones, sin errores JS ni otros fallos. Se esperaba el cambio de media de forma inmediata; se corrigió el test para esperar el estado aplicado por el evento real. La repetición final pasó las 4,024 comprobaciones. No se modificó `theme.js`, ni se eliminaron aserciones para resolverlo.

## Límites

La matriz visual no hidrata Livewire ni realiza operaciones financieras. Los flujos HTTP/Livewire se validan mediante SQL independiente; los formularios y módulos permanecen intactos. No se ejecutaron toda la suite Integration, concurrencia financiera, impresión física, ni una jornada POS real. Esas verificaciones no se sustituyen por capturas estáticas.

No se ejecutó lector de pantalla real, medición automatizada exhaustiva de contraste ni auditoría completa WCAG 2.2 AA; son observaciones de accesibilidad pendientes. Se verifican teclado, foco, nombres, semántica y temas, sin certificar conformidad. Tampoco se verificaron Azure/cPanel ni despliegues, fuera de este encargo. La aprobación visual del usuario sigue siendo independiente del dictamen técnico.
