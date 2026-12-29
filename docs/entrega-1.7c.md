# Etapa 1.7c — primera publicación

**Despliegue inicial cerrado. FresaPOS v1.0.1 en producción.**

**ETAPA 1.7c: PENDIENTE** de aceptación operativa. [Guía de despliegue](despliegue-azure.md) · [Primer fin de semana](#primer-fin-de-semana-de-operación)

| Área | Evidencia al 29 de diciembre de 2026 |
|---|---|
| Publicación real | [Actions, OIDC y ZIP v1.0.1](#actualización-a-v101), [dominio, mantenimiento y origen](#reapertura-de-v101) |
| Azure SQL | [18 migraciones](#migraciones-de-producción), [roles, permisos y caja](#configuración-inicial-confirmada) |
| Aplicación | [Acceso y resumen](#reportes-tras-la-reapertura), [PDF y XLSX](#exportaciones-en-producción), [dos imágenes tras reinicio](#reinicio-de-app-service-con-v101) |
| Local y simulado | [Candidata y simulación del Worker](#candidata-local). Cron sigue desactivado en producción. |
| Pendiente | Auditoría de exportaciones, permisos y ciclo de venta, API autenticada, Scheduler y consumo de un turno real con una y dos personas. |

## Resumen de la publicación

Revisión del 24 al 29 de diciembre de 2026 según las consolas. Se publicó v1.0.0 en mantenimiento. El propietario creó y verificó el usuario SQL de Laravel antes del despliegue. Tras el error 40615 se añadió una octava regla individual al firewall SQL. La validación desde Laravel pasó tras el ajuste. Las 18 migraciones se completaron en el lote 1. Se creó el primer administrador. Las pruebas internas en producción pasaron. La apertura pública se confirmó. El propietario confirmó el primer acceso. Tras el fallo de Reportes en v1.0.0 se desplegó y reabrió v1.0.1. El resumen pasó por consola y el propietario confirmó su funcionamiento en una sesión web autenticada.

## Verificación remota previa al despliegue

Estas observaciones siguen el orden de las intervenciones. Los bloqueos y pendientes de esta sección corresponden a cada momento de preparación. Para el estado final consulta la tabla inicial.

- GitHub confirmó que [main](https://github.com/edercarmonaa/FresaPOSBack/commit/05502a26ed0a3fd9f1e8a7bab45d04229af864cf) contiene los ajustes de fechas e interbloqueos. El repositorio es público. El workflow manual Publicar Azure figura activo con cero ejecuciones. No hay entornos, etiquetas ni reglas de repositorio en los listados. La rama main figura sin protección.
- GitHub devolvió `use_default=true` y `use_immutable_subject=true`. Se corrigió en la [guía](despliegue-azure.md) el identificador de federación que se debe registrar en Entra. La credencial y los permisos de Azure no se han verificado.
- Una solicitud GET a /up en cada destino, sin credenciales y con validación de certificado, produjo los resultados siguientes. Los tiempos corresponden a respuestas 404. No miden el arranque ni la ejecución de Laravel.

| Destino | Respuesta | Primer byte | Total |
|---|---|---:|---:|
| fresapos.karedit.com.mx | HTTP/2 404, Cloudflare, CF-Cache-Status DYNAMIC | 794 ms | 795 ms |
| fresapos-hqd3fpgsgdgagmbm.westus3-01.azurewebsites.net | HTTP 404, Nginx 1.30.9 | 518 ms | 518 ms |

Cloudflare aparece delante del dominio público. La respuesta no identifica el destino del CNAME, el código del Worker, los secretos, el Cron ni las políticas de caché de sesiones. El 404 directo no demuestra el rechazo 403 previsto para el origen.

El propietario compartió el [código original del Worker](worker-original.mjs). Reenvía la solicitud al hostname correcto de Azure con redirección manual y X-Forwarded-Host. Carece de autenticación del origen, saneamiento de cabeceras de proxy, política explícita de caché privada y manejador scheduled. El Nginx preparado rechazaría las solicitudes normales sin X-Fresa-Origin. Se verificó localmente la sintaxis de la copia. La versión de deploy/azure pasó además pruebas simuladas de cookies múltiples, cabeceras de CSRF y autorización, bytes y metadatos de descargas PDF/XLSX y rechazo de host inesperado o configuración incompleta. En esa revisión inicial todavía no se había actualizado Cloudflare.

Las capturas de fresapos-proxy en Production muestran la ruta fresapos.karedit.com.mx/* en la zona karedit.com.mx, la URL pública de producción workers.dev habilitada y las vistas previas desactivadas. Trigger events indica que no se configuraron Cron Triggers, consumidores de colas ni eventos de correo. La captura de Runtime en Production muestra Compatibility date 2026-12-18, Compatibility flags vacío, Placement Default y Cache Disabled. La fecha permite cache: no-store por defecto. Falta comprobar las reglas de caché de la zona y las respuestas reales tras publicar.

La captura del propietario confirma PHP 8.3 seleccionado y el comando de inicio vacío. La primera consola mostraba dotnet y un volumen /home de 1 GB con 1023 MB disponibles. La segunda sesión del propietario en el contenedor web confirmó PHP CLI 8.3.38 NTS con OPcache, Nginx 1.30.9 y Microsoft ODBC 18 y 17 registrados. La versión satisface ~8.3.0. Están cargados sqlsrv, pdo_sqlsrv, GD, EXIF y todas las extensiones PHP requeridas por los paquetes de producción de composer.lock.

La consola web corre como root y dispone de /usr/bin/timeout, /usr/sbin/runuser y /usr/bin/curl. Los directorios /home, /home/site y /home/site/wwwroot muestran modo 0777 y propietario nobody:nogroup. No se cambiaron permisos. El listado no demuestra escritura con la identidad de PHP-FPM ni persistencia tras reiniciar.

El propietario confirmó PHP-FPM 8.3.38 con OPcache, usuario www-data y escucha en 9000. Nginx escucha en 8080 por IPv4 e IPv6 y pasa las solicitudes a 127.0.0.1:9000. Coinciden con deploy/azure/nginx.conf. PHP CLI confirmó proc_open disponible.

**Bloqueo de apertura**. En PHP CLI, GD indicó WebP Support = 0. Esto impide superar deploy/azure/check.php antes de las migraciones. GdImageProcessor genera WebP también para entradas JPEG y PNG. La salida de php-fpm -i también muestra JPEG y PNG sin anunciar WebP. El contenedor Debian 12 x86_64 dispone de libwebp.so.7. PHP-FPM indica API20230831,NTS. En CLI, php -n deja GD sin cargar y php --ini muestra docker-php-ext-gd.ini. GD se carga como extensión dinámica aunque use la biblioteca GD incluida.

El propietario confirmó php-config 8.3.38, phpize, gcc, make, autoconf, pkg-config, gd.so, /usr/src/php.tar.xz y /usr/src/php/ext/gd/config.m4. pkg-config detectó libwebp 1.2.4, libjpeg 2.1.5, libpng 1.6.39 y freetype2 24.3.18. El propietario compiló GD desde el archivo de fuentes de la imagen en /tmp/fresa-gd.VBaEBYtx/modules/gd.so. SHA-256 `3d92681e935cabfa041a7994b5a1071f5d65f891b488b2a1c8744e44ba71df2d`. Resultado 0. PHP CLI aislado codificó y leyó JPEG, PNG y WebP. php-fpm -n -d con el módulo temporal informó FreeType, JPEG, PNG y WebP habilitados. El servicio en ejecución sigue sin validar.

El propietario copió el módulo a /home/fresapos/runtime/php-8.3.38 con el nombre gd-<SHA-256>.so. sha256sum validó origen y destino. www-data superó test -r. No se activó el módulo. La prueba de escritura y persistencia de archivos de Laravel en storage sigue pendiente. El entorno local carece de acceso administrativo directo a Azure, Entra y Cloudflare.

El propietario confirmó la directiva `extension=gd.so`, compatible con el patrón de gd.sh. En la sesión observada, el proceso 1 es init_container., Nginx tiene PID 1921 y el maestro PHP-FPM tiene PID 1924 con padre 1913 y tres hijos. En /opt/startup/startup.sh la línea 6 evalúa PHP_ORIGIN, la 8 inicia Nginx y la 13 ejecuta php-fpm. El comando personalizado aún está vacío. El listado posterior muestra la copia de 436 KiB en /home con permisos 0777 y propietario nobody:nogroup. No hubo reinicio controlado para probar persistencia.

En el ensayo del 26 de diciembre a las 00:22 según la consola del contenedor, el propietario copió el módulo desde /home a un directorio temporal, comprobó el SHA-256 y usó PHP_INI_SCAN_DIR en una subshell con los demás INI de la plataforma. CLI informó gd, sqlsrv, pdo_sqlsrv, zip, exif y mbstring disponibles y WebP=1. PHP-FPM informó GD, JPEG, PNG y WebP habilitados. php-fpm -t validó /usr/local/etc/php-fpm.conf. La prueba no cambió el servicio ni abrió una conexión a Azure SQL.

El propietario verificó en Cloud Shell que fresapos está Running en Linux, West US 3, HTTPS Only habilitado, plan F1 de una instancia en West US 3, PHP|8.3 y Always On deshabilitado. La consulta de nombres de App Settings no mostró entradas. No se consultaron valores en el chat. Con autorización, el propietario ejecutó la configuración en Cloud Shell y confirmó 32 variables añadidas y 32 verificadas por lectura posterior. ORIGIN_SECRET y SCHEDULER_SECRET se reservaron para la revisión de Cloudflare. La comprobación posterior en PHP CLI se detalla abajo. Running corresponde al recurso de Azure y no acredita la salud de Laravel.

Azure SQL informó Paused, GeneralPurpose y westus3. El inicio de la ventana de restauración indicado por Azure fue 2026-12-19 00:27:31.377489 UTC, con retención a corto plazo de 7 días. Es una consulta de metadatos. No se restauró ni se reanudó la base. Una consulta posterior informó Online, useFreeLimit=true, freeLimitExhaustionBehavior=AutoPause y autoPauseDelay=60 minutos. La última muestra devuelta de free_amount_remaining fue 62 881 vCore-segundos (mínimo horario, 2026-12-25 23:29 UTC). No se determinó la causa de la pausa anterior ni se midió el tiempo efectivo de inactividad. Online no demuestra la conexión desde Laravel.

El propietario confirmó 0,5 a 2 vCores, acceso público habilitado, TLS mínimo 1.2 y una única regla de servidor, la excepción general de Azure (0.0.0.0). Admite intentos desde otras suscripciones de Azure y sigue exigiendo autenticación. El cambio posterior de firewall se detalla abajo.

Estimación sin carga adicional. A 0,5 vCore constantes, 62 881 vCore-segundos equivalen a 34 h 56 min de base activa y 100 000 a 55 h 33 min. Son límites teóricos, no horas de venta garantizadas. Influyen CPU, memoria y tiempo hasta la pausa. Con la base activa durante 24 horas al mínimo se consumirían 43 200 vCore-segundos.

Cloud Shell contó siete direcciones de salida distintas de App Service. El servidor mostró master y una sola base de usuario, ambas Online. El inventario no descarta otros clientes. Tras autorizar el cambio, el propietario ejecutó el alta en Cloud Shell. El bloque confirmó la creación de siete reglas individuales, verificó sus rangos y conservó inicialmente la excepción general.

El propietario probó desde SSH de App Service la conexión PDO_SQLSRV con el administrador, Encrypt=yes y TrustServerCertificate=no. Resultado en free-sql-db-0527496: VIEW DEFINITION=1, ALTER ANY USER=1, cero objetos de usuario visibles en sys.objects y cero coincidencias de fresapos_app en sys.database_principals. No se ejecutaron migraciones.

Tras autorización, el propietario confirmó el alta de fresapos_app en la base de destino y la concesión de permisos. Desde SSH abrió una segunda conexión PDO_SQLSRV cifrada con la nueva identidad. La consulta verificó SELECT, INSERT, UPDATE y DELETE sobre dbo y la ausencia de ALTER sobre dbo, CREATE TABLE, ALTER ANY USER y CONTROL en la base. Se comprobaron permisos efectivos sin ejecutar operaciones comerciales. Falta validar la conexión desde Laravel tras publicar.

Tras guardar los ajustes, la nueva sesión SSH mostró inicio del PID 1 el 26 de diciembre de 2026 a las 01:05:54 (hora de la consola). PHP CLI 8.3.38 como www-data leyó la copia persistente de GD y comprobó su SHA-256. Pasaron las comprobaciones de las variables principales y del formato de APP_KEY. PDO_SQLSRV tomó las credenciales del entorno y verificó el destino y la identidad fresapos_app con cifrado y validación del certificado. La excepción general del firewall todavía estaba activa. La prueba no cargó el módulo alternativo en PHP-FPM.

El propietario confirmó el uso exclusivo del servidor y autorizó retirar la excepción general. Cloud Shell guardó respaldo-sql-foq51so6.json en el directorio personal del propietario y confirmó la retirada y la coincidencia de las siete reglas individuales con las salidas de App Service. Tras la retirada, el propietario confirmó que una conexión PDO_SQLSRV nueva desde App Service como www-data verificó el cifrado, la base y la identidad fresapos_app. La prueba cubre la salida utilizada por esa sesión. No demuestra tráfico por cada IP ni la expiración de toda la caché de reglas.

CompactOperations inicia una transacción y SqlOperationStore::compact ejecuta un UPDATE incluso si ninguna fila cumple el filtro. La ejecución cada hora podría impedir la pausa o reanudar SQL sin usuarios. Se conserva el horario acordado. Antes de mantener el Cron en operación continua, medir el consumo real y la pausa en una ventana autorizada sin ventas.

GitHub confirmó de nuevo el repositorio público, la rama predeterminada main y los identificadores del propietario y del repositorio usados en la guía OIDC. El archivo .github/workflows/deploy-azure.yml de main coincide con el local (blob 937fded765968326c4840abfa9d5933acb8a593c). La consulta workflow_dispatch para el commit 05502a26ed0a3fd9f1e8a7bab45d04229af864cf devolvió cero ejecuciones. Posteriormente se publicó la limpieza del repositorio en main (b900027). La API de GitHub confirmó el entorno production, con edercarmonaa como revisor obligatorio, autoaprobación permitida, sin omisión administrativa y una sola regla de despliegue de tipo branch para main. La consulta de OIDC confirmó use_default=true y use_immutable_subject=true. Esta restricción de despliegue es independiente de la protección de la rama. El propietario autorizó crear FresaPOS-GitHub-Deploy, la federación para production y el rol Website Contributor limitado a fresapos. El propietario confirmó en Cloud Shell el registro de la aplicación, la creación de la identidad de servicio, la verificación de la credencial federada para production y la asignación de Website Contributor con alcance en fresapos. El propietario confirmó que registró las cinco variables de production. La consulta pública de variables devolvió HTTP 401. No se han comprobado sus valores ni el intercambio de tokens desde GitHub Actions.

El 26 de diciembre GitHub confirmó main protegida por [proteger-main](https://github.com/edercarmonaa/FresaPOSBack/rules/30532752). La consulta de reglas efectivas devolvió deletion y non_fast_forward. La API confirmó [proteger-versiones](https://github.com/edercarmonaa/FresaPOSBack/rules/30532788) activa para refs/tags/v*, sin exclusiones, con restricciones de eliminación y actualización. La regla permite crear etiquetas. La lista de excepciones por actor no es visible en la consulta pública. En esa revisión aún no había etiquetas publicadas y main apuntaba a b900027.

Tras la autorización, el propietario confirmó en Cloud Shell la verificación de ORIGIN_SECRET y SCHEDULER_SECRET en App Service y un total de 34 ajustes. El propietario confirmó también el registro de ambos secretos en fresapos-proxy, entorno Production. No se leyeron los valores de Cloudflare. La coincidencia de los secretos se comprobará con la validación del proxy contra Nginx protegido y la ejecución firmada del Scheduler.

## Candidata local

- La prueba de la guía con el gd.so local cargado mediante php -n en Ubuntu codificó y decodificó JPEG, PNG y WebP en memoria con código 0. Este binario no se ha seleccionado para Azure.
- VERSION, README y CHANGELOG corresponden a 1.0.0. La candidata inicial fue `05502a26ed0a3fd9f1e8a7bab45d04229af864cf`. La etiqueta prevista es `v1.0.0`. Los cambios de esta revisión en docs no forman parte del ZIP.
- Ensayo con git archive de la candidata, vendor aislado, instalación de producción desde lock sin red, identificador de ensayo y validación del ZIP. Tamaño aproximado 17 MB. SHA-256 local `c61fcccc2f86839722b69288b6f895ea5f129155d122e003c96468ac43672da0`. El workflow debe generar y verificar el suyo al publicar. No usar el ZIP de ensayo como versión etiquetada.
- Al descomprimir en otra ruta pasaron las cachés de configuración, rutas y vistas. El kernel local devolvió 200 en /up y /login. Se resolvieron el conector SQL y el detector de interbloqueos. Los dos archivos y deploy/azure/check.php pasaron la comprobación de sintaxis PHP. Pasaron las tres pruebas de infraestructura, YAML y la sintaxis de los scripts Bash. El control automático de ejecución rechazó repetir en bloque las verificaciones generales de Composer, Pint y Larastan. Sus resultados anteriores pertenecen a 1.7b.
- Worker con fetch simulado. Las verificaciones de cabeceras, cookies, HTTPS, firma, error y modo horario pasaron. Los 2880 minutos del ensayo generan 48 solicitudes simuladas. Laravel solo registra operations:compact a minuto 00 de cada hora. El ensayo simuló días completos. No se activó ese horario en producción.
- Regresión limpia autorizada sobre fresapos_test en Ubuntu. Una ejecución de `composer test` terminó con código 0 en 39 min 2.556 s y 495 MB. Pasaron las 2005 pruebas con 20042 aserciones, cero errores, fallos y omisiones. Incluye los dos escenarios de interbloqueo que fallaron en la ejecución original de 1.7b. SQL Server confirmó cero tablas de usuario al terminar.
- OpenAPI 3.1 verificó 74 operaciones y 683 respuestas nuevas de 14 archivos con cero errores y advertencias. Se normalizaron métodos, consultas y el marcador de artículo. Se apartó exclusivamente la prueba negativa de DELETE /sales/reasons/{id} con 405, método inexistente. Evidencia privada en `.tools/validation-17c-dBwdcb/final.xml` y `.tools/validation-17c-dBwdcb/api.json`. No publicar trazas ni muestras de prueba.

### Ajuste local posterior al ensayo del ZIP

start.sh llama a gd.sh y archive.py exige su inclusión. Pasaron tres pruebas de infraestructura. En una simulación temporal con las directivas extension=gd y extension=gd.so, GD local, rutas y versión adaptadas, FPM y cambio de usuario simulados, se comprobó el rechazo de un archivo ausente o alterado, la restauración del INI al fallar la comprobación CLI o php-fpm -t y la activación correcta. La regresión y el ZIP anteriores corresponden al commit previo a este ajuste. El ajuste se integró en 3750f62. El ensayo posterior incluye estos cambios.

## Comprobaciones del 29 de diciembre

El propietario confirmó la publicación del Worker y la desactivación de la URL workers.dev. Se hizo un GET por destino sin credenciales ni seguimiento de redirecciones. Los cuatro certificados pasaron la validación TLS.

| Destino | HTTP | Observación |
|---|---:|---|
| Dominio público /up | 404 | Cloudflare DYNAMIC y Cache-Control private, no-store |
| Dominio público /internal/scheduler | 403 | Cuerpo vacío. No se invocó la tarea firmada |
| URL de producción workers.dev /up | 404 | Compatible con la desactivación comunicada |
| Origen Azure /up | 404 | Nginx aún no devuelve el 403 esperado tras el arranque protegido |

El 403 público del Scheduler no verifica los secretos ni los disparadores. Falta comprobar el acceso al origen con el nuevo Nginx y validar Laravel en Azure.

GitHub confirmó main en `7e6c0c5bd3b92e4dce3e55f7b948deffefc44e89` y ausencia de la etiqueta v1.0.0. Desde ese commit se ensayó git archive y se instaló vendor de producción desde el lock en un directorio aislado. La caché local estaba incompleta y se descargaron dependencias. Pasaron composer validate --strict, los requisitos de plataforma, las rutas, la validación de archive.py y la sintaxis de Bash. ZIP de ensayo de 17 498 832 bytes con gd.sh y SHA-256 `fc83f4a00a546eb7540ee6bf437b0880aa6da399e8cbc2e3f82dcfd40d9c2c28`. Una extracción independiente generó las cachés de configuración, rutas y vistas. Con clave efímera, sesiones y caché en memoria, el kernel local respondió 200 en /up y /login. No se ejecutaron migraciones ni se publicó este ZIP. La regresión de 2005 pruebas corresponde a la candidata inicial.

### Etiqueta publicada

El propietario autorizó la creación y publicación de [v1.0.0](https://github.com/edercarmonaa/FresaPOSBack/tree/v1.0.0). Tras el envío desde VS Code, git ls-remote confirmó el objeto de etiqueta anotada 74e1bcd32fdabcbb4fd3bd3f34ba138a3249bba0 y el commit 7e6c0c5bd3b92e4dce3e55f7b948deffefc44e89, idénticos a los locales. La rama main remota apuntaba al mismo commit. El propietario confirmó el registro de AZURE_APPROVED_TAG=v1.0.0 como variable de repositorio. El job build comprobará la coincidencia al ejecutarse. El workflow requiere ejecución manual.

### Comprobación previa a la primera publicación

Cloud Shell confirmó Online, useFreeLimit=true, AutoPause, retención de 7 días y comienzo de la ventana de restauración en 2026-12-22 07:21:04.147967 UTC. No se ejecutó una restauración. La llamada az webapp exec --mode execute devolvió accepted sin salida del proceso. El primer control interactivo devolvió «Revisar montaje» al comprobar conjuntamente /home/fresapos y /home/site. No identifica cuál falló ni demuestra pérdida del volumen. La causa del aviso quedó sin determinar.

El 29 de diciembre de 2026 el propietario confirmó por SSH que estaba en el contenedor de fresapos como root, con PID 1 init_container. y ejecutables de PHP, PHP-FPM y Nginx disponibles. El montaje CIFS de /home tenía 1.0G de capacidad, 1.8M usados y 1023M libres. Se verificaron /home/site, /home/site/wwwroot y /home/fresapos/runtime. El indicador /home/fresapos/enabled estaba ausente y el destino /home/site/fresa estaba libre (ausente o vacío). Queda por comprobar la respuesta HTTP 503 tras configurar el arranque de Nginx.

### Compilación de v1.0.0

El 29 de diciembre de 2026 se completó el trabajo build de la [ejecución 52473245888](https://github.com/edercarmonaa/FresaPOSBack/actions/runs/52473245888) desde main. Se descargó el artefacto release y se verificaron ambos SHA-256.

- Artefacto 18124037580 de GitHub, SHA-256 `c208758788b7e935a024497ba5f33fdaac5892dc927670789f2415f7015bdcda`.
- release.zip de 17 498 807 bytes, SHA-256 `80ddd4224a1e681dcf5eda46bf4505f5577e15af5bb828d7ca16d4f4e1880785`, coincide con release.sha256.
- RELEASE contiene `v1.0.0 7e6c0c5bd3b92e4dce3e55f7b948deffefc44e89`. La prueba de integridad del ZIP pasó y se confirmó deploy/azure/start.sh.

Tras la aprobación de production, [publish](https://github.com/edercarmonaa/FresaPOSBack/actions/runs/52473245888/job/162330084181) verificó release.sha256 y completó la autenticación en Azure. El 29 de diciembre de 2026 a las 07:35:14 UTC Azure confirmó el arranque de App Service y la publicación del ZIP. La ejecución terminó con éxito.

El propietario verificó por SSH en fresapos que /home/site/fresa contiene RELEASE con la etiqueta y el commit aprobados, VERSION 1.0.0, artisan, vendor/autoload.php, public/index.php y los tres archivos start.sh, gd.sh y nginx.conf de deploy/azure. El indicador de apertura seguía ausente. En /home quedaban 950M disponibles y wwwroot contenía hostingstart.html e index.php. Se conservan ambos archivos.

Cloud Shell confirmó el comando guardado `bash /home/site/fresa/deploy/azure/start.sh && exec php-fpm -F`, PHP|8.3 y AlwaysOn desactivado. Tras el cambio, GET /up por HTTPS devolvió 503 en fresapos.karedit.com.mx y 403 en el origen directo de Azure.

En SSH, nginx -t pasó y se observó un maestro PHP-FPM con dos trabajadores. Los tres procesos tenían cargado el mismo gd.so de fresa-gd en el contenedor. PHP-FPM informó soporte GD, JPEG, PNG y WebP. PHP CLI confirmó WebP.

### Bloqueo de la conexión tras el arranque

Laravel 13.42.0 arrancó por consola como www-data. La prueba de conexión devolvió SQLSTATE 42000 y código nativo 40615. Se identificó la IPv4 rechazada. La base y el usuario configurados coinciden con los previstos. El propietario comprobó en Cloud Shell que las siete reglas cubren todas las salidas actuales. La IP rechazada figura entre las 25 salidas posibles, fuera de las siete actuales y sin cobertura en el firewall. La causa de la discrepancia sigue sin confirmarse. Con autorización del propietario se agregó una regla individual para la dirección rechazada. Cloud Shell confirmó ocho reglas en total, una coincidencia exacta para esa IP y ninguna excepción general de Azure. Tras el ajuste, el propietario ejecutó deploy/azure/check.php como www-data en App Service y obtuvo «Configuración, discos y SQL correctos.». La prueba confirmó la configuración de Laravel, la escritura, lectura y eliminación de archivos temporales en ambos discos y el nombre de la base conectada. No identifica la IP usada en esa conexión.

### Verificación previa a migraciones

El propietario ejecutó la consulta de solo lectura en Azure SQL desde App Service. La base free-sql-db-0527496 devolvió EngineEdition=5, VIEW DEFINITION=1, CREATE TABLE=1 y ALTER sobre dbo=1. Con esa visibilidad, sys.objects mostró cero objetos con is_ms_shipped=0. Se identificaron 18 archivos de migración en v1.0.0. La consulta no modificó el esquema.

### Migraciones de producción

El propietario autorizó y ejecutó las migraciones de v1.0.0 por SSH. El bloque verificó los 18 archivos, el cierre, el destino, los permisos y la ausencia de objetos antes de migrar. La salida de migrate:status mostró las 18 migraciones como Ran en el lote 1. La comparación final con el registro de migraciones confirmó 18 de 18. No repetir el bloque de primera instalación.

### Configuración inicial confirmada

El propietario confirmó la identidad fresapos_app y la base de destino antes de ejecutar la configuración inicial. La transacción se confirmó con 4 roles y 44 permisos distintos. Se verificaron las asignaciones de admin (44), supervisor (18), cashier (13) y waiter (6), la caja principal activa y los métodos de pago cash, card, transfer y other. Al terminar había cero sesiones de caja y cero usuarios. No repetir la inicialización.

### Alta del primer administrador

El propietario confirmó en la consola privada que users:provision-admin completó el alta y solicitó cambiar la contraseña al iniciar sesión. No repetir el alta. El cambio de contraseña debe comprobarse con un nuevo inicio de sesión.

### Validación interna con cachés

El propietario confirmó que el bloque de preparación de las cachés de configuración, rutas y vistas terminó como www-data. La validación posterior de configuración, discos y SQL fue satisfactoria. El kernel HTTP de Laravel respondió 200 en /up y /login y se encontró el texto esperado en la pantalla de acceso. Al finalizar seguía ausente /home/fresapos/enabled. Estas pruebas internas no pasaron por Cloudflare ni validaron una sesión autenticada.

### Primer intento de apertura

El propietario autorizó la apertura. La comprobación pública de open.sh devolvió curl (22) HTTP 403. La salida no distingue entre /up y /login. Desde fuera de Azure, ambas rutas públicas devolvieron HTTP 503 tras el intento y el origen directo devolvió HTTP 403 en /up. El propietario confirmó por SSH que enabled estaba ausente y failed presente. Desde el contenedor, tanto /up como /login devolvieron HTTP 403 con cf-mitigated: challenge. Cloudflare presentó un desafío al cliente de consola. La regla concreta que lo activó no está identificada. El intento inicial terminó en mantenimiento.

### Apertura supervisada y comprobación externa

El propietario confirmó la apertura supervisada de v1.0.0. El 29 de diciembre de 2026, alrededor de las 08:07 UTC, se verificó por HTTPS desde fuera de Azure que /up devolvió 200 con Application up y /login devolvió 200 con Bienvenido, campo de contraseña y marcador CSRF. Las dos respuestas incluyeron Cache-Control private, no-store. En /login se observaron dos cookies Secure y SameSite=Lax, una con HttpOnly. El acceso directo al origen en /up y el GET público a /internal/scheduler devolvieron 403. No se probó una sesión autenticada ni la ejecución de Cron. El desafío de Cloudflare puede volver a afectar a open.sh desde Azure en futuras publicaciones.

### Incidencia de Reportes en v1.0.0

El resumen falló con SQLSTATE 42000 y error 3951 al consultar al usuario dentro de la transacción. La prueba de aislamiento con SELECT 1 había pasado sin leer tablas de la aplicación. En v1.0.0 el cambio a SNAPSHOT ocurría después de iniciar la transacción. La candidata local 1.0.1 establece el aislamiento antes de BEGIN mediante un lote directo.

La nueva prueba de orden falló antes del cambio y pasó después en ambos escenarios simulados. Pasaron 578 pruebas de funcionalidad de Reportes y 10 de integración en fresapos_test local, además de Pint y Larastan sobre el cambio. La base local tiene SNAPSHOT desactivado. Se comprobó con DBCC USEROPTIONS que el controlador conserva ambos niveles al iniciar la transacción, y posteriormente se verificó la lectura del resumen con SNAPSHOT en Azure.

### Actualización a v1.0.1

El propietario confirmó el mantenimiento. Las comprobaciones externas devolvieron 503 en /up y /login y 403 en el origen directo. En la [ejecución 52481414764](https://github.com/edercarmonaa/FresaPOSBack/actions/runs/52481414764), build completó correctamente desde main con el commit `6531c3b7eab0c2b3871da0081447a8f777019474`. Se verificaron la integridad del ZIP, RELEASE, VERSION y la coincidencia de ReadReportSnapshot.php, start.sh, open.sh y composer.lock con la etiqueta v1.0.1.

- Artefacto 18127289845, SHA-256 `bf9fe135f958909e402ba86c1b2a35ff48579eebdac0d7afb1a77559a677f2eb`.
- release.zip de 17 498 789 bytes, SHA-256 `16ad1e46078e4590dcd96649ebcc69413a9dcb460dc7af966a560ca05ce2fce5`, coincide con release.sha256.

Tras la aprobación de production, [publish](https://github.com/edercarmonaa/FresaPOSBack/actions/runs/52481414764/job/162357004003) verificó release.zip y Azure confirmó la publicación y el arranque el 29 de diciembre de 2026 a las 08:29:41 UTC. Desde fuera de Azure, /up y /login devolvieron 503 y el origen directo devolvió 403.

El propietario confirmó desde el contenedor que la configuración, los discos y SQL pasaron la validación. El resumen se ejecutó con SNAPSHOT sin el error 3951. Los filtros y la vista se generaron correctamente por consola.

### Reapertura de v1.0.1

El propietario confirmó la reapertura supervisada. Desde fuera de Azure, /up respondió 200 con Application up y /login respondió 200 con el formulario de acceso. Sin sesión, /reports respondió 302 con destino a https://fresapos.karedit.com.mx/login. Las tres respuestas incluyeron Cache-Control private, no-store. El GET público de /internal/scheduler y el acceso directo a /up en el origen devolvieron 403.

### Reportes tras la reapertura

El propietario confirmó el cierre de sesión y el reingreso y, tras la actualización, pudo ver el resumen financiero desde su sesión de administrador sin el error anterior. Se da por resuelta la incidencia 3951 en el resumen. Una petición HTTPS externa sin credenciales a GET /api/v1/reports/summary recibió 401, application/json y Cache-Control private, no-store en 1.313 s. Es una sola medición del rechazo de acceso anónimo. No mide la generación del reporte ni acredita el acceso con token.

### Exportaciones en producción

El propietario confirmó que pudo descargar y abrir el resumen en PDF y XLSX desde la sesión web de v1.0.1. La entrega se comprobó en el navegador. El propietario confirmó que pudo acceder a Actividad y auditoría desde Seguridad. Falta confirmar por separado los dos eventos de generación.

### Catálogo y almacenamiento antes del reinicio

El propietario confirmó que añadió una foto a un producto existente y siguió visible tras recargar el catálogo. En SSH, el directorio /home/fresapos/storage/app/public/catalog/products ocupaba 72K. El montaje CIFS de /home informó 1.0G de capacidad, 77M usados y 948M disponibles (8 % de uso). No se recibió el recuento de imágenes.

Huella de referencia del conjunto WebP, incluidos los nombres relativos, calculada desde el directorio de productos con find, sort -z y dos pasos de sha256sum: `be25dd2dc8895319cd5ee859426d28e1eeb864564e99095f2436d275d86522cb`.

### Reinicio de App Service con v1.0.1

El propietario informó Running en West US 3 después del reinicio autorizado. El 29 de diciembre de 2026 a las 18:47 UTC, desde fuera de Azure, /up devolvió 200 con Application up en 3.059 s, /login devolvió 200 con el formulario de acceso en 0.908 s y el origen directo devolvió 403 en 0.455 s. Son tiempos de peticiones individuales. No se midió la duración del reinicio ni un arranque en frío controlado.

Tras el reinicio, el propietario confirmó v1.0.1 en 6531c3b y soporte WebP en CLI y php-fpm -i. Se encontraron dos archivos WebP y la huella conjunta difirió de la referencia. El propietario confirmó que subió dos fotos y ambas siguieron visibles en el catálogo tras reiniciar. GD decodificó ambos WebP. La huella individual del archivo de 70 734 bytes coincidió con la referencia inicial. La diferencia conjunta se explica por la presencia del segundo archivo de 72 122 bytes. La persistencia visual quedó verificada para los dos archivos y la coincidencia exacta con la referencia para el primero.

### Saldo de Azure SQL y estimación para enero

La muestra de free_amount_remaining del 29 de diciembre de 2026 a las 17:56 UTC indicó 42 906 vCore-segundos disponibles de 100 000. El saldo bajó 19 975 desde el 25 de diciembre a las 23:29 UTC. Este intervalo incluye pruebas y despliegues. No se atribuye el consumo a ventas ni al Scheduler.

Cloud Shell informó autoPauseDelay=60, pero la [documentación de la oferta gratuita](https://learn.microsoft.com/en-us/azure/azure-sql/database/free-tier#limitations) indica 15 minutos fijos. En la comprobación posterior, Cloud Shell volvió a informar Online, useFreeLimit=true y autoPauseDelay=60. Esta muestra no establece cuánto tiempo estuvo la base sin sesiones ni actividad de usuario. La serie de consumo posterior permite estimar la pausa. Con 15 minutos de espera y 0,5 vCore constantes, tres turnos completos consumirían 22 950 vCore-segundos. Con el supuesto anterior de 60 minutos, un turno de cuatro horas más una hora de espera hasta la pausa supone 9 000 vCore-segundos. Tres turnos equivalen a 27 000. Enero de 2027 tiene 15 turnos en el calendario local. Incluso 14 turnos completos a ese ritmo sumarían 126 000. Es una proyección de actividad continua, no consumo medido. La [cuota de Azure SQL](https://learn.microsoft.com/en-us/azure/azure-sql/database/free-tier) se renueva al comenzar el siguiente mes natural. Con AutoPause al agotar el saldo, la base puede quedar inaccesible hasta la renovación.

### Sesiones de Azure SQL el 29 de diciembre de 2026

Azure Monitor registró un máximo de cero sesiones en los 12 intervalos de cinco minutos comprendidos entre las 17:45 UTC y las 18:45 UTC (fin excluido). Los intervalos de las 17:40, 18:45 y 18:50 UTC registraron un máximo de una sesión. La muestra Online posterior no determina si la base se pausó durante esa hora. En los intervalos de las 17:45, 17:50 y 17:55 UTC, app_cpu_billed sumó 565,468 vCore-segundos. El intervalo de las 18:00 registró cero y los ocho siguientes no tuvieron datos. A las 18:45 se registraron 163,221 vCore-segundos. Es compatible con una pausa tras unos 15 minutos sin sesiones. No se imputaron ceros a los intervalos sin datos.

Los intervalos completos de 203,514 a 204,197 vCore-segundos por cinco minutos equivalen a unos 0,68 vCore de cómputo facturable, que también puede depender de la memoria. La estimación de 0,5 vCore era optimista. A 0,68 constantes durante cuatro horas y cuarto por turno, 12 turnos consumirían 124 848 vCore-segundos. No se midió un turno completo. Mantener el Cron desactivado mientras se mide el uso real.

## Primer fin de semana de operación

**Horario confirmado** · viernes, sábado y domingo de 18:00 a 22:00, hora de Ciudad de México. Primer fin de semana previsto del 1 al 3 de enero de 2027. Si cambia el inicio, registra las fechas reales. Conserva F1 y Cron desactivado durante la medición inicial. No generes ventas ficticias en la base definitiva.

### Antes del primer turno

- [ ] En Seguridad → Actividad y auditoría, buscar las dos exportaciones por usuario y hora. Confirmar un evento `reports.export.generated` para PDF y otro para XLSX.
- [ ] Registrar la versión, el saldo SQL **del nuevo mes** y las cuotas en App Service → fresapos → Cuotas. Anotar el momento del reinicio de cada cuota. Los 42 906 vCore-segundos del 29 de diciembre eran una lectura de diciembre.
- [ ] Usar cuentas propias con permisos revisados y comprobar que solo se ven los módulos permitidos. Revisar que la bitácora y las capturas no contengan credenciales, cookies, tokens ni datos de clientes.
- [ ] Acordar cómo operar si Azure deja de responder. Ante un cobro incierto, verificar su estado y el ticket antes de cualquier reintento.

### Durante y después de cada turno

- [ ] Medir por separado el primer acceso tras inactividad y la primera operación que consulta SQL. Comprobar inicio, cierre de sesión y reingreso.
- [ ] En operaciones reales autorizadas verificar apertura de caja, catálogo, actualizaciones Livewire, mostrador y mesas si se usan, cobro, ticket, corte, conciliación y reporte. Contrastar totales y confirmar que no hay duplicados.
- [ ] Registrar el uso con una persona y con dos cuentas distintas cuando coincidan. Anotar tiempos de respuesta, errores y cualquier demora al cobrar o exportar.
- [ ] Revisar acceso de la API con token autorizado y permisos adecuados según el [contrato](api.md). El 401 anónimo ya observado solo acredita el rechazo. Reservar pruebas de revocación, CSRF y casos que alteren datos para una sesión de prueba autorizada.
- [ ] Anotar CPU diaria y máxima en cinco minutos, memoria y espacio en /home. Comparar con los [límites y umbrales de referencia](preparacion-azure.md#ensayo-de-fin-de-semana). Registrar saldo tras la pausa sin abrir el POS para consultarlo.

| Fecha local | Usuarios | Arranque / consulta SQL (s) | CPU día / pico 5 min (s) | Memoria / disco (MB) | Saldo SQL antes / después | Incidencias y conciliación |
|---|---:|---|---|---|---|---|
| Viernes | | | | | | |
| Sábado | | | | | | |
| Domingo | | | | | | |

### Medir sin abrir una sesión SQL

En **Cloud Shell Bash** consulta las métricas antes del viernes y tras la pausa de cada noche. La marca de tiempo está en UTC. Revisa el intervalo devuelto porque la última medición puede llegar con retraso.

```bash
(
  set -eu
  id=$(az sql db show -g fresapos -s fresapos -n free-sql-db-0527496 --query id -o tsv)
  test -n "$id"
  az sql db show --ids "$id" \
    --query '{Estado:status,Gratis:useFreeLimit,AlAgotar:freeLimitExhaustionBehavior}' -o json
  az monitor metrics list --resource "$id" --metric free_amount_remaining \
    --interval 1h --offset 7d --aggregation Minimum \
    --query 'value[0].timeseries[0].data[?minimum!=`null`] | [-1].{HoraUTC:timeStamp,Saldo:minimum}' -o json
  az monitor metrics list --resource "$id" --metric app_cpu_billed \
    --interval 5m --offset 6h --aggregation Total \
    --query 'value[0].timeseries[0].data[].{HoraUTC:timeStamp,Consumo:total}' -o table
  az monitor metrics list --resource "$id" --metric sessions_count \
    --interval 5m --offset 6h --aggregation Maximum \
    --query 'value[0].timeseries[0].data[].{HoraUTC:timeStamp,Sesiones:maximum}' -o table
)
```

Resta el saldo posterior al inicial dentro del mismo mes. Distingue los intervalos sin datos de los ceros. Si hay actividad ajena al turno, anótala. Divide el consumo observado entre los turnos medidos y multiplica por los turnos restantes. Compara con el saldo disponible. Si la proyección supera el saldo o se agota CPU en F1, acuerda un plan de continuidad antes del siguiente turno. No habilites facturación adicional automáticamente.

### Cómo cerrar la etapa

1. Completar la tabla y registrar las pruebas anteriores, incluidas las que necesiten un entorno aislado. Documentar cualquier diferencia y repetir la comprobación afectada tras corregirla.
2. Con saldo suficiente y autorización del propietario, efectuar una prueba supervisada del [Scheduler](preparacion-azure.md#frecuencia-del-scheduler) durante actividad real. Verificar firma, hora, respuesta 204, ejecución efectiva de `operations:compact` en los registros y ausencia de duplicados. Medir el consumo adicional y retirar el disparador de prueba. Una respuesta 204 por sí sola no acredita el resultado de la tarea.
3. Registrar responsable, hora UTC, versión, evidencia saneada y decisión sobre F1 y programación futura. Mantener pendiente la aceptación mientras falten pruebas de operación o del Scheduler.

Para actualizar o recuperar, seguir el [procedimiento de mantenimiento y recuperación](despliegue-azure.md#archivos-y-recuperación).
