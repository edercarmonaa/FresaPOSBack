# UI-11: auditoría final

Alcance autorizado mediante «continua» después de la entrega UI-10. Solo se prevé modificar el índice vivo `docs/ui-ux/ESTADO.md`, que contiene marcadores de merge preexistentes. Se crean documentos y evidencias de cierre. No se modifican fuentes de aplicación, pruebas existentes, dependencias, configuraciones ni artefactos históricos. No se realizan commits, pushes o despliegues.

Estado inicial: repositorio limpio, HEAD `37a0487abec23f039b0335a127273d2dace7a4c8`, posterior al registrado en UI-10. [Copia del índice recibido](initial-status-document.md.txt). La línea base ejecutada es Feature/Architecture, Pint, Larastan, validación estricta de Composer y requisitos de plataforma. La regresión ampliada ejecuta PHPUnit completo con `memory_limit=1536M`, sin el timeout de Composer. SQL utiliza la conexión de pruebas existente y sus salvaguardas; no se migra la base operativa.

## Instrumentos

Desde PowerShell en la raíz, con herramientas ya disponibles:

```powershell
.\scripts\local.cmd php -S 127.0.0.1:8105 docs/ui-ux/qa/ui-11/router.php
```

Desde otra terminal:

```powershell
$nodeRuntime = 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe'
& $nodeRuntime docs/ui-ux/qa/ui-11/audit.cjs
& $nodeRuntime docs/ui-ux/qa/ui-11/keyboard.cjs
& $nodeRuntime docs/ui-ux/qa/ui-11/reflow.cjs
& $nodeRuntime docs/ui-ux/qa/ui-11/public-browser.cjs
& $nodeRuntime docs/ui-ux/qa/ui-11/visual-regression.cjs
.\scripts\local.cmd php -d memory_limit=1536M vendor/phpunit/phpunit/phpunit --log-junit .tools/ui11-full.xml
$LASTEXITCODE | Set-Content .tools/ui11-full.exit
.\scripts\local.cmd composer audit --locked --format=json
```

El servidor QA solo permite GET y lee las 119 referencias inmutables de UI-09; la fase `after` carga Tailwind local. No inicia Laravel ni SQL. Node/Playwright son herramientas locales de QA, sin requisito nuevo de hosting. Chrome y Edge son los navegadores instalados. La primera ejecución de la sonda se interrumpió por un BOM introducido al copiar el router con PowerShell: podía anteponer bytes a fuentes y hojas CSS. Se corrigió el router nuevo y se reinició el barrido; [progreso inicial conservado](initial-visual-progress.json). No se modificó la aplicación por ese incidente.

La trazabilidad parte de las pantallas del inventario UI-00 y enlaza las familias revisadas hasta UI-10. Todas las vistas Blade actuales figuran en [inventario](view-inventory.json). [Manifiestos históricos](historical-manifests.json), [rutas actuales](routes.json), [avisos de dependencias](security-advisories.json) y [matriz](traceability.csv).

La auditoría visual propia no equivale a una certificación WCAG o una sesión financiera autenticada de extremo a extremo. La aplicabilidad de los avisos Composer necesita revisión independiente; no se actualizan paquetes dentro de la modernización visual.

[Resultados de calidad](quality.json) · [Resumen de navegador](browser-summary.json) · [Integridad](source-integrity.json) · [Verificación final](delivery-check.json) · [Manifiesto](manifest.json) · [Rendimiento preservado](performance-provenance.json).

## E2E autenticado aislado

El coordinador `auth-run.ps1` requiere la suite completa terminada correctamente, rechaza un proceso PHPUnit activo y usa una base de pruebas vacía. Inicia el fixture de Auth, luego un servidor exclusivo en 8106 y dos navegadores con perfiles nuevos. Solo usa un administrador ficticio creado en `fresapos_test`; no utiliza credenciales del negocio. El router restringe las rutas disponibles y todas las conexiones SQL a la conexión independiente con salvaguarda.

El navegador realiza login Livewire, visita Mi cuenta, Administración y Cambio de contraseña en tres temas, y cierra sesión. No envía los formularios de cambio de contraseña/PIN, roles, ventas o caja. La sesión se guarda únicamente en `.tools/ui11-browser-sessions`. El coordinador detiene su servidor y activa la limpieza del fixture incluso si falla el navegador. Se conservan los resultados sanitizados de disponibilidad y limpieza, sin publicar sesiones ni HTML con CSRF.

Desde PowerShell, con la suite ya terminada y `.tools/ui11-full.exit` de esa ejecución igual a 0:

```powershell
.\docs\ui-ux\qa\ui-11\auth-run.ps1
```

No ejecutar este fixture simultáneamente con otras pruebas SQL. Reutiliza las tres migraciones existentes de Users/Auth/Audit solo en la base independiente y elimina únicamente esos esquemas creados por el fixture. No crea migraciones nuevas ni cambia `.env` o `.env.testing`.
