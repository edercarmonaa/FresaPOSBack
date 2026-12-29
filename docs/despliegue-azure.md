# FresaPOS en Azure Linux

Procedimiento para una instancia en West US 3. Ejecutar solo tras autorización. La publicación técnica y la apertura al público son pasos separados.

## 1. Comprobación de solo lectura

Si la consola anterior solo mostró dotnet, abrir Cloud Shell en Bash con Azure CLI 2.90.0 o posterior, en la suscripción del sitio. No crear almacenamiento de pago. Este [comando de Azure CLI](https://learn.microsoft.com/en-us/cli/azure/webapp#az-webapp-exec) selecciona explícitamente el contenedor principal. Una vez conectado, ejecutar el bloque de diagnóstico de PHP de abajo.

```bash
RG=$(az webapp list --query "[?defaultHostName=='fresapos-hqd3fpgsgdgagmbm.westus3-01.azurewebsites.net'].resourceGroup | [0]" -o tsv)
test -n "$RG" && az webapp exec -g "$RG" -n fresapos --mode shell --target app
```

En el portal, abrir App Service → fresapos → Herramientas de desarrollo → [SSH → Ir](https://learn.microsoft.com/en-us/azure/app-service/configure-linux-open-ssh-session). Usar el contenedor web, no SCM. Compartir únicamente los resultados técnicos. Nunca imprimir el entorno completo, phpinfo, nginx -T, cadenas de conexión ni claves.

```bash
php -v | head -1
php -r 'foreach (["sqlsrv","pdo_sqlsrv","gd","exif","zip","mbstring","dom","xmlreader","xmlwriter","fileinfo"] as $m) echo $m,"=",phpversion($m)?:"FALTA",PHP_EOL; echo "webp=",(int)function_exists("imagewebp")," proc_open=",(int)function_exists("proc_open"),PHP_EOL;'
odbcinst -q -d
nginx -v
php-fpm -v | head -1
php-fpm -tt 2>&1 | grep -E 'NOTICE:.*[[:space:]](listen|user) = '
grep -hE '^[[:space:]]*(listen|fastcgi_pass)[[:space:]]' /etc/nginx/sites-enabled/* 2>/dev/null
command -v timeout runuser curl
df -h /home
```

Si aparece `command not found`, comprobar el proceso y los binarios de la sesión. Si solo aparece Kudu o dotnet sin PHP ni Nginx, verificar la pila de la aplicación en Configuración y usar la terminal del contenedor web. No instalar paquetes en la consola administrativa.

```bash
cat /proc/1/comm
ps -eo comm | sort -u | grep -Ei 'php|nginx|kudu|dotnet|oryx|node'
command -v php php-fpm nginx
ls -d /usr/local/bin/php* /usr/local/sbin/php* /opt/php* /usr/sbin/nginx /opt/microsoft/msodbcsql* 2>/dev/null
find /opt/microsoft -name 'libmsodbcsql*.so*' 2>/dev/null
grep -hE '^[[:space:]]*(listen|fastcgi_pass|root)[[:space:]]' /etc/nginx/sites-enabled/* 2>/dev/null
php-fpm -m 2>/dev/null | grep -Ei 'sqlsrv|gd|exif|zip|mbstring|dom|xmlreader|xmlwriter|fileinfo'
for path in /home /home/site /home/site/fresa /home/fresapos; do
  if test -d "$path"; then stat -c '%n %U:%G %a' "$path"; fi
done
```

En Bash con Azure CLI autenticado en la suscripción correcta, localizar por hostname. No crear almacenamiento adicional para estas consultas. No enviar identificadores de suscripción ni valores de secretos.

```bash
set -eu
HOST=fresapos-hqd3fpgsgdgagmbm.westus3-01.azurewebsites.net
SITE=$(az webapp list --query "[?defaultHostName=='$HOST'].id | [0]" -o tsv)
test -n "$SITE"
APP=${SITE##*/}
RG=$(az webapp show --ids "$SITE" --query resourceGroup -o tsv)
PLAN=$(az webapp show --ids "$SITE" --query "appServicePlanId || serverFarmId" -o tsv)
az webapp show --ids "$SITE" --query '{state:state,region:location,linux:reserved,httpsOnly:httpsOnly,host:defaultHostName}'
az appservice plan show --ids "$PLAN" --query '{sku:sku.name,instances:sku.capacity,region:location}'
az webapp config show -g "$RG" -n "$APP" --query "{runtime:linuxFxVersion,alwaysOn:alwaysOn,startOK:appCommandLine=='bash /home/site/fresa/deploy/azure/start.sh'}"
az webapp config appsettings list -g "$RG" -n "$APP" --query '{cantidad:length(@),nombres:[].name}' -o json
```

Confirmar West US 3, Linux, una instancia F1, HTTPS Only y PHP|8.3. El lock exige PHP 8.3.x. Verificar CLI y FPM, [drivers Microsoft](https://learn.microsoft.com/en-us/sql/connect/php/installation-tutorial-linux-mac), ODBC 18 y WebP. El arranque espera Nginx 8080, FPM 127.0.0.1:9000 y www-data. Detenerse ante una discrepancia. [PHP administrado en App Service](https://learn.microsoft.com/en-us/azure/app-service/configure-language-php?pivots=platform-linux).

### Si GD indica WebP deshabilitado

Mantener el sitio cerrado. Comprobar por separado CLI y FPM en el contenedor web. Estos comandos filtran la salida para evitar exponer variables de entorno. No compartir la salida completa de php-fpm -i.

```bash
php --ri gd
php -n -r 'echo "GD integrado: ", (int) extension_loaded("gd"), PHP_EOL;'
php-fpm -i 2>/dev/null | grep -Ei '^(GD Support|GD Version|WebP Support|JPEG Support|PNG Support|PHP Extension Build|extension_dir) =>'
php --ini | grep -i gd
grep '^PRETTY_NAME=' /etc/os-release
uname -m
ldconfig -p 2>/dev/null | grep libwebp
```

Un GD disponible incluso con php -n está integrado en PHP. Si se carga por separado, identificar el módulo y su ABI antes de evaluar una versión compatible [compilada con WebP](https://www.php.net/manual/es/image.installation.php). No cargar GD dos veces. Antes de abrir, comprobar codificación y lectura WebP, JPEG y PNG en CLI y FPM y repetir la validación después de reiniciar.

Si GD es dinámico, comprobar en el contenedor web qué fuentes, herramientas y dependencias hay disponibles. Esta inspección no instala ni compila nada.

```bash
command -v phpize php-config gcc make autoconf pkg-config
php-config --version
ls -l /usr/src/php*.tar.* /usr/src/php/ext/gd/config.m4 "$(php -r 'echo ini_get("extension_dir");')/gd.so" 2>/dev/null
for lib in libwebp libjpeg libpng freetype2; do
  printf '%s ' "$lib"
  pkg-config --modversion "$lib" 2>/dev/null || echo 'sin confirmar'
done
```

Con las fuentes de la propia imagen y cuota disponible, el propietario puede realizar un ensayo único en /tmp mediante [phpize](https://www.php.net/manual/en/install.pecl.phpize.php). El límite de 90 segundos es de tiempo transcurrido. No garantiza disponibilidad de [cuota F1](https://learn.microsoft.com/en-us/azure/azure-resource-manager/management/azure-subscription-service-limits). No ejecutar al arrancar, instalar con make install ni modificar los INI. Si falla o expira, detenerse.

```bash
timeout -k 5s 90s bash -eu -o pipefail <<'GD'
work=$(mktemp -d /tmp/fresa-gd.XXXXXXXX)
cd "$work"
echo "Directorio $work"
exec 3>&2
trap 'if [ -f build.log ]; then tail -n 8 build.log >&3; fi' ERR
version=$(php-config --version)
test "$version" = "$(php -n -r 'echo PHP_VERSION;')"
tar -xJf /usr/src/php.tar.xz --strip-components=3 "php-$version/ext/gd"
{
  phpize
  CFLAGS="-O1 -g0" ./configure --with-php-config="$(command -v php-config)" --enable-gd --with-webp --with-jpeg --with-freetype
  make -j1
} >build.log 2>&1
trap - ERR
so="$work/modules/gd.so"
php -n -d "extension=$so" -r '
foreach (["imagejpeg","imagepng","imagewebp"] as $fn) {
    ob_start();
    $ok = $fn(imagecreatetruecolor(8,8));
    $data = ob_get_clean();
    if (!$ok || !$data || !imagecreatefromstring($data)) exit(1);
    echo $fn, " OK", PHP_EOL;
}'
php-fpm -n -d "extension=$so" -i | grep -E '^(WebP|PNG|JPEG|FreeType) Support =>' | tee soporte.txt
grep -q '^WebP Support => enabled' soporte.txt
sha256sum "$so"
GD
echo "Resultado=$?"
```

Para repetir solo la prueba CLI, usar la copia aislada con la ruta absoluta en GD_SO. El siguiente ensayo usa solo memoria y omite los INI habituales para ese proceso. Exigir código 0 y los tres resultados correctos.

```bash
php -n -d "extension=${GD_SO:?Indicar ruta del módulo}" -r '
if (!extension_loaded("gd") || !(gd_info()["FreeType Support"] ?? false)) exit(1);
$im = imagecreatetruecolor(8, 8);
foreach (["imagejpeg", "imagepng", "imagewebp"] as $encode) {
    if (!function_exists($encode)) exit(1);
    ob_start();
    $ok = $encode($im);
    $bytes = ob_get_clean();
    if (!$ok || !$bytes || !($copy = imagecreatefromstring($bytes))
        || imagesx($copy) !== 8 || imagesy($copy) !== 8) exit(1);
    echo $encode, " OK", PHP_EOL;
}'
```

Esta prueba no activa el módulo ni comprueba el proceso FPM en servicio. Mantener el control de WebP en deploy/azure/check.php.
### Conservar el módulo probado antes de reiniciar

Solo para la compilación registrada en la entrega 1.7c. Ejecutar en el mismo contenedor. La copia queda fuera del sitio público y del ZIP. Si el archivo temporal ya desapareció, revisar primero si existe una copia verificada. Detenerse si difiere el hash.

```bash
(
  set -e
  src=/tmp/fresa-gd.VBaEBYtx/modules/gd.so
  sha=3d92681e935cabfa041a7994b5a1071f5d65f891b488b2a1c8744e44ba71df2d
  dir=/home/fresapos/runtime/php-8.3.38
  dst="$dir/gd-$sha.so"
  echo "$sha  $src" | sha256sum -c -
  mkdir -p "$dir"
  cp -n "$src" "$dst"
  echo "$sha  $dst" | sha256sum -c -
  runuser -u www-data -- test -r "$dst"
  echo "Copia verificada y legible por www-data"
)
```

La copia no activa GD. Antes de cargar código desde el volumen compartido, copiarlo a un directorio local privado de root y comprobar allí el SHA-256 contra el valor fijado en el despliegue. Verificar versión y ABI. No reutilizar automáticamente tras cambios de imagen. Confirmar persistencia tras reiniciar.


El arranque local incluye deploy/azure/gd.sh. Prefiere el GD de plataforma si ya admite WebP. La alternativa comprueba PHP 8.3.38, arquitectura, directorio de extensiones y hash de la copia privada antes de probarla. Sustituye la directiva de GD en el INI efímero y restaura ese INI si falla la comprobación final. Esta verifica GD con WebP, JPEG y PNG, sqlsrv, pdo_sqlsrv, zip, exif y mbstring en CLI como www-data, el soporte WebP mediante php-fpm -i y la configuración con php-fpm -t. No modifica el gd.so original. Si se actualiza la plataforma y sigue faltando WebP, repetir el ensayo y revisar el nuevo hash antes de publicar. No omitir la validación.

En el script observado sin comando personalizado, Nginx arranca en la línea 8 y php-fpm en la 13. La línea 6 solo evalúa PHP_ORIGIN. El comando personalizado debe configurar GD antes de que se inicie el maestro. Seguir el [ejemplo de arranque de App Service](https://learn.microsoft.com/en-us/azure/app-service/configure-language-php?pivots=platform-linux#customize-startup) y verificar el script generado al configurar el sitio. Evitar lanzar manualmente otro servidor desde la sesión SSH.

Comprobar el orden de inicio antes de publicar. El [generador PHP de Oryx](https://github.com/microsoft/Oryx/blob/main/src/startupscriptgenerator/src/php/scriptgenerator.go) diferencia el comando previo y el comando que inicia el servidor. Verificar cómo los invoca la imagen. Si el comando personalizado sustituye al proceso final, garantizar el inicio de FPM en primer plano. Si la plataforma ya lo inicia después, evitar un segundo maestro. php-fpm -i comprueba un proceso nuevo. Si el maestro ya está activo antes del comando de inicio, el cambio de INI requiere una recarga controlada. Confirmar el módulo en el proceso que atiende solicitudes antes de abrir. Para recuperar, mantener el cierre y restaurar el arranque anterior en un contenedor nuevo con la configuración original.

## 2. Preparación tras autorización

- Usar [App Settings](../.env.production.example) y completar los marcadores en el portal. Generar APP_KEY una sola vez en consola privada y custodiarla en Azure. Generar dos valores independientes de 32 bytes aleatorios en hexadecimal para ORIGIN_SECRET y SCHEDULER_SECRET. Guardarlos solo en App Service y Worker Secrets. Conservar APP_ENV=production, APP_DEBUG=false, HTTPS público, UTC, America/Mexico_City y sesiones seguras cifradas. No configurar Run From Package ni compilación remota. Verificar que [Kudu acepta el destino del ZIP](https://learn.microsoft.com/en-us/cli/azure/webapp#az-webapp-deploy) en /home/site/fresa y que wwwroot permanece vacío. El arranque persistente será `bash /home/site/fresa/deploy/azure/start.sh`. No reiniciar con esa ruta antes de tener el script disponible.
- Azure SQL con FQDN del servidor, puerto 1433, usuario dedicado, cifrado yes y confianza en certificado no. Restringir firewall a las salidas necesarias de App Service. No habilitar al runner. Para comprobar [recuperación a otra base](https://learn.microsoft.com/en-us/azure/azure-sql/database/recovery-using-backups?view=azuresql), usar los nombres del recurso existente. Comprobar estado Online, punto UTC recuperable y retención antes de cualquier migración. Si no hay punto recuperable o no se dispone de permisos, detenerse.

```bash
read -r -p 'Grupo SQL: ' SQL_RG
read -r -p 'Servidor lógico sin sufijo DNS: ' SQL_SERVER
read -r -p 'Nombre exacto de la base: ' SQL_DB
az sql db show -g "$SQL_RG" -s "$SQL_SERVER" -n "$SQL_DB" --query '{estado:status,region:location,nivel:sku.tier,restaurableDesde:earliestRestoreDate}' -o json
az sql db str-policy show -g "$SQL_RG" -s "$SQL_SERVER" -n "$SQL_DB" --query '{retencionDias:retentionDays}' -o json
```

Si la base está en pausa, verificar la [oferta gratuita](https://learn.microsoft.com/en-us/azure/azure-sql/database/free-tier?view=azuresql) y el último intervalo disponible de la [métrica de saldo](https://learn.microsoft.com/en-us/azure/azure-monitor/reference/supported-metrics/microsoft-sql-servers-databases-metrics). Paused por sí solo no identifica la causa. Un resultado nulo indica falta de datos y no equivale a saldo cero. Revisar la fecha de la muestra. No habilitar excedentes de pago.

```bash
(
  set -e
  id=$(az sql db show -g "$SQL_RG" -s "$SQL_SERVER" -n "$SQL_DB" --query id -o tsv)
  az sql db show --ids "$id" --query '{estado:status,gratis:useFreeLimit,alAgotar:freeLimitExhaustionBehavior,pausaMin:autoPauseDelay}' -o json
  az monitor metrics list --resource "$id" --metric free_amount_remaining --interval 1h --offset 7d --aggregation Minimum --query 'value[0].timeseries[0].data[?minimum!=`null`] | [-1].{horaUTC:timeStamp,saldoVCoreSeg:minimum}' -o json
)
```

Para la capacidad mínima y el inventario inicial de red, consultar solo metadatos. El recuento no acredita que las reglas cubran las salidas actuales de App Service. No habilitar acceso general a servicios de Azure.

```bash
az sql db show -g "$SQL_RG" -s "$SQL_SERVER" -n "$SQL_DB" --query '{minVcores:minCapacity,maxVcores:sku.capacity}' -o json
az sql server show -g "$SQL_RG" -n "$SQL_SERVER" --query '{accesoPublico:publicNetworkAccess,tls:minimalTlsVersion}' -o json
az sql server firewall-rule list -g "$SQL_RG" -s "$SQL_SERVER" --query "{reglas:length(@),azureGeneral:length([?startIpAddress=='0.0.0.0' && endIpAddress=='0.0.0.0'])}" -o json
```

Si ya existe la [excepción general de Azure](https://learn.microsoft.com/en-us/azure/azure-sql/database/firewall-configure?view=azuresql), inventariar las [salidas actuales](https://learn.microsoft.com/en-us/azure/app-service/overview-inbound-outbound-ips) y el alcance del cambio sin publicar las direcciones. En Cloud Shell Bash para este entorno:

```bash
(
  set -euo pipefail
  ips=$(az webapp show -g fresapos -n fresapos --query outboundIpAddresses -o tsv)
  test -n "$ips" || { echo "Sin salidas identificadas"; exit 1; }
  printf 'IP actuales distintas: '
  printf '%s\n' "$ips" | tr ',' '\n' | sed '/^$/d' | sort -u | wc -l
  az sql db list -g fresapos -s fresapos --query '{basesUsuario:length([?name!=`"master"`]),destino:length([?name==`"free-sql-db-0527496"`])}' -o json
)
```

Las IP de salida pueden compartirse con otras aplicaciones. Mantener autenticación, permisos mínimos y cifrado. Verificar otros clientes del servidor, incluidas tareas administrativas. Con autorización, cubrir todas las IP actuales antes de retirar la excepción general. Verificar una conexión nueva tras la propagación y revisar las salidas si cambia la infraestructura. La prueba con la excepción todavía presente no demuestra que las reglas específicas sean suficientes.

#### Alta de las siete reglas individuales

Solo tras autorización del propietario, desde Cloud Shell Bash. El bloque vuelve a consultar el recurso, omite coincidencias, se detiene ante conflictos y no elimina reglas. Ante un fallo parcial revisar el inventario antes de reintentar. [Azure CLI para firewall SQL](https://learn.microsoft.com/en-us/cli/azure/sql/server/firewall-rule?view=azure-cli-latest).

```bash
(
  set -euo pipefail
  host=fresapos-hqd3fpgsgdgagmbm.westus3-01.azurewebsites.net
  [[ $(az webapp show -g fresapos -n fresapos --query defaultHostName -o tsv) == "$host" ]] || { echo "Revisar destino"; exit 1; }
  raw=$(az webapp show -g fresapos -n fresapos --query outboundIpAddresses -o tsv)
  mapfile -t ips < <(printf '%s\n' "$raw" | tr ',' '\n' | sort -u)
  [[ ${#ips[@]} == 7 ]] || { echo "Revisar salidas"; exit 1; }
  firewall() { az sql server firewall-rule "$@" -g fresapos -s fresapos; }
  inventario() { firewall list --query '[].[name,startIpAddress,endIpAddress]' -o tsv; }
  reglas=$(inventario)
  general=$(awk '$2=="0.0.0.0" && $3=="0.0.0.0"' <<< "$reglas")
  [[ -n $general ]] || { echo "Revisar regla general"; exit 1; }
  pendientes=()
  for ip in "${ips[@]}"; do
    [[ $ip =~ ^[0-9]{1,3}(\.[0-9]{1,3}){3}$ && $ip != 0.0.0.0 ]]
    nombre=fresapos-web-${ip//./-}
    if grep -Fxq "$nombre"$'\t'"$ip"$'\t'"$ip" <<< "$reglas"; then
      continue
    fi
    if cut -f1 <<< "$reglas" | grep -Fxiq "$nombre"; then
      echo "Conflicto de nombre"; exit 1
    fi
    pendientes+=("$ip")
  done
  for ip in "${pendientes[@]}"; do
    firewall create -n "fresapos-web-${ip//./-}" --start-ip-address "$ip" --end-ip-address "$ip" -o none
  done
  reglas=$(inventario)
  grep -Fxq "$general" <<< "$reglas"
  for ip in "${ips[@]}"; do
    grep -Fxq "fresapos-web-${ip//./-}"$'\t'"$ip"$'\t'"$ip" <<< "$reglas"
  done
  echo "7 reglas verificadas. Regla general conservada."
)
```

#### Preparación de credenciales de producción

Confirmar si existe un usuario SQL dedicado a la aplicación en la base de destino. Evitar guardar el administrador del servidor en DB_USERNAME. Separar los permisos de migración de los de uso normal. Introducir la contraseña únicamente en una interfaz privada con entrada oculta. Antes de escribir, comprobar los nombres existentes y conservar las claves ya aprovisionadas. Agrupar los ajustes autorizados para evitar [reinicios sucesivos de App Service](https://learn.microsoft.com/en-us/azure/app-service/configure-common). No cambiar el comando de inicio hasta tener el ZIP desplegado.

Para el primer acceso desde SSH del contenedor web, usar solo en una sesión privada de Bash sin grabación. El bloque consulta metadatos como administrador. La contraseña se lee desde el terminal y llega a PHP por entrada estándar. No guardarla en App Settings. Si falla el inicio de sesión, comunicar solo los códigos. Una conexión puede reanudar SQL y consumir cuota.

```bash
(
  set +x
  set -eu
  read -rp 'Administrador SQL: ' usuario </dev/tty
  IFS= read -rsp 'Contraseña SQL: ' clave </dev/tty
  echo
  [[ -n $usuario && -n $clave ]] || exit 1
  printf '%s' "$clave" | php -r '
  try {
      $dsn = "sqlsrv:Server=tcp:fresapos.database.windows.net,1433;Database=free-sql-db-0527496;Encrypt=yes;TrustServerCertificate=no;LoginTimeout=30";
      $db = new PDO($dsn, $argv[1], stream_get_contents(STDIN));
      $q = $db->prepare("SELECT DB_NAME() AS destino,
        HAS_PERMS_BY_NAME(DB_NAME(), ?, ?) AS visibilidad,
        HAS_PERMS_BY_NAME(DB_NAME(), ?, ?) AS crear_usuario,
        (SELECT COUNT(*) FROM sys.objects WHERE is_ms_shipped=0) AS objetos,
        (SELECT COUNT(*) FROM sys.database_principals WHERE name=?) AS existe_usuario");
      $q->execute(["DATABASE","VIEW DEFINITION","DATABASE","ALTER ANY USER","fresapos_app"]);
      echo json_encode($q->fetch(PDO::FETCH_ASSOC)), PHP_EOL;
  } catch (Throwable $e) {
      echo "Error ", $e->getCode(), " SQL ", $e->errorInfo[1] ?? 0, PHP_EOL;
      exit(1);
  }' -- "$usuario"
)
```

Esperar el destino aprobado, visibilidad y crear_usuario iguales a 1, objetos y existe_usuario iguales a 0. La consulta no crea la cuenta. Para el alta autorizada seguir la [guía de usuarios contenidos de Azure SQL](https://learn.microsoft.com/en-us/azure/azure-sql/database/logins-create-manage?view=azuresql). Validar después los bloqueos de aplicación sp_getapplock y sp_releaseapplock utilizados por SqlOperationLock.

Para la base dedicada, provisionar tras autorización el [usuario contenido](https://learn.microsoft.com/en-us/sql/t-sql/statements/create-user-transact-sql?view=azuresqldb-current) fresapos_app con esquema predeterminado dbo, CONNECT y [permisos de esquema](https://learn.microsoft.com/en-us/sql/t-sql/statements/grant-schema-permissions-transact-sql?view=azuresqldb-current) SELECT, INSERT, UPDATE y DELETE. Estos permisos alcanzan los objetos futuros del esquema. No conceder db_owner, ALTER, CREATE TABLE ni VIEW DEFINITION de base a Laravel. Conservar la contraseña única en un gestor privado. Confirmar los permisos efectivos en una conexión nueva.

#### Alta autorizada de fresapos_app

Solo en SSH del contenedor web con Bash. Generar en el gestor de contraseñas una clave aleatoria de 32 caracteres con mayúsculas, minúsculas y dígitos. Se admiten también los símbolos _ @ % . - dentro de la lista permitida por el bloque. Guardar antes del alta. Si falla la validación posterior al commit, la cuenta ya existe. Revisar sin repetir el alta ni cambiar la clave.

```bash
(
  set +x
  set -eu
  read -rp 'Administrador SQL: ' admin </dev/tty
  secreto() { IFS= read -rsp "$1: " "$2" </dev/tty; echo; }
  secreto 'Clave del administrador' actual
  secreto 'Nueva clave de fresapos_app' nueva
  secreto 'Repite la nueva clave' copia
  [[ -n $admin && -n $actual && $nueva == "$copia" && $nueva != "$actual" ]] ||
    { echo 'Revisa las credenciales'; exit 1; }

  php 3< <(printf '%s\n' "$admin" "$actual" "$nueva") <<'PHP'
<?php
[$admin,$pass,$key] = explode("\n",file_get_contents("php://fd/3"));
if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])[A-Za-z0-9_@%.-]{24,64}$/D',$key)) {
    echo "Formato de clave incorrecto\n"; exit(1);
}
$dsn = "sqlsrv:Server=tcp:fresapos.database.windows.net,1433;Database=free-sql-db-0527496;Encrypt=yes;TrustServerCertificate=no;LoginTimeout=30";
$paso = "acceso administrativo";
try {
    $db = new PDO($dsn,$admin,$pass);
    $paso = "validación del destino";
    $db->beginTransaction();
    $ok = $db->query("SELECT 1 WHERE DB_NAME()='free-sql-db-0527496'
      AND HAS_PERMS_BY_NAME(DB_NAME(),'DATABASE','VIEW DEFINITION')=1
      AND NOT EXISTS(SELECT 1 FROM sys.objects WHERE is_ms_shipped=0)
      AND NOT EXISTS(SELECT 1 FROM sys.database_principals WHERE name='fresapos_app')")->fetchColumn();
    if (!$ok) throw new RuntimeException();
    $paso = "alta y permisos";
    $db->exec("CREATE USER [fresapos_app] WITH PASSWORD='$key', DEFAULT_SCHEMA=[dbo]");
    $db->exec("GRANT CONNECT TO [fresapos_app]");
    $db->exec("GRANT SELECT, INSERT, UPDATE, DELETE ON SCHEMA::[dbo] TO [fresapos_app]");
    $db->commit();
    echo "Usuario creado y permisos concedidos\n";
    $paso = "verificación posterior al alta";
    $app = new PDO($dsn,"fresapos_app",$key);
    $ok = $app->query("SELECT 1 WHERE USER_NAME()='fresapos_app'
      AND (SELECT COUNT(*) FROM sys.fn_my_permissions('dbo','SCHEMA')
        WHERE permission_name IN ('SELECT','INSERT','UPDATE','DELETE'))=4
      AND HAS_PERMS_BY_NAME('dbo','SCHEMA','ALTER')=0
      AND HAS_PERMS_BY_NAME(DB_NAME(),'DATABASE','CREATE TABLE')=0
      AND HAS_PERMS_BY_NAME(DB_NAME(),'DATABASE','ALTER ANY USER')=0
      AND HAS_PERMS_BY_NAME(DB_NAME(),'DATABASE','CONTROL')=0")->fetchColumn();
    if (!$ok) throw new RuntimeException();
    echo "Conexión cifrada y permisos verificados\n";
} catch (Throwable $e) {
    if (isset($db) && $db->inTransaction()) $db->rollBack();
    echo "Error en $paso: ",$e->getCode()," SQL ",$e->errorInfo[1] ?? 0,PHP_EOL;
    exit(1);
}
PHP
)
```

Para el alta inicial autorizada de 32 variables, ejecutar [azure-app-settings.py](azure-app-settings.py) en Cloud Shell Bash mediante Python 3. Usar una terminal privada. El script comprueba el hostname, solicita la contraseña de fresapos_app sin eco, conserva APP_KEY si existe y crea solo los ajustes ausentes. Si hay diferencias, se detiene antes de escribir. Usa un archivo temporal privado en /tmp para pasar los datos a Azure CLI y compara la configuración devuelta sin imprimir valores. El reinicio resultante no activa el arranque personalizado. El control comprueba los valores almacenados, no el inicio de sesión SQL. Los dos secretos del Worker quedan fuera.

Una vez confirmados el alta y los permisos, no repetir el bloque. En App Service usar DB_USERNAME=fresapos_app y la contraseña dedicada. Mantener DB_ENCRYPT=yes y DB_TRUST_SERVER_CERTIFICATE=no. Antes de generar secretos compartidos, confirmar si el Worker existente ya utiliza ORIGIN_SECRET y SCHEDULER_SECRET. Evitar rotaciones accidentales o divergencias entre los dos servicios.

#### Comprobación tras guardar las variables

Abrir una sesión SSH nueva del contenedor web. Contrastar la hora de inicio de PID 1 con la del cambio, teniendo en cuenta la zona horaria. El siguiente control verifica el archivo de GD sin cargarlo y una selección de las variables en PHP CLI como www-data. Solo consulta el nombre de la base y el usuario, sin escrituras. Puede reanudar la base y consumir cuota. No acredita todavía el funcionamiento de Laravel ni de FPM.

```bash
ps -p 1 -o lstart=
runuser -u www-data -- php <<'PHP'
<?php
$sha = '3d92681e935cabfa041a7994b5a1071f5d65f891b488b2a1c8744e44ba71df2d';
$gd = "/home/fresapos/runtime/php-8.3.38/gd-$sha.so";
echo "PHP ",PHP_VERSION,PHP_EOL;
echo is_readable($gd) && hash_file('sha256',$gd)===$sha
    ? "Copia GD verificada\n" : "Revisar copia GD\n";

$esperado = [
    'APP_ENV'=>'production', 'APP_DEBUG'=>'false',
    'APP_URL'=>'https://fresapos.karedit.com.mx',
    'DB_CONNECTION'=>'sqlsrv', 'DB_HOST'=>'fresapos.database.windows.net',
    'DB_PORT'=>'1433', 'DB_DATABASE'=>'free-sql-db-0527496',
    'DB_USERNAME'=>'fresapos_app', 'DB_ENCRYPT'=>'yes',
    'DB_TRUST_SERVER_CERTIFICATE'=>'no',
    'LARAVEL_STORAGE_PATH'=>'/home/fresapos/storage'
];
$errores = [];
foreach ($esperado as $k=>$v) {
    if (getenv($k)!==$v) $errores[]=$k;
}
$key = (string)getenv('APP_KEY');
if (!str_starts_with($key,'base64:') ||
    strlen((string)base64_decode(substr($key,7),true))!==32) $errores[]='APP_KEY';
if (!getenv('DB_PASSWORD')) $errores[]='DB_PASSWORD';
if ($errores) {
    echo "Revisar: ",implode(', ',$errores),PHP_EOL;
    exit(1);
}
echo "Variables principales OK\n";
try {
    $dsn = 'sqlsrv:Server=tcp:fresapos.database.windows.net,1433;Database=free-sql-db-0527496;Encrypt=yes;TrustServerCertificate=no;LoginTimeout=30';
    $db = new PDO($dsn,getenv('DB_USERNAME'),getenv('DB_PASSWORD'));
    $fila = $db->query('SELECT DB_NAME(), USER_NAME()')->fetch(PDO::FETCH_NUM);
    echo $fila===[getenv('DB_DATABASE'),getenv('DB_USERNAME')]
        ? "SQL cifrado e identidad OK\n" : "Revisar destino SQL\n";
} catch (Throwable $e) {
    echo "Error SQL ",$e->getCode()," / ",$e->errorInfo[1] ?? 0,PHP_EOL;
    exit(1);
}
PHP
```

Después de configurar los secretos en App Service, verificar el destino y el cifrado desde el contenedor con el procedimiento SQL de primera instalación. Mantener el cierre. Solicitar autorización separada para retirar la excepción general. Antes de retirarla, verificar de nuevo los siete rangos y guardar el nombre y rango de la única regla 0.0.0.0–0.0.0.0 para una recuperación autorizada. Usar el [bloque de retirada](azure-sql-firewall.py) con Python 3 desde Cloud Shell Bash solo tras autorización. El respaldo JSON del directorio actual contiene únicamente el nombre y los extremos de la regla general. Conservarlo fuera del repositorio. Tras el cambio, confirmar su ausencia y repetir la comprobación anterior desde un proceso nuevo tras la propagación. Si falla, mantener el cierre, revisar el código SQL y las salidas vigentes antes de migrar. No restaurar acceso general sin autorización.

Prueba posterior desde SSH del contenedor web. Dejar margen para la [caché de reglas del servidor](https://learn.microsoft.com/en-us/azure/azure-sql/database/firewall-configure?view=azuresql). Una conexión correcta valida la salida utilizada en esa sesión. No demuestra tráfico por las siete direcciones.

```bash
runuser -u www-data -- php <<'PHP'
<?php
try {
    $dsn = 'sqlsrv:Server=tcp:fresapos.database.windows.net,1433;Database=free-sql-db-0527496;Encrypt=yes;TrustServerCertificate=no;LoginTimeout=30';
    $db = new PDO($dsn, getenv('DB_USERNAME'), getenv('DB_PASSWORD'));
    $fila = $db->query('SELECT DB_NAME(), USER_NAME()')->fetch(PDO::FETCH_NUM);
    if ($fila !== ['free-sql-db-0527496', 'fresapos_app']) {
        echo "Revisar destino o usuario\n";
        exit(1);
    }
    echo "Conexión cifrada, base y usuario OK\n";
} catch (Throwable $e) {
    echo "Error SQL ", $e->getCode(), " / ", $e->errorInfo[1] ?? 0, PHP_EOL;
    exit(1);
}
PHP
```

### GitHub Actions y Microsoft Entra

Crear el entorno [production](https://github.com/edercarmonaa/FresaPOSBack/settings/environments) antes de usar el workflow. En [las opciones de protección](https://docs.github.com/en/actions/how-tos/deploy/configure-and-manage-deployments/manage-environments), activar Required reviewers y añadir al propietario. Si será la única persona que inicia y aprueba, dejar Prevent self-review desactivado. Desactivar el bypass de administradores. En Deployment branches and tags seleccionar Selected branches and tags y crear una sola regla de tipo Branch para main. No añadir una regla de tipo Tag. El workflow se lanza desde main y selecciona la etiqueta autorizada durante la compilación. Proteger main y las etiquetas v* contra cambios o borrado no autorizado. Si la única persona autorizada inicia el despliegue, comprobar que las reglas no impidan su aprobación. No crear una etiqueta antes de autorizar el SHA que se va a publicar.

En [Rulesets](https://github.com/edercarmonaa/FresaPOSBack/settings/rules) importar por separado [proteger-main.json](proteger-main.json) y [proteger-versiones.json](proteger-versiones.json). Confirmar Active y lista de excepciones vacía antes de crear cada regla. La primera impide borrar main o forzar su historial y conserva los envíos normales. La segunda permite crear etiquetas v* y bloquea su modificación y eliminación. Comprobar ambas antes de publicar la versión.

GitHub confirmó `use_default=true` y `use_immutable_subject=true`. Registrar en Entra una credencial federada personalizada con los siguientes valores exactos, respetando mayúsculas. El sujeto anterior sin identificadores no corresponde a este repositorio. Ver [formato OIDC inmutable](https://docs.github.com/en/actions/reference/security/oidc) y [federación con Azure](https://docs.github.com/en/actions/how-tos/secure-your-work/security-harden-deployments/oidc-in-azure).

```json
{
  "name": "fresapos-production",
  "issuer": "https://token.actions.githubusercontent.com",
  "subject": "repo:edercarmonaa@88989551/FresaPOSBack@1454490135:environment:production",
  "audiences": ["api://AzureADTokenExchange"]
}
```

Para el alta inicial autorizada en Cloud Shell Bash, ejecutar [azure-oidc.py](azure-oidc.py) con Python 3. Si ya existe una identidad con el nombre previsto o el proceso se interrumpe, revisar los objetos creados antes de continuar. No duplicar aplicaciones. El alta no prueba el intercambio de tokens de GitHub. Validarlo al ejecutar el workflow autorizado.

Asignar a la identidad dedicada el rol [Website Contributor](https://learn.microsoft.com/en-us/azure/app-service/deploy-github-actions) exclusivamente sobre SITE, sin acceso SQL ni al grupo completo. No usar un client secret. En production definir como variables de Actions AZURE_CLIENT_ID, AZURE_TENANT_ID, AZURE_SUBSCRIPTION_ID, AZURE_RESOURCE_GROUP y AZURE_WEBAPP_NAME. Los dos últimos corresponden a RG y APP. Definir AZURE_APPROVED_TAG=v1.0.0 como variable **del repositorio**, pues el job build se ejecuta fuera del entorno. No guardar APP_KEY, credenciales SQL ni secretos de proxy en GitHub. El job publish recibe id-token:write y actions:read. Revisar SHA y hash del ZIP al aprobar.

### Variables de production

Desde la misma suscripción en Cloud Shell Bash, consultar los identificadores en privado. No pegar la salida en informes ni en el chat. El identificador de cliente es appId, distinto del identificador de objeto.

```bash
(
  set -eu
  cliente=$(az ad app list --display-name FresaPOS-GitHub-Deploy --query "[?displayName=='FresaPOS-GitHub-Deploy'].appId" -o tsv)
  [[ $cliente =~ ^[0-9a-fA-F-]{36}$ ]] || { echo "Revisar identidad"; exit 1; }
  echo "AZURE_CLIENT_ID=$cliente"
  az account show --query '{AZURE_TENANT_ID:tenantId,AZURE_SUBSCRIPTION_ID:id}' -o json
)
```

En Settings → Environments → production → Environment variables, registrar las tres claves anteriores y AZURE_RESOURCE_GROUP y AZURE_WEBAPP_NAME, ambas con el valor fresapos. El workflow las consulta mediante vars. AZURE_APPROVED_TAG se gestiona por separado cuando se autorice la versión.

## Cloudflare

### Primer aprovisionamiento de secretos

Desde el escritorio de Ubuntu, con el historial y la sincronización del portapapeles desactivados, ejecutar una sola vez `/usr/bin/python3 docs/secretos-worker.py` (GTK 3 y PyGObject). Conservar la misma ventana hasta terminar. El asistente genera dos valores distintos de 32 bytes aleatorios en hexadecimal. El comando para Cloud Shell contiene huellas de verificación. Pegar los secretos únicamente en las entradas ocultas correspondientes. Si Azure ya tiene un valor diferente, detenerse sin sobrescribirlo. La escritura de ajustes puede reiniciar App Service.

Tras confirmar la verificación de Azure, en fresapos-proxy → Production → Settings → Variables and Secrets comprobar que los nombres no estén ocupados. Añadir ambos como Secret con los mismos botones. Guardar juntos sin editar el código, las rutas ni el Cron. Limpiar el portapapeles y cerrar el asistente al terminar. Si se cierra prematuramente, recuperar los valores de App Service por un canal privado antes de continuar. No generar sustitutos de forma independiente.

### Integración del proxy

Conservar el [Worker original](worker-original.mjs) y su versión activa en Cloudflare. Revisar las rutas, bindings y disparadores. Si comparte dominios con otros servicios, aislar la ruta de FresaPOS antes de aplicar la validación estricta del host. Verificar compatibilidad con [cache: no-store](https://developers.cloudflare.com/workers/configuration/compatibility-flags/), habilitada por defecto desde 2024-11-11 salvo desactivación explícita. Con autorización, configurar secretos coincidentes en ambos extremos antes de activar el proxy nuevo. No activar Cron hasta verificar el origen. Si se revierte el Worker original con Nginx protegido, mantener el cierre y coordinar la restauración, pues sin la cabecera de origen se recibe 403.

Integrar manualmente [worker.mjs](../deploy/azure/worker.mjs) en el Worker actual conservando bindings y rutas. CNAME proxied fresapos hacia fresapos-hqd3fpgsgdgagmbm.westus3-01.azurewebsites.net, ruta fresapos.karedit.com.mx/*, HTTPS obligatorio, Full (strict), bypass de caché para todo el dominio y purga inicial. Guardar los dos secretos como Worker Secrets. Deshabilitar workers.dev y evitar otras rutas que permitan inyectar CF-Connecting-IP. El Worker descarta cabeceras de proxy y cron del navegador. Nginx exige el secreto incluso en ficheros y fija host, HTTPS e IP antes de PHP. No activar trustProxies('*'). El origen sigue accesible por red. Evitar registrar cabeceras, tokens y cookies.

### Frecuencia del Scheduler

Para el ensayo F1 con uno o dos usuarios, definir en el Worker la variable de texto `SCHEDULER_MODE=hourly`. Si el [Cron Trigger](https://developers.cloudflare.com/workers/configuration/cron-triggers/) es exclusivo de FresaPOS, usar `0 * * * *` (UTC). Si ya hay un Cron compartido por minuto, conservarlo y aplicar el filtro solo en la función de FresaPOS. No duplicar triggers. Así se programan 24 llamadas a Azure por día, incluso entre semana, para mantener la retención existente. El filtro usa la hora del evento.

El modo original por minuto sigue disponible con `* * * * *` y `SCHEDULER_MODE=minute` o sin variable. Usarlo si se incorporan tareas que venzan fuera del minuto 00. Revisar `php artisan schedule:list` con cada versión. El modo horario puede provocar arranques fríos más frecuentes. Si la ejecución llega al minuto 01, la firma expira y se pierde esa oportunidad. Verificar en logs la compactación efectiva.

POST vacío directo al origen, HMAC SHA-256 del método, ruta y comienzo del minuto UTC separados por LF. Solo se acepta el minuto actual. 204 indica terminación del proceso, 403 firma/tiempo/origen, 409 ocupado o repetido, 503 cierre o error. No reintentar a ciegas. Consultar también errores de tareas en stderr porque schedule:run puede terminar en cero tras un fallo. Límite 40 s, gracia 3 s y supervisor 48 s. Bloqueo 120 s y marca 180 s en caché de archivos. Verificar exclusión real del volumen, reloj y persistencia tras reinicio. No vaciar caché durante operación. Se conserva operations:compact horario, sin solapamiento y máximo 500 filas. Sin recuperación automática del minuto perdido.

### Ensayo de fin de semana

[F1 Linux](https://azure.microsoft.com/en-us/pricing/details/app-service/linux/) comparte CPU, tiene 1 GB de RAM y 1 GB de almacenamiento, sin Always On. Las [cuotas de App Service](https://learn.microsoft.com/en-us/azure/azure-resource-manager/management/azure-subscription-service-limits#app-service-limits) incluyen 180 segundos de CPU por 5 minutos y 3600 segundos diarios. Menos llamadas no implica una reducción proporcional de CPU.

1. Solo en una instancia autorizada con datos ficticios y SQL de prueba, registrar en Quotas el consumo inicial y el próximo reinicio de cuota. Medir el primer acceso tras inactividad y la primera consulta SQL por separado.
2. Reproducir con una cuenta una jornada de apertura, pedidos, cobros y cierre. No insertar datos sintéticos en la base definitiva. Repetir el otro día con dos cuentas distintas, haciendo coincidir cobros y generación de PDF y XLSX con una ejecución del Scheduler. Verificar totales y ausencia de duplicados.
3. Registrar por día ventas completadas, segundos de CPU diarios, máximo en 5 minutos, memoria, tiempos de cobro, errores HTTP y ejecuciones horarias esperadas y efectivas. Correlacionar los horarios locales con UTC. Separar la medición de SQL de las cuotas web. No usar solicitudes de mantenimiento artificiales.
4. Como alerta preventiva al 75 %, revisar cualquier pico de 135 segundos en 5 minutos o 2700 segundos diarios. Si hay interrupciones, pérdidas de tareas o margen insuficiente, documentar evidencia y detener la prueba conservando F1. F1 es para validación y carece de SLA de producción.

## Publicación y apertura

1. Revisar versión estable, pruebas, permisos, conectividad y recuperación. Suspender Cron y cerrar desde SSH antes de publicar. En primera instalación basta la ausencia de enabled. En actualizaciones comprobar 503 público y esperar a que finalicen peticiones y tareas.

```bash
set -e
mkdir -p /home/fresapos
if test -f /home/fresapos/enabled; then mv /home/fresapos/enabled /home/fresapos/previous; fi
if test -f /home/site/fresa/artisan; then (cd /home/site/fresa && php artisan down); fi
```

2. Ejecutar manualmente Publicar Azure desde main con etiqueta aprobada, por ejemplo v1.0.0 una vez creada. Confirmar cierre en la casilla y otra vez al aprobar production. El workflow verifica ascendencia, VERSION, lock, plataforma y ZIP. CSS, JS y fuentes ya están versionados. No hay package.json ni Vite. Conservar SHA, hash y ejecución. No iniciar otra publicación hasta cerrar la intervención. El éxito de Actions confirma la carga del ZIP, no la apertura del sitio. En la primera publicación verificar la presencia de start.sh y ejecutar el arranque configurado antes de pasar a las pruebas.
3. En SSH del nuevo runtime confirmar RELEASE, sitio cerrado y destino SQL. Ante cualquier fallo detenerse. Nunca ejecutar migraciones desde GitHub.

```bash
set -e
cd /home/site/fresa
test ! -e /home/fresapos/enabled
cat RELEASE
php deploy/azure/check.php
php artisan down
```

**Identidad de migración.** Los bloques de inspección de metadatos y migración requieren una identidad con visibilidad completa y permisos de DDL. Usar una sesión privada de CLI con credenciales temporales de proceso y sin caché de configuración de Laravel. No guardar las credenciales administrativas en App Settings ni ejecutar config:cache con ellas. Finalizar esa sesión antes del aprovisionamiento y volver a validar la identidad de la aplicación.

**Solo primera instalación.** En la misma sesión de migración, contrastar SQL con el servidor y nombre aprobados en el portal, introducidos independientemente de los App Settings. Se requiere visibilidad de metadatos de toda la base. Detenerse si hay objetos de usuario, falta visibilidad o el destino difiere. No limpiar una base con contenido inesperado.

```bash
set -eu
cd /home/site/fresa
test ! -e /home/fresapos/enabled
read -r -p 'Servidor aprobado (FQDN): ' EXPECTED_SERVER
read -r -p 'Base aprobada: ' EXPECTED_DATABASE
export EXPECTED_SERVER EXPECTED_DATABASE
php <<'PHP'
<?php
use Illuminate\Support\Facades\DB;
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
try {
    $cfg = config('database.connections.sqlsrv');
    if (!app()->environment('production') || config('database.default') !== 'sqlsrv'
        || $cfg['host'] !== getenv('EXPECTED_SERVER') || $cfg['database'] !== getenv('EXPECTED_DATABASE')
        || $cfg['encrypt'] !== 'yes' || $cfg['trust_server_certificate'] !== 'no'
        || !str_ends_with($cfg['host'], '.database.windows.net')
        || strtolower($cfg['database']) === 'master') {
        exit(1);
    }
    $result = DB::selectOne("SELECT DB_NAME() AS dbname, SERVERPROPERTY('EngineEdition') AS edition,
        HAS_PERMS_BY_NAME(DB_NAME(), 'DATABASE', 'VIEW DEFINITION') AS visible,
        (SELECT COUNT_BIG(*) FROM sys.objects WHERE is_ms_shipped=0) AS objects_count");
    if ($result->dbname !== getenv('EXPECTED_DATABASE') || (int)$result->edition !== 5
        || (int)$result->visible !== 1 || (int)$result->objects_count !== 0) {
        exit(1);
    }
    echo "Azure SQL verificado, cero objetos de usuario.\n";
} catch (Throwable) {
    exit(1);
}
PHP
```

Solo después de comprobar el mensaje anterior y la recuperación, ejecutar migraciones autorizadas. En actualizaciones verificar el destino, la versión previa y las migraciones pendientes sin exigir una base vacía. Detenerse y revisar cualquier migración destructiva antes de ejecutarla.

```bash
set -eu
cd /home/site/fresa
test ! -e /home/fresapos/enabled
php deploy/azure/check.php
php artisan migrate --force --no-interaction
php artisan migrate:status
php artisan schedule:list
```

4. Solo en la base nueva, aprovisionar cuatro roles y 44 permisos, caja y métodos. Usar la consola interactiva privada para el administrador. No pasar contraseña por argumentos. Cambiarla al primer acceso.

```bash
set -eu
cd /home/site/fresa
test ! -e /home/fresapos/enabled
php artisan db:seed --class='Modules\Users\Database\Seeders\SecuritySeeder' --force
php artisan cash:provision
php artisan cash:payment-methods:provision
php <<'PHP'
<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$roles = Modules\Users\Infrastructure\Persistence\Models\Role::query()->where('guard_name','web')->count();
$permissions = Modules\Users\Infrastructure\Persistence\Models\Permission::query()->where('guard_name','web')->count();
echo "Roles $roles, permisos $permissions\n";
exit($roles === 4 && $permissions === 44 ? 0 : 1);
PHP
php artisan users:provision-admin
```

5. Revisar que no hay migraciones pendientes. Usar etiqueta y SHA completo aprobados en Actions. El script valida configuración, discos, SQL, cachés y salud interna antes de crear enabled. Si falla la comprobación pública intenta volver a cerrar.

```bash
bash deploy/azure/open.sh 'v1.0.0 SHA_COMPLETO'
```

6. Confirmar 403 en origen directo incluso con X-Forwarded-For falso. Verificar por dominio público con el propietario y sus credenciales privadas el inicio y cierre de sesión, cookies Secure/HttpOnly, rechazo CSRF inválido, IP de auditoría, revocación, Sanctum solo bearer, Livewire, redirecciones HTTPS, WebP, PDF y XLSX autenticados sin caché. Validar persistencia de una imagen ya autorizada tras republicar. En la base definitiva usar solo consultas y acciones de aceptación expresamente autorizadas. No crear ventas, movimientos, roles o usuarios ficticios. Activar Cron y verificar resultado real. Registrar UTC, versión, responsable y resultado en bitácora.

## Archivos y recuperación

Laravel resuelve LARAVEL_STORAGE_PATH fuera del ZIP. app/public contiene productos, app/private documentos privados y diarios. Solo se publica catalog/products/ULID.webp por alias. No se encontró almacenamiento de logotipo en esta revisión. Reservar el disco privado para originales y autorizar una ruta concreta cuando exista ese contrato. Respaldar ambos discos independientemente de SQL. Blob futuro mediante disco Filesystem, copia verificada y conservación de claves relativas. Separar sesiones, cachés, vistas y report-exports dentro de framework. [Dompdf](https://github.com/dompdf/dompdf/blob/master/src/Options.php) y [PhpSpreadsheet](https://phpspreadsheet.readthedocs.io/en/stable/topics/file-formats/) usan el espacio privado del informe con limpieza en finally. Revisar residuos tras terminaciones abruptas en mantenimiento sin trabajos activos. TMPDIR es efímero. Logs por stderr.

En fallo cerrar de inmediato moviendo enabled como en el paso 1, verificar 503 y suspender Cron. Conservar RELEASE, evento y diagnóstico saneado. No revertir SQL automáticamente. Restaurar a base nueva al punto UTC acordado, validar integridad y archivos, actualizar ajustes y cachés en cierre. Republicar versión previa solo si es compatible con el esquema. Repetir comprobaciones y apertura. No usar BACKUP DATABASE local.
