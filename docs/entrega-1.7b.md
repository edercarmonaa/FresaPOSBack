# Entrega 1.7b — preparación de v1.0.0

**ETAPA 1.7b: ACEPTADA LOCALMENTE — LISTA PARA VALIDACIÓN EN AZURE.**

La aceptación se basa en una regresión completa y verificaciones dirigidas después de corregir dos fallos. No hay una ejecución completa posterior al último ajuste. Azure, GitHub Actions y Cloudflare siguen pendientes de validación real. [Procedimiento y fuentes](despliegue-azure.md).

## Cambios y diagnóstico

- VERSION contiene 1.0.0. README.md y CHANGELOG.md identifican v1.0.0 como prevista. No se creó etiqueta, commit, release ni push. Sin cambios en composer.lock, dependencias, módulos comerciales o interfaces.
- El requisito ~8.3.0 impide pasar directamente a PHP 8.4. El proyecto usa Blade, Livewire y recursos públicos ya compilados sin pipeline Vite. La instalación Linux de producción y las rutas de módulos funcionaron distinguiendo mayúsculas. No se añadió Docker.
- .env.production.example y deploy/azure/{nginx.conf,start.sh,check.php,open.sh} preparan HTTPS, origen protegido, cierre persistente, verificación de SQL y apertura controlada. Laravel Filesystem conserva datos en /home/fresapos/storage, separado del código. Sin evidencia de un flujo de logotipo que pueda validarse actualmente.
- deploy/azure/worker.mjs es una propuesta para integrar manualmente. bootstrap/app.php, config/azure.php y app/Http/SchedulerTick.php registran POST interno sin sesión, con HMAC por minuto, bloqueo, rechazo de repetidos y proceso limitado. Conserva la compactación y retención actuales.
- .github/workflows/deploy-azure.yml y deploy/azure/{package.sh,archive.py} separan construcción desde etiqueta autorizada y publicación OIDC. Cierre, confirmación de recuperación, migraciones, seeders y apertura requieren intervención desde el entorno autorizado. La casilla de mantenimiento es una declaración del operador, no una lectura remota.
- Se reutilizan migraciones, SecuritySeeder, comandos de caja y users:provision-admin interactivo. Cuatro roles y 44 permisos en el catálogo. Sin datos de desarrollo, contraseñas iniciales ni rollback destructivo.

## Validación del 24 de diciembre de 2026

La revisión final parte de `01f1162` en main. Entorno local Ubuntu 24.04, PHP 8.3.6, Composer 2.11.4, SQLSRV y PDO_SQLSRV 5.13.3 NTS, Microsoft ODBC Driver 18.7.1.1 y SQL Server 17.0.5075.4. El paquete de servidor instalado está marcado como preview. Este entorno es independiente de la validación anterior en Windows.

### Conexión y formato de fechas

La regresión anterior de 1.7b había registrado 697 errores sin conexión SQL. Se preparó `.env.testing` privado e ignorado por Git para `127.0.0.1:1433` con autenticación SQL. El preparador del proyecto creó únicamente `fresapos_test` y confirmó su nombre efectivo. Las protecciones de testing, la conexión separada y la comprobación previa a DDL permanecen activas.

En la primera selección con SQL, persistencia pasó y tres casos fallaron por SQLSTATE 22007 al cargar permisos. El servidor en español utilizaba día-mes-año. En esa sesión `TRY_CONVERT(datetime, '2026-12-24 10:15:00.000')` devolvió NULL. Se comprobó que el SET ejecutado mediante una sentencia preparada no persistía. El conector de `app/Database/SqlServerConnector.php`, registrado en AppServiceProvider, aplica `SET DATEFORMAT ymd` con PDO::exec al abrir cada conexión. La conversión devolvió la fecha esperada. Se conservan el idioma, el huso horario y los ajustes globales del servidor.

Pasaron las cuatro pruebas dirigidas de persistencia, sesión y CSRF, HTTPS y compactación financiera (39 aserciones). También pasaron tres casos de concurrencia con procesos independientes (79 aserciones). Estos recuentos son previos a la regresión y no se suman a ella.

### Regresión y resolución de interbloqueos

- Se ejecutó una sola regresión completa con `COMPOSER_PROCESS_TIMEOUT=0 composer test -- --colors=never --log-junit .tools/validation-17b/final.xml --log-events-text .tools/validation-17b/events.log`. Duró 37 min 1.624 s, con 495 MB. Se ejecutaron 2005 pruebas y 20020 aserciones. Pasaron 2003, fallaron dos, sin errores ni omisiones. Los 697 errores por falta de acceso a SQL ya no aparecieron.
- Fallaron los escenarios deadlock de SaleDiscountsConcurrencyTest y SaleReasonsConcurrencyTest. Se reprodujeron de forma aislada. El segundo proceso devolvía HTTP 500. Laravel reconocía SQLSTATE 40001 y el código nativo 1205, pero en el siguiente nivel de transacción recibía DeadlockException con código 0 y mensaje en español. Al intentar revertir a un punto de guardado que SQL Server ya había eliminado, el error 6401 ocultaba el original.
- `app/Database/SqlServerConcurrencyErrorDetector.php` reconoce la combinación 40001 y 1205 en la causa PDO de esas excepciones anidadas. Para el resto delega en el detector de Laravel. Se conservan los límites y controles de reintento idempotente. No se cambiaron las expectativas de las pruebas.
- Después del ajuste pasaron los siete casos de interbloqueo (131 aserciones) y las dos clases afectadas completas (25 pruebas, 484 aserciones). Ambos conjuntos se solapan. Los informes locales `final.xml`, `deadlocks.xml` y `affected.xml` en `.tools/validation-17b/` muestran un último resultado aprobado para las 2005 pruebas únicas y 20042 aserciones al sustituir por clase y nombre de caso. Este consolidado no representa una sola ejecución.
- Al terminar se comprobó que fresapos_test tenía cero tablas de usuario. Tras desconectar y volver a conectar se mantuvieron el formato ymd y el idioma español.

### Correcciones y resultados

Pint corrigió exclusivamente espacios tras comas en seis líneas de `tests/Integration/SaleCorrectionsConcurrencyTest.php`, `tests/Integration/SaleCorrectionsTest.php` y `tests/Fixtures/Finance/corrections-worker.php`. Se comprobó la equivalencia de los tokens PHP al excluir T_WHITESPACE antes de integrar ese cambio. No cambiaron las aserciones, consultas ni condiciones.

| Comprobación | Resultado de esta revisión |
|---|---|
| Composer | Pasaron lint, analyse (480 archivos), validate --strict y check-platform-reqs. La comprobación de plataforma no abre una conexión SQL |
| PHPUnit específico sin SQL | 23 pruebas y 142 aserciones aprobadas en AzureSchedulerTest, TestDatabaseGuardTest, LoginRedesignTest, ReportWorkspaceTest, GroupedNumberExportsTest y BootstrapTest. Incluye PDF y XLSX reales, limpieza y errores, validación de firma, replay, bloqueo ocupado y mantenimiento con ejecución de Artisan simulada |
| OpenAPI 3.1 | 74 operaciones y 683 respuestas verificadas en los 14 archivos de esta regresión. Cero errores y avisos. Se normalizaron métodos, parámetros de consulta y el nombre del marcador itemId. Se excluyó exclusivamente el caso negativo DELETE /sales/reasons/{id} con 405, operación inexistente. Informe local en .tools/validation-17b/api.json |
| Infraestructura | 3 pruebas Python aprobadas. YAML, Bash de los pasos y scripts, control de versión, exclusiones y detección de ZIP incompleto. Worker probado con fetch simulado, cookies, IP, HTTPS, redirección, exclusión de caché y manejo de errores. git diff --check correcto |
| Artefacto | Ensayo local del código actualizado con identidad de prueba y copia aislada de vendor, instalación sin desarrollo desde lock y sin red. ZIP de 17 MB extraído en otra ruta. Se verificó que el contenedor resolvía el conector y el detector de concurrencia corregidos. Pasaron config:cache, route:cache, view:cache y schedule:list. No se ejecutaron GitHub Actions, OIDC ni la publicación por etiqueta |
| Laravel en el ZIP | /up y /login devolvieron 200 desde el kernel. URL pública HTTPS, cookie de sesión Secure y HttpOnly y XSRF-TOKEN Secure. Lectura, escritura y eliminación de sondas en ambos discos externos al código. Se comprobó el archivo down persistente y la salida de mantenimiento en la copia aislada. Nginx se verificó en la revisión anterior, sin prueba remota |

## Scheduler horario en F1

`php artisan schedule:list` y `routes/console.php` muestran una sola tarea, `operations:compact`, con expresión `0 * * * *` y withoutOverlapping. El modo hourly mantiene todas sus oportunidades programadas, incluidos días sin ventas. **Ninguna tarea registrada se retrasa por el filtro.** No hay otra programación de notificaciones, seguridad o recuperación que requiera llamadas entre horas.

La compactación mantiene el límite de diez lotes de 50. Solo pone a NULL respuestas vencidas de operaciones completed o failed. Conserva las claves, referencias y pendientes. La prueba financiera de compactación pasó en SQL Server. Se mantienen HMAC, vigencia de un minuto, marca de replay y bloqueo de ejecución.

La simulación de 2880 eventos de dos días produjo 48 solicitudes firmadas en el minuto 00. Un arranque frío que cruce el minuto puede hacer perder una ejecución. Revisar los logs de compactación además del HTTP 204. Medir CPU y arranques en F1 con uno y dos usuarios. La reducción de solicitudes no predice el ahorro de CPU. Si se añaden tareas más frecuentes, revisar el filtro y el disparador.

## Integridad y reproducción en Ubuntu

No se accedió a la base operativa fresapos ni se ejecutaron migraciones operativas. No se modificaron .env, usuarios operativos, interfaces ni composer.lock. La comparación de 28 tablas de Windows pertenece a [1.6g.3](entrega-1.6g.3.md). No se trasladaron datos desde el servidor de Windows. No hubo cambios externos, commits, pushes, etiquetas ni despliegues.

En este equipo, `.tools/linux-php83/activate` activa PHP, Composer y el registro ODBC del proyecto en Bash. La carpeta es local e ignorada por Git. En otra instalación hacen falta las dependencias equivalentes. Antes de cualquier nueva validación, confirmar que el usuario está autorizado para la base exclusiva de pruebas y que ningún otro proceso la utiliza.

```bash
source .tools/linux-php83/activate
composer check-platform-reqs
php scripts/init-test-db.php
php artisan schedule:list
```

El preparador lee .env.testing y puede crear la base de pruebas si falta. La suite usa el script Composer con tiempo suficiente para la integración. No trasladar la confianza local del certificado a Azure.

## Primer despliegue pendiente de autorización

VERSION, CHANGELOG.md y README.md concuerdan con 1.0.0 y la etiqueta prevista v1.0.0. El workflow manual comprueba etiqueta aprobada, ascendencia en main y coincidencia de VERSION. No existe etiqueta local v1.0.0. Ver el [procedimiento](despliegue-azure.md).

1. El propietario debe habilitar el entorno production protegido, las reglas de ramas y etiquetas, la identidad OIDC y las variables de GitHub. Autorizar la etiqueta estable únicamente tras el cierre local.
2. Confirmar en Azure Linux F1 PHP 8.3, FPM, ODBC, arranque Nginx, ruta Kudu, permisos de /home y recuperación de Azure SQL. Configurar App Settings, APP_KEY fija, credenciales SQL y acceso cifrado. Mantener Managed Identity y Blob para una fase posterior.
3. Configurar DNS, Worker, secretos compartidos, exclusión de caché y Cron horario. Mantenerlo suspendido durante el cierre.
4. Con autorización, verificar mantenimiento, publicar desde Actions, migrar y aprovisionar desde App Service. Comprobar salud y dominio antes de habilitar operación y Cron. Validar sesiones, archivos tras reinicio, bloqueo concurrente y cuota de F1. Azure permanece sin validar.
