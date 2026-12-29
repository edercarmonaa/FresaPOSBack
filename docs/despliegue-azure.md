# Publicar, actualizar y recuperar FresaPOS en Azure

**Producción al 29 de diciembre de 2026** · [FresaPOS](https://fresapos.karedit.com.mx/login) · [v1.0.1](https://github.com/edercarmonaa/FresaPOSBack/tree/v1.0.1) · [Bitácora y pendientes](entrega-1.7c.md)

El sistema está abierto. **Para consultar esta guía no ejecutes los bloques.** Cerrar el tráfico, publicar, cambiar credenciales o modificar datos afecta al negocio. Coordina una ventana sin operaciones activas y confirma las autorizaciones antes de cada cambio.

| Objetivo | Recorrido |
|---|---|
| Actualizar el sitio existente | [Preparar versión](#preparar-una-versión) → [cerrar](#cerrar-el-tráfico) → [publicar](#publicar-con-github-actions) → [verificar](#verificar-el-contenedor) → [abrir](#reabrir-con-el-navegador) |
| Reconstruir la primera instalación | [Preparación inicial](#primera-instalación) → preparar versión → publicar con el destino vacío → configurar arranque → [inicializar SQL](#inicializar-sql-una-sola-vez) → abrir |
| Resolver una incidencia | [Diagnóstico](#diagnóstico) → [recuperación](#archivos-y-recuperación) |
| Comprobar una actualización | [Pruebas de aceptación](#pruebas-de-aceptación) y [control del fin de semana](entrega-1.7c.md#primer-fin-de-semana-de-operación) |

## Dónde ejecutar cada paso

| Entorno | Cómo reconocerlo y para qué se usa |
|---|---|
| Ubuntu local | Terminal de VS Code en `~/Git/FresaPOSBack`. Git, pruebas locales, comparación de artefactos y comprobaciones HTTPS externas. |
| Azure Cloud Shell Bash | Prompt similar a `eder [ ~ ]$`. Comandos `az` para el App Service y SQL. |
| SSH del contenedor web | Prompt `root@…:/home#`. Archivos desplegados, PHP, Nginx y Artisan. Ejecuta Laravel como `www-data`. `exit` devuelve el control a Cloud Shell. |
| Navegador | GitHub Actions, Azure Portal, Cloudflare y pruebas con la cuenta del propietario. |

**Cloud Shell → SSH.** Reabre la sesión después de cada reinicio o despliegue. Si el modo interactivo no está disponible, usa Azure Portal → App Service → fresapos → SSH → Ir.

```bash
az webapp exec -g fresapos -n fresapos --mode shell --target app
```

**SSH.** Verifica `fresapos`, `root` y los tres ejecutables. Si solo ves dotnet, estás en la consola administrativa. Si no existe `/home/site`, comprueba la terminal antes de volver a publicar.

```bash
echo "$WEBSITE_SITE_NAME"
whoami
command -v php php-fpm nginx
df -hT /home | awk '{print $2,$3,$4,$5,$6,$7}'
```

## Qué se desplegó

```text
Navegador → fresapos.karedit.com.mx → Worker fresapos-proxy
          → App Service Linux F1 → Nginx :8080 → PHP-FPM :9000
          → Laravel 13.42.0 → Azure SQL por TLS

Ubuntu → GitHub main + etiqueta → build → aprobación production
       → OIDC de Microsoft Entra → ZIP en /home/site/fresa
```

| Ruta en el contenedor | Función |
|---|---|
| `/home/site/fresa` | Destino exclusivo del ZIP. El workflow limpia esta ruta. `RELEASE` lleva la etiqueta y el commit. |
| `/home/site/fresa/public` | Raíz HTTP de Nginx. `/home/site/wwwroot` conservó sus archivos originales. |
| `/home/fresapos/enabled` | Su ausencia hace que Nginx devuelva 503 al proxy autorizado. Contiene una copia de RELEASE cuando está abierto. |
| `/home/fresapos/storage` | Archivos privados y públicos, sesiones, vistas, caché de archivos y exportaciones temporales. |
| `/home/fresapos/runtime` | Copia persistente del módulo GD verificado para la versión de PHP. |
| `/home/fresapos/releases.log` | Historial de aperturas confirmadas. `previous` y `failed` son indicadores, no copias del programa. |

El [Worker](../deploy/azure/worker.mjs) envía la cabecera privada de origen. [Nginx](../deploy/azure/nginx.conf) rechaza el acceso directo con 403 antes de comprobar el mantenimiento. Los archivos de catálogo se sirven mediante un alias restringido. Conserva la clave de Laravel y los secretos de ambos servicios. Nunca pegues valores, cookies, salidas completas de entorno ni `nginx -T` en informes.

## Primera instalación

Partimos de servicios ya creados. Si cambian el servidor, el dominio o el repositorio, revisa primero los destinos fijados en los scripts. La [preparación inicial detallada](preparacion-azure.md) contiene los bloques de diagnóstico, compilación, SQL y federación. En el sitio actual **omite las altas**.

1. **Azure.** Confirmamos West US 3, una instancia Linux F1, HTTPS Only, PHP 8.3 y Always On desactivado. Dejamos vacío el comando de inicio hasta disponer del ZIP. [Diagnóstico de la pila](preparacion-azure.md#1-comprobación-de-solo-lectura).
2. **GD.** La imagen PHP 8.3.38 tenía GD sin WebP. Compilamos únicamente la extensión con las fuentes de esa imagen. Probamos JPEG, PNG y WebP en CLI y FPM, conservamos una copia fuera del ZIP y fijamos el SHA-256 en [gd.sh](../deploy/azure/gd.sh). Si PHP cambia, comprobar primero el GD nativo. [Procedimiento de WebP](preparacion-azure.md#si-gd-indica-webp-deshabilitado).
3. **Azure SQL.** Confirmamos el servidor `fresapos.database.windows.net`, la base `free-sql-db-0527496`, TLS 1.2, retención de siete días y la pausa al agotar el saldo. Creamos `fresapos_app` con CONNECT y permisos de datos sobre dbo. La identidad administrativa se usó temporalmente para el esquema. [Usuario y permisos](preparacion-azure.md#preparación-de-credenciales-de-producción).
4. **Red.** Autorizamos siete IP de salida, comprobamos la conexión cifrada como www-data y retiramos la regla general. Tras el error 40615 identificamos una octava IP observada en la conexión y verificada entre las salidas posibles. Quedaron ocho reglas individuales. En otro despliegue usa el inventario vigente. [Detalle de red](preparacion-azure.md#alta-de-las-siete-reglas-individuales).
5. **Variables.** [azure-app-settings.py](azure-app-settings.py) preparó 32 ajustes. Añadimos los dos secretos compartidos con el Worker, para un total de 34 en aquella instalación. Verificamos producción, depuración desactivada, sesiones seguras, almacenamiento persistente y conexión cifrada. [Ajustes de aplicación](preparacion-azure.md#comprobación-tras-guardar-las-variables).
6. **GitHub y Entra.** Configuramos el entorno `production` con aprobación del propietario y rama main, reglas para main y v*, y OIDC con Website Contributor limitado a la aplicación. [Sujeto federado, permisos y cinco variables del entorno](preparacion-azure.md#github-actions-y-microsoft-entra).
7. **Cloudflare.** Conservamos el Worker existente y su ruta `fresapos.karedit.com.mx/*`, configuramos los secretos coincidentes, publicamos el proxy y desactivamos workers.dev. Mantuvimos Cron desactivado. [Configuración del proxy](preparacion-azure.md#cloudflare).
8. **Destino.** [Comprueba el montaje y que el destino esté libre](preparacion-azure.md#comprobaciones-antes-del-primer-zip). Si contiene Laravel, sigue el recorrido de actualización. En el primer despliegue todavía no existía el Nginx personalizado y la ausencia de `enabled` era el control previo.

## Preparar una versión

**Ubuntu.** Confirma los cambios, las [pruebas locales](validacion-local.md), el estado de VERSION y CHANGELOG.md y la compatibilidad de las migraciones. Usa exclusivamente `fresapos_test` para integración. Si se requiere una migración, revisa permisos, reversibilidad, ventana de recuperación y aprobación específica antes del cierre. En v1.0.1 solo cambió el código de Reportes en el paquete de aplicación, además de VERSION.

```bash
cd ~/Git/FresaPOSBack
git status -sb
git diff --check
git diff --cached --stat
cat VERSION
git tag -l "v$(cat VERSION)"
```

**Solo para una versión nueva y autorizada.** Revisa los archivos exactos con `git add --patch` y añade por nombre las pruebas nuevas. Inspecciona `git diff --cached`. Solicita autorización explícita antes del commit, la etiqueta y el push. Para la corrección se utilizó una etiqueta anotada y una publicación atómica. No repitas estos pasos con una versión existente.

```bash
(
  set -eu
  test "$(git branch --show-current)" = main
  tag="v$(cat VERSION)"
  [[ "$tag" =~ ^v[0-9]+\.[0-9]+\.[0-9]+$ ]]
  test -z "$(git tag -l "$tag")"
  remota=$(git ls-remote --refs origin "refs/tags/$tag")
  test -z "$remota"
  git diff --cached --check
  read -rp 'Mensaje del commit aprobado: ' mensaje </dev/tty
  git commit -m "$mensaje"
  test "$(git show HEAD:VERSION)" = "$(cat VERSION)"
  git tag -a "$tag" -m "FresaPOS $tag" HEAD
  git push --atomic origin main "$tag"
)
```

Si falta autenticación, completa el push desde la terminal de Ubuntu con la cuenta del propietario. Conserva el commit y la etiqueta creados. Nunca fuerces la actualización de una etiqueta publicada.

**Para publicar una etiqueta existente**, comprueba el SHA antes de continuar. El ejemplo usa la corrección de Reportes. Para otra versión cambia el valor de `tag`.

```bash
tag=v1.0.1
git fetch origin main --tags
git rev-parse "$tag^{commit}"
git merge-base --is-ancestor "$tag^{commit}" origin/main && echo "Incluido en main"
git show "$tag:VERSION"
git ls-remote origin refs/heads/main "refs/tags/$tag" "refs/tags/$tag^{}"
```

Para una etiqueta anotada, el SHA de la línea `^{}` debe coincidir con el commit local de la etiqueta. La línea sin ese sufijo identifica el objeto de etiqueta anotada. En [Variables de Actions](https://github.com/edercarmonaa/FresaPOSBack/settings/variables/actions), edita **AZURE_APPROVED_TAG** a nivel de repositorio. Guarda la etiqueta con la v inicial. El job build necesita leerla antes de la aprobación del entorno.

## Cerrar el tráfico

**Cloud Shell.** Consulta la capacidad de recuperación antes de intervenir. Un estado Paused puede ser inactividad normal. Consulta el saldo si hay duda. Verifica la conexión desde Laravel y vuelve a comprobar el estado Online antes de migrar.

```bash
az sql db show -g fresapos -s fresapos -n free-sql-db-0527496 \
  --query '{estado:status,desde:earliestRestoreDate,gratis:useFreeLimit,limite:freeLimitExhaustionBehavior}' -o json
az sql db str-policy show -g fresapos -s fresapos -n free-sql-db-0527496 \
  --query retentionDays -o tsv
```

**SSH, solo actualizaciones.** Avisa a los operadores. Espera a que terminen cobros, cargas y exportaciones. Si hubiera un Cron activo, coordina su suspensión y registra el valor previo. Hoy está desactivado. Guarda la versión anterior y la hora UTC en la bitácora. Ejecuta el cierre una sola vez.

```bash
(
  set -eu
  cd /home/site/fresa
  test "$WEBSITE_SITE_NAME" = fresapos
  date -u
  cat RELEASE
  cmp RELEASE /home/fresapos/enabled
  runuser -u www-data -- php deploy/azure/check.php
  mv /home/fresapos/enabled /home/fresapos/previous
  runuser -u www-data -- php artisan down
)
```

**Ubuntu, desde fuera de Azure.** Ejecuta este control al cerrar y después de abrir. Si el resultado difiere, detén el procedimiento e investiga. Espera el fin de las solicitudes en curso antes de aprobar el reemplazo de archivos.

```bash
for url in https://fresapos.karedit.com.mx/up \
           https://fresapos.karedit.com.mx/login \
           https://fresapos-hqd3fpgsgdgagmbm.westus3-01.azurewebsites.net/up; do
  curl -sS --max-time 30 -o /dev/null -w '%{http_code} %{url_effective}\n' "$url"
done
```

| Estado | Dominio /up | Dominio /login | Origen /up |
|---|---:|---:|---:|
| Mantenimiento | 503 | 503 | 403 |
| Abierto | 200 | 200 | 403 |

## Publicar con GitHub Actions

1. Con autorización explícita, abre [Publicar Azure](https://github.com/edercarmonaa/FresaPOSBack/actions/workflows/deploy-azure.yml) → **Run workflow**. Selecciona `main`, escribe la etiqueta aprobada y marca mantenimiento solo tras los controles anteriores. La descripción muestra v1.0.0 como ejemplo. El valor debe coincidir con AZURE_APPROVED_TAG.
2. Inicia una sola ejecución. [El workflow](../.github/workflows/deploy-azure.yml) verifica la etiqueta, su pertenencia a main y [empaqueta el código](../deploy/azure/package.sh) con Composer sin dependencias de desarrollo. Comprueba el SHA elegido por build, no solo el SHA de la rama que lanzó el workflow.
3. Revisa el resumen y descarga el artefacto **release**. Extrae el archivo exterior en una carpeta vacía. En Ubuntu, desde esa carpeta, contrasta estos resultados con la etiqueta, el commit y el SHA-256 del resumen.

```bash
(
  set -eu
  sha256sum -c release.sha256
  unzip -tq release.zip
  unzip -p release.zip RELEASE
  unzip -p release.zip VERSION
  unzip -Z1 release.zip | grep -Ex 'deploy/azure/start.sh|deploy/azure/gd.sh|artisan|vendor/autoload.php|public/index.php'
)
```

4. Exige `release.zip: OK`, integridad correcta, versión y commit exactos y los cinco archivos. El hash exterior de GitHub y el del ZIP interior son distintos. El artefacto se conserva siete días según el workflow. Registra la URL, SHA y fecha. Si falla build, conserva el cierre y revisa el primer paso fallido.
5. En **Review deployments → production → Approve and deploy**, el propietario autoriza la publicación. OIDC autentica al job publish. Este comprueba el hash, el hostname y la pila, y despliega el ZIP con `--clean true --restart true` en `/home/site/fresa`. No migra, no inicializa la caja ni abre el tráfico.
6. Espera el éxito de publish y el arranque del sitio. Si la ejecución expira, revisa su estado y el contenido de RELEASE antes de reintentar. Vuelve a entrar por SSH.

## Verificar el contenedor

**SSH de la aplicación.** La publicación puede cortar la conexión. Vuelve a conectar desde Cloud Shell con `az webapp exec -g fresapos -n fresapos --mode shell --target app`. Copia del resumen de build la etiqueta y los 40 caracteres del commit separados por un espacio. Si algo falla, conserva el cierre.

```bash
(
  set -eu
  test "$WEBSITE_SITE_NAME" = fresapos
  cd /home/site/fresa
  read -r -p 'Etiqueta y SHA del build: ' esperado </dev/tty
  test "$(cat RELEASE)" = "$esperado"
  test "v$(cat VERSION)" = "$(cut -d' ' -f1 RELEASE)"
  test ! -e /home/fresapos/enabled
  for f in artisan vendor/autoload.php public/index.php deploy/azure/start.sh \
           deploy/azure/gd.sh deploy/azure/nginx.conf; do
    test -s "$f" || { echo "Falta $f"; exit 1; }
  done
  cat RELEASE
  df -h /home
)
```

**Cloud Shell, solo la primera vez y después de verificar el ZIP.** Guarda el comando de inicio. En una actualización consulta la configuración con el segundo comando y conserva el valor si coincide.

```bash
az webapp config set -g fresapos -n fresapos \
  --startup-file 'bash /home/site/fresa/deploy/azure/start.sh && exec php-fpm -F' -o none
az webapp config show -g fresapos -n fresapos \
  --query '{PHP:linuxFxVersion,AlwaysOn:alwaysOn,Arranque:appCommandLine}' -o json
```

[El arranque](../deploy/azure/start.sh) valida los secretos, prepara GD y los directorios, genera la configuración privada de Nginx, comprueba su sintaxis y recarga el servicio. Después arranca PHP-FPM en primer plano. Espera el reinicio y vuelve a entrar por **SSH de la aplicación**.

```bash
(
  set -euo pipefail
  cd /home/site/fresa
  test ! -e /home/fresapos/enabled
  nginx -t
  ps -eo pid,ppid,comm | grep -E 'php-fpm|nginx'
  php-fpm -i 2>/dev/null | grep '^WebP Support => enabled'
  for pid in $(pgrep -x php-fpm); do
    awk '/\/gd.so/ {print $NF;exit}' "/proc/$pid/maps"
  done
  runuser -u www-data -- php deploy/azure/check.php
  runuser -u www-data -- php <<'PHP'
<?php
use Illuminate\Support\Facades\DB;
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (config('database.connections.sqlsrv.host') !== 'fresapos.database.windows.net'
    || DB::scalar('SELECT DB_NAME()') !== 'free-sql-db-0527496'
    || DB::scalar('SELECT USER_NAME()') !== 'fresapos_app') exit(1);
echo "Base e identidad SQL OK\n";
PHP
)
```

En v1.0.1 todos los procesos FPM cargaron el mismo GD desde `/usr/local/lib/php/fresa-gd.*/gd.so`. [check.php](../deploy/azure/check.php) comprueba Laravel, extensiones, lectura y escritura temporal en los dos discos y SQL. Exige los mensajes **Configuración, discos y SQL correctos** y **Base e identidad SQL OK**. Repite el control externo de mantenimiento, incluido el origen directo.

- **Instalación limpia** → continúa en el apartado siguiente.
- **Actualización** → omite toda la inicialización. En SSH ejecuta `cd /home/site/fresa && runuser -u www-data -- php artisan migrate:status`. Para v1.0.1 deben aparecer las 18 como Ran. Si aparece Pending, detente hasta revisar un plan específico de migración con identidad temporal. Conserva usuarios, caja, archivos y claves. Si todo coincide, pasa a [reabrir](#reabrir-con-el-navegador).

## Inicializar SQL una sola vez

**Ya se completó en producción con v1.0.0. No repetir en fresapos.** El [procedimiento SQL detallado](primera-instalacion-sql.md) reproduce los controles para la instalación original. Requiere destino vacío confirmado, credenciales administrativas temporales y autorización para cada cambio.

1. Migrar el esquema y contrastar los 18 nombres con el lote 1.
2. Volver a `fresapos_app`. Aprovisionar cuatro roles, 44 permisos, una caja y cuatro métodos de pago. Verificar cero sesiones y usuarios.
3. Crear el administrador inicial en privado. Cambiar la contraseña al primer acceso y verificar el reingreso.

## Reabrir con el navegador

Desde Azure, [open.sh](../deploy/azure/open.sh) recibió 403 con `cf-mitigated: challenge` al consultar el dominio. Retiró `enabled` y dejó `failed`. Conservamos las protecciones de Cloudflare y verificamos la apertura en un navegador externo. Usa **un solo procedimiento de apertura**.

**SSH de la aplicación.** Primero reconstruye cachés como www-data con la identidad normal. Tras `artisan up`, Nginx mantiene el acceso cerrado mientras Laravel atiende las solicitudes internas.

```bash
(
  set -eu
  cd /home/site/fresa
  test ! -e /home/fresapos/enabled
  runuser -u www-data -- bash -eu <<'BASH'
php deploy/azure/check.php
php artisan config:cache
php artisan route:cache
php artisan view:cache
php deploy/azure/check.php
php artisan up
php <<'PHP'
<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
foreach (['/up' => 'Application up', '/login' => 'Bienvenido'] as $path => $marker) {
    $req = Illuminate\Http\Request::create('https://fresapos.karedit.com.mx'.$path);
    $res = $kernel->handle($req);
    echo $path, ' HTTP ', $res->getStatusCode(), PHP_EOL;
    if ($res->getStatusCode() !== 200 || !str_contains($res->getContent(), $marker)) exit(1);
    $kernel->terminate($req, $res);
}
PHP
BASH
  test ! -e /home/fresapos/enabled
  echo 'Validación interna completada. Acceso público cerrado.'
)
```

Continúa solo tras los dos 200 y el mensaje final. Comprueba de nuevo el 503 externo. Prepara ventanas privadas para [/up](https://fresapos.karedit.com.mx/up) y [/login](https://fresapos.karedit.com.mx/login). El bloque siguiente **abre el tráfico a todos** al copiar RELEASE. Mantén SSH conectado. Dispones de 180 segundos para verificar ambas páginas, el destino HTTPS correcto y el 403 directo del origen. Escribe `VALIDADO` solo si todo coincide. Para cancelar pulsa Enter sin escribir nada.

```bash
(
  set -eu
  cd /home/site/fresa
  dir=/home/fresapos
  gate="$dir/enabled"
  test "$WEBSITE_SITE_NAME" = fresapos
  test ! -e "$gate"
  read -r -p 'Etiqueta y SHA completos aprobados: ' esperado </dev/tty
  test "$(cat RELEASE)" = "$esperado"
  trap 'if test -f "$gate"; then mv -f "$gate" "$dir/failed" && echo "Cierre restaurado"; fi' EXIT
  trap 'exit 1' HUP INT TERM
  cp RELEASE "$gate"
  read -r -t 180 -p 'Tras verificar el navegador y el origen, escribe VALIDADO: ' respuesta </dev/tty
  test "$respuesta" = VALIDADO
  cmp -s RELEASE "$gate"
  printf '%s %s OK navegador\n' "$(date -u +%FT%TZ)" "$(cat RELEASE)" >> "$dir/releases.log"
  trap - EXIT HUP INT TERM
  echo "FresaPOS abierto"
)
```

El cierre automático es un intento de recuperación. Si se pierde la terminal o se interrumpe el contenedor, verifica de inmediato el estado externo y el archivo `enabled`. Si hay dudas, aplica el [cierre de emergencia](#archivos-y-recuperación). `failed` puede quedar de un intento anterior. Comprueba siempre `enabled` y la respuesta real.


## Pruebas de aceptación

**Ubuntu sin sesión.** Repite los tres controles de [estado externo](#cerrar-el-tráfico). Comprueba también las rutas protegidas. No sigas redirecciones automáticamente. Si Cloudflare presenta un desafío, contrasta la respuesta en el navegador.

```bash
base=https://fresapos.karedit.com.mx
for ruta in /reports /api/v1/reports/summary /internal/scheduler; do
  printf '%s\n' "$ruta"
  headers=()
  if [[ "$ruta" == /api/* ]]; then headers=(-H 'Accept: application/json'); fi
  curl -sS --max-time 30 -D - -o /dev/null "${headers[@]}" "$base$ruta" \
    | grep -iE '^(HTTP/|location:|cache-control:|content-type:|cf-mitigated:)'
done
```

| Comprobación | Resultado esperado |
|---|---|
| /up y /login | 200, contenido correcto y `private, no-store` |
| /reports sin sesión | 302 a https://fresapos.karedit.com.mx/login |
| /api/v1/reports/summary sin token | 401 JSON |
| GET /internal/scheduler y /up directo en Azure | 403 en ambos casos |
| Acceso web | URL siempre HTTPS, sesión segura, cierre y reingreso correctos |
| Reportes con permiso | Resumen sin error, filtros funcionales, PDF y XLSX descargables y legibles |
| Seguridad → Actividad y auditoría | Dos eventos `reports.export.generated`, uno por cada exportación realizada |

Para verificar persistencia usa imágenes reales que ya existan. En **SSH** toma la huella antes y después de un reinicio o publicación programados, sin alterar el catálogo durante la prueba.

```bash
(
  set -euo pipefail
  cd /home/fresapos/storage/app/public/catalog/products
  find . -type f -name '*.webp' | wc -l
  find . -type f -name '*.webp' -print0 | sort -z | xargs -0 -r sha256sum | sha256sum
  df -h /home
)
```

Si el reinicio forma parte de la prueba autorizada, ejecuta en **Cloud Shell** `az webapp restart -g fresapos -n fresapos` y vuelve a conectar por SSH. Comprueba RELEASE, WebP en CLI y FPM, apertura, recuento, huella y visualización. La huella incluye los nombres relativos. Al añadir una segunda imagen cambia el conjunto, como ocurrió en [la prueba de diciembre](entrega-1.7c.md#catálogo-y-almacenamiento-antes-del-reinicio). Para comparar un archivo con la referencia de un conjunto de un solo elemento usa `sha256sum ./nombre.webp | sha256sum` desde la misma carpeta.

Registra hora UTC, responsable, versión, commit, SHA-256 del ZIP, enlace a Actions, resultados y pendientes. Para operación con usuarios y caja real sigue la [lista de fin de semana](entrega-1.7c.md#primer-fin-de-semana-de-operación).

## Diagnóstico

| Síntoma | Qué revisar y cómo actuar |
|---|---|
| `php: command not found` y solo dotnet | Entrar al contenedor de aplicación por SSH. No instalar PHP en Kudu. |
| `accepted` sin salida o directorio ausente en Cloud Shell | El modo execute acepta la orden sin mostrar su resultado. Entrar en modo shell y revisar el montaje y RELEASE antes de repetir un despliegue. |
| Falla GD o WebP muestra 0 | Ver [compatibilidad de GD](preparacion-azure.md#si-gd-indica-webp-deshabilitado). Revisar versión exacta, arquitectura, hash y módulo cargado en FPM. No reutilizar a ciegas un binario de otra versión. |
| `check.php` falla con SQLSTATE 42000 | Anotar solo el código nativo y la etapa. 42000 por sí solo no identifica la causa. |
| SQL 40615 | Comparar la IP que Azure SQL rechazó con las salidas actuales, posibles y las reglas. En diciembre la IP pertenecía a las posibles. Tras autorización se añadió solo esa dirección y se repitió la prueba desde www-data. |
| SQL 3951 en Reportes | En v1.0.0 falló el aislamiento de la transacción. v1.0.1 establece SNAPSHOT antes de abrirla. Comprobar versión, resumen y exportaciones con sesión real. |
| 403 con `cf-mitigated: challenge` | El desafío proviene de Cloudflare. Usar la apertura supervisada. No retirar las protecciones ni exponer el origen. |
| 403 en el dominio sin desafío | Revisar ruta del Worker, secretos coincidentes, arranque y registros saneados. En el origen directo el 403 es esperado. |
| 503 en el dominio | Revisar `enabled`, `failed`, mantenimiento de Laravel y arranque. No crear un indicador vacío para forzar la apertura. |
| Lentitud al abrir o tras inactividad | Separar arranque de F1 y reactivación de SQL. Consultar cuotas y saldo antes de reintentar. Evitar sondeos que mantengan la base despierta. |

**Cloud Shell, diagnóstico de red.** Compara las direcciones en privado. Si la IP queda fuera del inventario, detente e investiga. Mantén retirada la regla general de Azure.

```bash
az webapp show -g fresapos -n fresapos \
  --query '{actuales:outboundIpAddresses,posibles:possibleOutboundIpAddresses}' -o json
az sql server firewall-rule list -g fresapos -s fresapos \
  --query '[].{nombre:name,desde:startIpAddress,hasta:endIpAddress}' -o table
```

## Archivos y recuperación

**Antes de una intervención** registra la versión estable, estado del Cron y punto recuperable UTC. Conserva una copia protegida de `/home/fresapos/storage/app/public` y `app/private` fuera del destino de despliegue y del propio servicio. Verifica inventario y hashes. Resguarda las claves por separado. SQL no contiene los archivos WebP. Los temporales de exportación, sesiones y cachés se regeneran. Revisa residuos de `framework/report-exports` solo sin trabajos activos. La persistencia tras reinicio no demuestra que se pueda restaurar una copia.

**Cierre de emergencia en SSH.** Si hay una versión defectuosa, coordina la suspensión del Cron si estaba activo. Retira primero el indicador incluso si Laravel o SQL fallan.

```bash
(
  set -eu
  test "$WEBSITE_SITE_NAME" = fresapos
  cd /home/fresapos
  if test -f enabled; then mv enabled "failed-$(date -u +%Y%m%dT%H%M%SZ)-$$"; fi
  test ! -e enabled
  cd /home/site/fresa
  cat RELEASE
  runuser -u www-data -- php artisan down
)
```

Confirma 503 externo y 403 del origen. Si falla el cierre, no continúes publicando. Conserva la evidencia y pide al responsable bloquear tráfico en el servicio.

1. **Fallo antes de sustituir el ZIP.** Verifica que la versión anterior sigue completa y el esquema intacto. Si hay duda de sustitución parcial, vuelve a publicar el artefacto aprobado antes de reabrir.
2. **Fallo solo de código.** Elige una etiqueta estable compatible con el esquema actual. Valida su SHA y VERSION, cambia AZURE_APPROVED_TAG con aprobación y vuelve a ejecutar Publicar Azure desde main en mantenimiento. Evita v1.0.0 si necesitas Reportes por el error 3951. No muevas etiquetas ni ejecutes migraciones inversas automáticamente.
3. **Fallo de datos o migración incompleta.** Mantén el cierre. Determina la última operación válida y el posible impacto en ventas posteriores. Revisa en Azure SQL la retención y los límites de [la oferta gratuita](https://learn.microsoft.com/en-us/azure/azure-sql/database/free-tier). Antes de restaurar exige autorización del punto UTC, posible coste y destino. Si el plan lo permite, restaura a otra base, verifica esquema, permisos, caja, ventas, auditoría y correspondencia con archivos. Conserva la original. No cambies de plan automáticamente. Para conmutar, revisa el destino en ajustes y controles que fijan el nombre de la base, reconstruye cachés y valida la identidad.
4. **Fallo de archivos.** Recupera desde una copia verificada conservando rutas relativas y permisos de acceso. Contrasta hashes, referencias SQL y fotos visibles. Nunca publiques el disco privado.
5. **Retorno al servicio.** Repite verificación del contenedor, comprobación de esquema, apertura y aceptación. Anota el incidente, tiempo sin servicio y decisiones. Mantén el Cron desactivado según el estado aprobado.

En diciembre se verificó una retención de siete días. Queda pendiente ensayar una restauración completa en un destino aislado autorizado.
