# Etapa 1.7c — primera publicación

**ETAPA 1.7c: PENDIENTE.** Revisión del 24 al 26 de diciembre de 2026 según las consolas. El propietario agregó siete reglas al firewall SQL y retiró la excepción general. Creó y verificó el usuario SQL de Laravel. No hubo publicación, migraciones ni alta de usuarios de la aplicación. El sitio aún no tiene una comprobación de salud satisfactoria.

## Verificación remota

- GitHub confirmó que [main](https://github.com/edercarmonaa/FresaPOSBack/commit/05502a26ed0a3fd9f1e8a7bab45d04229af864cf) contiene los ajustes de fechas e interbloqueos. El repositorio es público. El workflow manual Publicar Azure figura activo con cero ejecuciones. No hay entornos, etiquetas ni reglas de repositorio en los listados. La rama main figura sin protección.
- GitHub devolvió `use_default=true` y `use_immutable_subject=true`. Se corrigió en la [guía](despliegue-azure.md) el identificador de federación que se debe registrar en Entra. La credencial y los permisos de Azure no se han verificado.
- Una solicitud GET a /up en cada destino, sin credenciales y con validación de certificado, produjo los resultados siguientes. Los tiempos corresponden a respuestas 404. No miden el arranque ni la ejecución de Laravel.

| Destino | Respuesta | Primer byte | Total |
|---|---|---:|---:|
| fresapos.karedit.com.mx | HTTP/2 404, Cloudflare, CF-Cache-Status DYNAMIC | 794 ms | 795 ms |
| fresapos-hqd3fpgsgdgagmbm.westus3-01.azurewebsites.net | HTTP 404, Nginx 1.30.9 | 518 ms | 518 ms |

Cloudflare aparece delante del dominio público. La respuesta no identifica el destino del CNAME, el código del Worker, los secretos, el Cron ni las políticas de caché de sesiones. El 404 directo no demuestra el rechazo 403 previsto para el origen.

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

GitHub confirmó de nuevo el repositorio público, la rama predeterminada main y los identificadores del propietario y del repositorio usados en la guía OIDC. El archivo .github/workflows/deploy-azure.yml de main coincide con el local (blob 937fded765968326c4840abfa9d5933acb8a593c). La consulta workflow_dispatch para el commit 05502a26ed0a3fd9f1e8a7bab45d04229af864cf devolvió cero ejecuciones. Pendiente de verificar la configuración de production y la federación real.

## Candidata local

- La prueba de la guía con el gd.so local cargado mediante php -n en Ubuntu codificó y decodificó JPEG, PNG y WebP en memoria con código 0. Este binario no se ha seleccionado para Azure.
- VERSION, README y CHANGELOG corresponden a 1.0.0. La candidata es `05502a26ed0a3fd9f1e8a7bab45d04229af864cf`. La etiqueta prevista es `v1.0.0`. Los cambios de esta revisión en docs no forman parte del ZIP.
- Ensayo con git archive de la candidata, vendor aislado, instalación de producción desde lock sin red, identificador de ensayo y validación del ZIP. Tamaño aproximado 17 MB. SHA-256 local `c61fcccc2f86839722b69288b6f895ea5f129155d122e003c96468ac43672da0`. El workflow debe generar y verificar el suyo al publicar. No usar el ZIP de ensayo como versión etiquetada.
- Al descomprimir en otra ruta pasaron las cachés de configuración, rutas y vistas. El kernel local devolvió 200 en /up y /login. Se resolvieron el conector SQL y el detector de interbloqueos. Los dos archivos y deploy/azure/check.php pasaron la comprobación de sintaxis PHP. Pasaron las tres pruebas de infraestructura, YAML y la sintaxis de los scripts Bash. El control automático de ejecución rechazó repetir en bloque las verificaciones generales de Composer, Pint y Larastan. Sus resultados anteriores pertenecen a 1.7b.
- Worker con fetch simulado. Las verificaciones de cabeceras, cookies, HTTPS, firma, error y modo horario pasaron. Los 2880 minutos del ensayo generan 48 solicitudes simuladas. Laravel solo registra operations:compact a minuto 00 de cada hora. Mantener ese horario todos los días.
- Regresión limpia autorizada sobre fresapos_test en Ubuntu. Una ejecución de `composer test` terminó con código 0 en 39 min 2.556 s y 495 MB. Pasaron las 2005 pruebas con 20042 aserciones, cero errores, fallos y omisiones. Incluye los dos escenarios de interbloqueo que fallaron en la ejecución original de 1.7b. SQL Server confirmó cero tablas de usuario al terminar.
- OpenAPI 3.1 verificó 74 operaciones y 683 respuestas nuevas de 14 archivos con cero errores y advertencias. Se normalizaron métodos, consultas y el marcador de artículo. Se apartó exclusivamente la prueba negativa de DELETE /sales/reasons/{id} con 405, método inexistente. Evidencia privada en `.tools/validation-17c-dBwdcb/final.xml` y `.tools/validation-17c-dBwdcb/api.json`. No publicar trazas ni muestras de prueba.

### Ajuste local posterior al ensayo del ZIP

start.sh llama a gd.sh y archive.py exige su inclusión. Pasaron tres pruebas de infraestructura. En una simulación temporal con las directivas extension=gd y extension=gd.so, GD local, rutas y versión adaptadas, FPM y cambio de usuario simulados, se comprobó el rechazo de un archivo ausente o alterado, la restauración del INI al fallar la comprobación CLI o php-fpm -t y la activación correcta. La regresión y el ZIP anteriores corresponden al commit previo a este ajuste. Falta generar el artefacto actualizado desde el nuevo commit autorizado.

## Pendientes por orden

1. Validar Laravel tras publicar. No enviar credenciales. Al configurar el arranque autorizado comprobar el orden del comando personalizado y PHP-FPM, WebP en el servicio y la persistencia tras reiniciar.
2. Con autorización, configurar las protecciones de GitHub, production, federación de Entra y variables. Revisar el Worker actual con el propietario antes de cualquier modificación. Preparar cierre persistente, conectividad SQL cifrada y recuperación.
3. Obtener autorización explícita antes de cada commit, push, etiqueta o ejecución de Actions. Publicar en cierre, verificar el destino, la visibilidad de metadatos y la ausencia de objetos de usuario antes de migrar. Ejecutar seeders y comprobar cuatro roles y 44 permisos. El propietario introduce la contraseña del primer administrador en la consola privada.
4. Validar salud, bloqueo de origen, sesiones, permisos, Livewire, catálogo, archivos tras reinicio, reportes, API, tickets, auditoría y Cron. Reservar cualquier escritura comercial para un entorno aislado autorizado o una aceptación real aprobada. No insertar datos sintéticos en Azure SQL.
5. Medir arranque en frío, tiempos de respuesta, uso de CPU y memoria, almacenamiento, uso simultáneo de una y dos personas y coste del Scheduler durante operación autorizada. Aún no se dispone de esas métricas. Mantener F1.

Para actualizar o recuperar, seguir el [procedimiento de mantenimiento y recuperación](despliegue-azure.md#archivos-y-recuperación).
