# Entrega 1.7b — preparación de v1.0.0

**ETAPA 1.7b: BLOQUEADA.** Preparación local disponible. No autorizar producción con la regresión incompleta. [Procedimiento y fuentes](despliegue-azure.md).

## Cambios y diagnóstico

- VERSION contiene 1.0.0. README.md y CHANGELOG.md identifican v1.0.0 como prevista. No se creó etiqueta, commit, release ni push. Sin cambios en composer.lock, dependencias, módulos comerciales o interfaces.
- El requisito ~8.3.0 impide pasar directamente a PHP 8.4. El proyecto usa Blade, Livewire y recursos públicos ya compilados sin pipeline Vite. La instalación Linux de producción y las rutas de módulos funcionaron distinguiendo mayúsculas. No se añadió Docker.
- .env.production.example y deploy/azure/{nginx.conf,start.sh,check.php,open.sh} preparan HTTPS, origen protegido, cierre persistente, verificación de SQL y apertura controlada. Laravel Filesystem conserva datos en /home/fresapos/storage, separado del código. Sin evidencia de un flujo de logotipo que pueda validarse actualmente.
- deploy/azure/worker.mjs es una propuesta para integrar manualmente. bootstrap/app.php, config/azure.php y app/Http/SchedulerTick.php registran POST interno sin sesión, con HMAC por minuto, bloqueo, rechazo de repetidos y proceso limitado. Conserva la compactación y retención actuales.
- .github/workflows/deploy-azure.yml y deploy/azure/{package.sh,archive.py} separan construcción desde etiqueta autorizada y publicación OIDC. Cierre, confirmación de recuperación, migraciones, seeders y apertura requieren intervención desde el entorno autorizado. La casilla de mantenimiento es una declaración del operador, no una lectura remota.
- Se reutilizan migraciones, SecuritySeeder, comandos de caja y users:provision-admin interactivo. Cuatro roles y 44 permisos en el catálogo. Sin datos de desarrollo, contraseñas iniciales ni rollback destructivo.

## Validación del 24 de diciembre de 2026

Se partió de `1ef6384` en main, con el árbol limpio. La sesión disponible es Ubuntu 24.04. No tiene Windows, la instancia local `.\AUDITORIA`, autenticación integrada de ese equipo, PowerShell de Windows ni los ejecutables de `scripts/local.cmd`. Tampoco contiene `.env` o `.env.testing`. Se usaron herramientas temporales en /tmp, PHP 8.3.6, Composer 2.11.4 y SQLSRV y PDO_SQLSRV 5.13.3 NTS. Se respetaron los scripts Composer y las dependencias existentes.

### Bloqueo de integración

La regresión anterior de 1.7b registró 2005 pruebas, 1308 aprobadas, 8796 aserciones y 697 errores. Las 2001 pruebas y 20026 aserciones aprobadas de [1.6g.3](entrega-1.6g.3.md) corresponden a Windows. Ninguna de las dos ejecuciones acredita el cierre actual.

1. Se intentaron primero cuatro casos de integración sobre persistencia, sesión y CSRF, transporte HTTPS y compactación financiera. Con `TEST_DB_DATABASE=fresapos_test` y sin `TEST_DB_HOST`, el guardián detuvo los cuatro antes de SQL. Resultado de 4 errores y 0 aserciones.
2. Con el host `.\AUDITORIA` y la base indicados solo en el proceso de diagnóstico, `TestDatabaseGuard::assertConnected` devolvió SQLSTATE IMSSP por ausencia del controlador Microsoft ODBC. Las extensiones de PHP cargan, pero no se alcanzó la autenticación ni se confirmó DB_NAME(). Una instancia local de Windows no está disponible desde este sistema Linux.
3. Se verificó que la suite fuerza testing y sqlsrv_testing, retira la conexión operativa y exige comprobar el nombre efectivo antes de DDL. No se relajó ninguna protección. La única regresión final con `composer test` queda pendiente hasta que pasen las integraciones iniciales. Los 697 errores siguen sin cierre demostrado.

### Correcciones y resultados

Pint corrigió exclusivamente espacios tras comas en seis líneas de `tests/Integration/SaleCorrectionsConcurrencyTest.php`, `tests/Integration/SaleCorrectionsTest.php` y `tests/Fixtures/Finance/corrections-worker.php`. Coinciden los tokens PHP contra HEAD al excluir T_WHITESPACE. No cambiaron las aserciones, consultas ni condiciones.

| Comprobación | Resultado de esta revisión |
|---|---|
| Composer | Pasaron lint, analyse (478 archivos), validate --strict y check-platform-reqs. La comprobación de plataforma no abre una conexión SQL |
| PHPUnit específico sin SQL | 23 pruebas y 142 aserciones aprobadas en AzureSchedulerTest, TestDatabaseGuardTest, LoginRedesignTest, ReportWorkspaceTest, GroupedNumberExportsTest y BootstrapTest. Incluye PDF y XLSX reales, limpieza y errores, validación de firma, replay, bloqueo ocupado y mantenimiento con ejecución de Artisan simulada |
| OpenAPI 3.1 | 74 operaciones y 74 respuestas nuevas del kernel HTTP de pruebas, sin advertencias ni errores. Se obtuvieron 72 respuestas 401, una 422 y una 200. También pasaron por separado las 74 muestras históricas de UI-11. Los archivos de integración disponibles están vacíos. Faltan las respuestas autenticadas y el contraste con las 683 anteriores |
| Infraestructura | 3 pruebas Python aprobadas. YAML, Bash de los pasos y scripts, control de versión, exclusiones y detección de ZIP incompleto. Worker probado con fetch simulado, cookies, IP, HTTPS, redirección, exclusión de caché y manejo de errores. git diff --check correcto |
| Artefacto | Ensayo desde HEAD con identidad de prueba y copia aislada de vendor, instalación sin desarrollo desde lock y sin red. ZIP de 17 MB extraído en otra ruta. Pasaron config:cache, route:cache, view:cache y schedule:list. No se ejecutaron GitHub Actions, OIDC ni la publicación por etiqueta |
| Laravel en el ZIP | /up y /login devolvieron 200 desde el kernel. URL pública HTTPS, cookie de sesión Secure y HttpOnly y XSRF-TOKEN Secure. Lectura, escritura y eliminación de sondas en ambos discos externos al código. Se comprobó el archivo down persistente y la salida de mantenimiento en la copia aislada. Nginx se verificó en la revisión anterior, sin prueba remota |

## Scheduler horario en F1

`php artisan schedule:list` y `routes/console.php` muestran una sola tarea, `operations:compact`, con expresión `0 * * * *` y withoutOverlapping. El modo hourly mantiene todas sus oportunidades programadas, incluidos días sin ventas. **Ninguna tarea registrada se retrasa por el filtro.** No hay otra programación de notificaciones, seguridad o recuperación que requiera llamadas entre horas.

La compactación mantiene el límite de diez lotes de 50. Solo pone a NULL respuestas vencidas de operaciones completed o failed. Conserva las claves, referencias y pendientes. Se revisó el código, pero la prueba financiera con SQL sigue bloqueada. Se mantienen HMAC, vigencia de un minuto, marca de replay y bloqueo de ejecución.

La simulación de 2880 eventos de dos días produjo 48 solicitudes firmadas en el minuto 00. Un arranque frío que cruce el minuto puede hacer perder una ejecución. Revisar los logs de compactación además del HTTP 204. Medir CPU y arranques en F1 con uno y dos usuarios. La reducción de solicitudes no predice el ahorro de CPU. Si se añaden tareas más frecuentes, revisar el filtro y el disparador.

## Integridad y cierre local pendiente

No se accedió a fresapos ni se ejecutaron migraciones operativas. No se modificaron datos, credenciales, archivos de entorno, interfaces o composer.lock. No se cotejaron las 28 tablas en esta sesión. No hubo cambios externos, commits, pushes, etiquetas ni despliegues.

En el equipo Windows del proyecto, comprobar primero la instancia, PHP 8.3, los dos drivers PHP y Microsoft ODBC. Revisar que .env.testing apunte exclusivamente a la instancia y base indicadas, con usuario y contraseña de pruebas vacíos para autenticación integrada. Si ya existe, el preparador conserva ese archivo. Usar el parámetro de instancia explícito porque el valor predeterminado es SQLEXPRESS.

```powershell
$ErrorActionPreference = 'Stop'
Get-Service 'MSSQL$AUDITORIA'
.\scripts\local.cmd composer check-platform-reqs
if ($LASTEXITCODE -ne 0) { throw 'Revisar PHP y extensiones' }
.\scripts\setup-test-db.cmd -SqlInstance '.\AUDITORIA' -Database fresapos_test
if ($LASTEXITCODE -ne 0) { throw 'Revisar conexión de pruebas' }
.\scripts\local.cmd php vendor/phpunit/phpunit/phpunit --filter 'test_connection_and_schema_use_native|test_web_login_rotates_id_and_csrf_cookie|test_production_transport_rejects_http|test_compaction_preserves_financial_history' tests/Integration
if ($LASTEXITCODE -ne 0) { throw 'Detener antes de la regresión' }
.\scripts\local.cmd composer test -- --log-junit .tools/final-17b.xml --colors=never
if ($LASTEXITCODE -ne 0) { throw 'Revisar resultados de la única regresión' }
```

El preparador puede crear fresapos_test si falta. Validar las respuestas nuevas de esa ejecución mediante scripts/validate-openapi.py y conservar el recuento real. No aprobar con errores u omisiones.

## Primer despliegue después de la aceptación

VERSION, CHANGELOG.md y README.md concuerdan con 1.0.0 y la etiqueta prevista v1.0.0. El workflow manual comprueba etiqueta aprobada, ascendencia en main y coincidencia de VERSION. No existe etiqueta local v1.0.0. Ver el [procedimiento](despliegue-azure.md).

1. El propietario debe habilitar el entorno production protegido, las reglas de ramas y etiquetas, la identidad OIDC y las variables de GitHub. Autorizar la etiqueta estable únicamente tras el cierre local.
2. Confirmar en Azure Linux F1 PHP 8.3, FPM, ODBC, arranque Nginx, ruta Kudu, permisos de /home y recuperación de Azure SQL. Configurar App Settings, APP_KEY fija, credenciales SQL y acceso cifrado. Mantener Managed Identity y Blob para una fase posterior.
3. Configurar DNS, Worker, secretos compartidos, exclusión de caché y Cron horario. Mantenerlo suspendido durante el cierre.
4. Con autorización, verificar mantenimiento, publicar desde Actions, migrar y aprovisionar desde App Service. Comprobar salud y dominio antes de habilitar operación y Cron. Validar sesiones, archivos tras reinicio, bloqueo concurrente y cuota de F1. Azure permanece sin validar.
