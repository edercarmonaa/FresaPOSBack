# FresaPOS en Azure Linux

Procedimiento para una instancia en West US 3. Ejecutar solo tras autorización. La publicación técnica y la apertura al público son pasos separados.

## Preparación

1. Revisar la [configuración PHP administrada](https://learn.microsoft.com/en-us/azure/app-service/configure-language-php?pivots=platform-linux). Confirmar Linux F1, HTTPS Only, inicio con `bash /home/site/fresa/deploy/azure/start.sh` y despliegue ZIP extraído, sin Run From Package ni compilación remota. Mantener vacío el sitio predeterminado wwwroot. Confirmar primero que Kudu acepta [target-path](https://learn.microsoft.com/en-us/cli/azure/webapp#az-webapp-deploy) fuera de wwwroot. Si cambia la ruta, detenerse. Verificar en SSH del contenedor web, no en el contenedor SCM, Nginx 8080, PHP-FPM 127.0.0.1:9000, usuario www-data y disponibilidad de runuser, timeout, curl y proc_open. Revisar la configuración sin imprimir secretos. Aceptar respuestas de calentamiento 403/503 durante cierre.
2. En Configuration usar [.env.production.example](../.env.production.example) como inventario de App Settings. Sustituir marcadores y valores vacíos. Generar APP_KEY una sola vez en consola privada con `php artisan key:generate --show` y custodiarla en Azure. Generar dos secretos distintos con `openssl rand -hex 32` para ORIGIN_SECRET y SCHEDULER_SECRET. No adjuntar secretos a tickets, Git ni al ZIP. Mantener UTC y America/Mexico_City. Renovar caché de configuración y reiniciar al rotar secretos.
3. Comprobar runtime antes de autorizar. El requisito real es PHP 8.3.x, incluso si el plan ofrece versiones superiores. Composer simula 8.3.36 para resolver. Verificar CLI y FPM por separado, sin publicar phpinfo. Consultar [drivers Microsoft](https://learn.microsoft.com/en-us/sql/connect/php/installation-tutorial-linux-mac) y usar binarios compatibles con la ABI. Exigir ODBC Driver 18 y conexión real. No asumir que vienen instalados.

```bash
az webapp list-runtimes --os linux -o tsv | grep 'PHP:8.3'
# SSH de App Service
php -v
php -m
php -r 'var_export(gd_info());'
odbcinst -q -d
df -h /home
```

4. Azure SQL existente. Usar FQDN del servidor, puerto 1433, usuario dedicado, cifrado yes y confianza en certificado no. Autorizar solo IP de salida necesarias de App Service. Probar desde allí con una consulta SELECT DB_NAME() usando los ajustes protegidos, antes de modificar producción. Conceder DDL solo durante migraciones y retirar después. No habilitar al runner ni importar fresapos. Managed Identity queda pendiente. Revisar retención, punto UTC restaurable y permiso para [restaurar a otra base](https://learn.microsoft.com/en-us/azure/azure-sql/database/recovery-using-backups?view=azuresql). Esperar primer punto si aún no existe.
5. GitHub. Proteger main, etiquetas v* contra creación no autorizada, modificación y borrado, y entorno production con aprobación y solo main. En Entra crear [credencial federada OIDC](https://docs.github.com/en/actions/how-tos/secure-your-work/security-harden-deployments/oidc-in-azure) para emisor https://token.actions.githubusercontent.com, audiencia api://AzureADTokenExchange y sujeto repo:OWNER/FresaPOSBack:environment:production. Limitar Website Contributor al recurso web, sin derechos SQL. Variables del entorno AZURE_CLIENT_ID, AZURE_TENANT_ID, AZURE_SUBSCRIPTION_ID, AZURE_RESOURCE_GROUP y AZURE_WEBAPP_NAME. Variable de repositorio AZURE_APPROVED_TAG con la etiqueta aprobada exacta. Revisar SHA antes de aprobar.

## Cloudflare

Integrar manualmente [worker.mjs](../deploy/azure/worker.mjs) en el Worker actual conservando bindings y rutas. CNAME proxied fresapos hacia fresapos-hqd3fpgsgdgagmbm.westus3-01.azurewebsites.net, ruta fresapos.karedit.com.mx/*, HTTPS obligatorio, Full (strict), bypass de caché para todo el dominio y purga inicial. Guardar los dos secretos como Worker Secrets. Deshabilitar workers.dev y evitar otras rutas que permitan inyectar CF-Connecting-IP. El Worker descarta cabeceras de proxy y cron del navegador. Nginx exige el secreto incluso en ficheros y fija host, HTTPS e IP antes de PHP. No activar trustProxies('*'). El origen sigue accesible por red. Evitar registrar cabeceras, tokens y cookies.

Activar [Cron Trigger](https://developers.cloudflare.com/workers/runtime-apis/handlers/scheduled/) `* * * * *` al abrir. POST vacío directo al origen, HMAC SHA-256 del método, ruta y comienzo del minuto UTC separados por LF. Solo se acepta el minuto actual. 204 indica terminación del proceso, 403 firma/tiempo/origen, 409 ocupado o repetido, 503 cierre o error. No reintentar a ciegas. Consultar también errores de tareas en stderr porque schedule:run puede terminar en cero tras un fallo. Límite 40 s, gracia 3 s y supervisor 48 s. Bloqueo 120 s y marca 180 s en caché de archivos. Verificar exclusión real del volumen, reloj y persistencia tras reinicio. No vaciar caché durante operación. Se conserva operations:compact horario, sin solapamiento y máximo 500 filas. Sin recuperación automática del minuto perdido.

[F1 Linux](https://azure.microsoft.com/en-us/pricing/details/app-service/linux/) comparte CPU, 60 minutos CPU/día, 1 GB RAM y 1 GB almacenamiento, sin Always On. Son 1440 invocaciones/día. A 0.25 s de CPU por invocación gastarían 6 minutos, a 2.5 s toda la cuota, sin tráfico comercial. Medir en Quotas y logs durante 24 h, incluyendo arranque frío, exportaciones y minuto 00. Alertar por fallos o minutos ausentes. Sin garantía de ejecución puntual en F1. Si falta margen o hay pérdidas, pasar a B1 con Always On y repetir mediciones. No añadir pings.

## Publicación y apertura

1. Revisar versión estable, pruebas, permisos, conectividad y recuperación. Suspender Cron y cerrar desde SSH antes de publicar. En primera instalación basta la ausencia de enabled. En actualizaciones comprobar 503 público y esperar a que finalicen peticiones y tareas.

```bash
set -e
mkdir -p /home/fresapos
if test -f /home/fresapos/enabled; then mv /home/fresapos/enabled /home/fresapos/previous; fi
cd /home/site/fresa
php artisan down
```

2. Ejecutar manualmente Publicar Azure desde main con etiqueta aprobada, por ejemplo v1.0.0 una vez creada. Confirmar cierre en la casilla y otra vez al aprobar production. El workflow verifica ascendencia, VERSION, lock, plataforma y ZIP. CSS, JS y fuentes ya están versionados. No hay package.json ni Vite. Conservar SHA, hash y ejecución. No iniciar otra publicación hasta cerrar la intervención.
3. En SSH del nuevo runtime confirmar RELEASE, sitio cerrado y destino SQL. Ante cualquier fallo detenerse. Nunca ejecutar migraciones desde GitHub.

```bash
set -e
cd /home/site/fresa
test ! -e /home/fresapos/enabled
cat RELEASE
php deploy/azure/check.php
php artisan down
php artisan migrate --force --no-interaction
php artisan migrate:status
php artisan schedule:list
```

4. Solo en la base nueva, aprovisionar cuatro roles y 44 permisos, caja y métodos. Usar la consola interactiva privada para el administrador. No pasar contraseña por argumentos. Cambiarla al primer acceso.

```bash
php artisan db:seed --class='Modules\Users\Database\Seeders\SecuritySeeder' --force
php artisan cash:provision
php artisan cash:payment-methods:provision
php artisan users:provision-admin
```

5. Revisar que no hay migraciones pendientes. Usar etiqueta y SHA completo aprobados en Actions. El script valida configuración, discos, SQL, cachés y salud interna antes de crear enabled. Si falla la comprobación pública intenta volver a cerrar.

```bash
bash deploy/azure/open.sh 'v1.0.0 SHA_COMPLETO'
```

6. Confirmar 403 en origen directo incluso con X-Forwarded-For falso. Verificar por dominio público login, cookies Secure/HttpOnly, rechazo CSRF inválido, IP de auditoría, revocación, Sanctum solo bearer, Livewire, redirecciones HTTPS, WebP, PDF y XLSX autenticados sin caché. Probar persistencia de imagen tras republicar. Activar Cron y verificar resultado real. Registrar UTC, versión, responsable y resultado en bitácora.

## Archivos y recuperación

Laravel resuelve LARAVEL_STORAGE_PATH fuera del ZIP. app/public contiene productos, app/private documentos privados y diarios. Solo se publica catalog/products/ULID.webp por alias. No se encontró almacenamiento de logotipo en esta revisión. Reservar el disco privado para originales y autorizar una ruta concreta cuando exista ese contrato. Respaldar ambos discos independientemente de SQL. Blob futuro mediante disco Filesystem, copia verificada y conservación de claves relativas. Separar sesiones, cachés, vistas y report-exports dentro de framework. [Dompdf](https://github.com/dompdf/dompdf/blob/master/src/Options.php) y [PhpSpreadsheet](https://phpspreadsheet.readthedocs.io/en/stable/topics/file-formats/) usan el espacio privado del informe con limpieza en finally. Revisar residuos tras terminaciones abruptas en mantenimiento sin trabajos activos. TMPDIR es efímero. Logs por stderr.

En fallo cerrar de inmediato moviendo enabled como en el paso 1, verificar 503 y suspender Cron. Conservar RELEASE, evento y diagnóstico saneado. No revertir SQL automáticamente. Restaurar a base nueva al punto UTC acordado, validar integridad y archivos, actualizar ajustes y cachés en cierre. Republicar versión previa solo si es compatible con el esquema. Repetir comprobaciones y apertura. No usar BACKUP DATABASE local.
