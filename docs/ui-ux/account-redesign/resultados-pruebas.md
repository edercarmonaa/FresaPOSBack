# Pruebas y evidencia de cuenta

9 de diciembre de 2026. Comandos PowerShell desde la raíz del repositorio. No se ejecutaron suites SQL simultáneas. La integración utiliza exclusivamente `sqlsrv_testing`, con salvaguarda `_test`; las capturas se renderizan sin conexiones de base de datos.

| Verificación | Línea base | Posterior |
|---|---|---|
| Feature + Architecture | 1,045 pruebas, 5,808 aserciones, aprobado | **1,165 pruebas, 6,434 aserciones, aprobado**, 03:27.934, después de la adaptación autorizada. |
| Pruebas nuevas | No existían | **120 pruebas, 626 aserciones, aprobadas**. La ejecución intermedia anterior incluía los primeros 119 casos; el caso adicional de asociación/foco se verificó después. |
| SQL seguridad | **65 pruebas, 579 aserciones**, aprobado, 03:29.233 | **65 pruebas, 579 aserciones**, aprobado, 02:04.288. |
| Pint | Aprobado | Aprobado. |
| Larastan | Sin errores | Sin errores. |
| Navegador | 360 comprobaciones, 24 fallos visuales preexistentes del encabezado | Matriz final: **2,116 comprobaciones aprobadas**, sin errores JavaScript. |
| Interacción nativa | No se ejecutó como prueba independiente inicial | **14 comprobaciones aprobadas**, ambos navegadores. |
| Salud local | Sin modificaciones de servidor | GET `/up`: **200**. |
| Limpieza SQL | Base de pruebas independiente | `{"database":"fresapos_test","remaining_user_tables":0}`. |

Las diferencias de duración reflejan condiciones de ejecución distintas; no prueban mejoras de rendimiento del sistema.

## Comandos ejecutados

```powershell
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit --testsuite Feature,Architecture
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/AuthPresentationTest.php
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit tests/Feature/AccountCenterPresentationTest.php
.\scripts\local.cmd php vendor/laravel/pint/builds/pint --test
.\scripts\local.cmd php vendor/phpstan/phpstan/phpstan analyse --memory-limit=512M
.\scripts\local.cmd --% php vendor/phpunit/phpunit/phpunit --testsuite Integration --filter "AuthenticationTest|AdvancedSecurityTest|UserSecurityTest"
```

El filtro SQL incluye también `AdminBootstrapAuthenticationTest`: 65 casos en total. Se conservan intactas estas pruebas. Cubren contraseñas, PIN, bloqueo, terminal, cambio de empleado, sesiones, permisos, CSRF, auditoría, revocación y errores seguros.

QA local con recursos ya disponibles:

```powershell
.\scripts\local.cmd php .tools/account-redesign-export.php before
.\scripts\local.cmd php .tools/account-redesign-export.php after
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' .tools/account-redesign-browser.cjs before
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' .tools/account-redesign-browser.cjs after
& 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' .tools/account-redesign-native.cjs
```

Las herramientas privadas `.tools` no son dependencias del producto. Las fixtures y referencias de prueba quedan en `tests/Fixtures/AccountRedesign`; las capturas y resultados seguros están en `evidencias/`. No se copian volcados de aserciones que puedan contener marcadores CSRF de pruebas.

## Fallos encontrados y correcciones

La referencia mostró 24 superposiciones del encabezado, corregidas con alcance limitado a estas vistas. La primera matriz posterior ejecutó 2,092 comprobaciones: 42 fallaron por desbordamiento de página móvil y 12 por el mismo desbordamiento al probar la tabla. El texto accesible absoluto de las fechas no tenía ancestro posicionado y extendía el ancho a 667 px en una ventana de 390 px. Tras anclarlo a `time`, el ancho volvió a 390 px. La repetición de 2,092 comprobaciones pasó; la matriz final amplió a 2,116 al incluir foco nativo en errores y también pasó.

La primera ejecución aislada de `AuthPresentationTest` presentó dos fallos por los cuatro destinos locales nuevos. El usuario autorizó la adaptación delimitada en [test-proposal.md](test-proposal.md): únicamente una importación y la comparación de contratos. Al aplicar el extractor se detectó también una diferencia de la referencia UI04: encabezados de columna implícitos frente a `scope="col"` explícito. El helper nuevo normaliza solo ese caso; la prueba histórica de accesibilidad permanece intacta. La ejecución aislada final pasó: **4 pruebas, 25 aserciones**. Se conservan los controles funcionales y se comparan adicionalmente textos de botones y filas.

La suite web completa intermedia confirmó solamente esos dos fallos, con 1,164 casos y 6,420 aserciones. Tras la autorización, la suite completa final pasó con **1,165 pruebas y 6,434 aserciones** (código de salida 0). Incluye los 120 casos nuevos y conserva todos los formularios, métodos, endpoints, CSRF, atributos `wire:*`, campos, patrones, confirmaciones, permisos y valores de tabla; verifica también ausencia de secretos repoblados y UTC con microsegundos. Registro: [final-phpunit.log](https://github.com/edercarmonaa/FresaPOSBack/blob/05502a26ed0a3fd9f1e8a7bab45d04229af864cf/docs/ui-ux/account-redesign/evidencias/pruebas/final-phpunit.log). Pint volvió a pasar y Larastan volvió a terminar sin errores después del ajuste; no se repitieron SQL ni la matriz visual porque no cambió código de producto desde sus ejecuciones aprobadas.

## Matriz visual y límites

Chrome 158.0.8127.108 y Edge 158.0.4370.61; resoluciones 1920×1080, 1440×900, 1366×768, 1024×768, 768×1024 y 390×844. Temas claro, oscuro y automático. Estados: normal, vacío, errores, éxito, contenido extenso, 50 sesiones y otro usuario autorizado; variantes de permisos. No se deducen estados no proporcionados por el servidor.

Las verificaciones incluyen desbordamiento, campos protegidos y vacíos, etiquetas, contenido escapado, formularios independientes, permisos de terminal y consulta, teclado para desplegables, UTC íntegro, acciones únicamente en sesiones activas, ordenamiento existente, contraste de textos seleccionados y tema automático. Los errores reciben foco nativo y mantienen abiertos los formularios pertinentes sin repoblar credenciales.

Las 14 comprobaciones nativas verifican navegación/expansión sin solicitudes HTTP, PIN protegido con cero inicial, aislamiento entre formularios, ausencia de valores sensibles en atributos/almacenamiento, Enter con POST al endpoint original y CSRF, y ausencia de éxito fabricado. Se usan valores sintéticos dentro del proceso; la solicitud se intercepta con respuesta 204 antes de llegar al servidor, sin ejecutar autenticación ni guardar valores en evidencia.

No se revocaron sesiones reales ni se utilizaron credenciales operativas. El navegador usa HTML estático de Laravel; la suite SQL aporta las solicitudes HTTP/Livewire reales. Quedan como verificaciones complementarias una sesión operativa autenticada completa, lector de pantalla y auditoría integral WCAG 2.2 AA. No se certifica accesibilidad ni se ejecutan despliegues Azure/cPanel.

## Comparación medida

Mismo contenido ficticio, Chrome, tema claro, 1366×768; píxeles CSS. Se mide `main`, no rendimiento.

| Vista | Altura antes → después | Tabla antes → después |
|---|---|---|
| Cuenta | 2,153 → 1,396 | 1,692 → 991.31 |
| Contraseña | 696 → 696 | No aplica |

La cuenta reduce su altura en 757 px en esta muestra. No se afirma reducción de altura de contraseña: la mejora es jerarquía, anchura, ayuda y distinción de acciones. Los registros y sus fechas permanecen disponibles, con desplazamiento localizado cuando corresponde.

Datos ficticios originales antes/después idénticos, SHA-256: `C67AB273A6E9FC5F5E56D624E5FC84CEB30B362B6F3A4F25612D0721B7AA24F8`.
