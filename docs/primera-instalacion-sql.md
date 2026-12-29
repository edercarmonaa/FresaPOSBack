# Primera instalación de Azure SQL

[Volver al despliegue](despliegue-azure.md#inicializar-sql-una-sola-vez) · [Preparar usuario, firewall y credenciales](preparacion-azure.md#preparación-de-credenciales-de-producción)

**Procedimiento histórico. La base de producción ya está poblada.** En v1.0.0 ejecutamos estas operaciones una vez. v1.0.1 mantuvo el esquema. Los bloques siguientes reconstruyen los controles para esa versión inicial. Un nuevo entorno requiere adaptar los identificadores y revisar el paquete antes de usar el procedimiento. No sirve para actualizar ni para reparar una instalación parcial.

## Antes de escribir

1. Verifica en el portal la suscripción, servidor, base, punto recuperable y autorización. Verifica en SSH el RELEASE contra el build aprobado, el cierre externo y la identidad normal según la [guía](despliegue-azure.md#verificar-el-contenedor).
2. Utiliza una sesión SSH privada de la aplicación, sin traza de Bash. No guardes credenciales administrativas en App Settings, archivos ni argumentos de procesos. No generes caché de configuración con la cuenta administrativa.
3. Detente ante cualquier diferencia. No uses `migrate:fresh`, `db:wipe`, un seeder general ni un rollback automático. Si se pierde la conexión, comprueba el estado antes de repetir acciones.

## Crear el esquema

**Solo tras autorizar la escritura en una base vacía.** Este ejemplo restringe RELEASE al commit original. Lee el secreto sin eco y lo entrega por entrada estándar a un único proceso PHP. Laravel arranca con la configuración normal, luego el proceso reemplaza temporalmente el usuario de la conexión y la vuelve a abrir. El administrador debe tener permisos suficientes para los objetos de las migraciones.

```bash
(
  set +x
  set -euo pipefail
  cd /home/site/fresa
  test "$WEBSITE_SITE_NAME" = fresapos
  test "$(cat RELEASE)" = 'v1.0.0 7e6c0c5bd3b92e4dce3e55f7b948deffefc44e89'
  test ! -e /home/fresapos/enabled
  test ! -e bootstrap/cache/config.php
  codigo=$(cat <<'PHP'
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
if ($app->configurationIsCached()) exit(1);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
try {
    $cfg = config('database.connections.sqlsrv');
    if (!app()->environment('production') || config('app.debug')
        || config('database.default') !== 'sqlsrv'
        || $cfg['host'] !== 'fresapos.database.windows.net'
        || $cfg['database'] !== 'free-sql-db-0527496'
        || $cfg['username'] !== 'fresapos_app'
        || $cfg['encrypt'] !== 'yes' || $cfg['trust_server_certificate'] !== 'no') exit(1);
    $files = array_merge(glob('Modules/*/database/migrations/*.php'), glob('database/migrations/*.php'));
    $names = array_map(fn ($file) => basename($file, '.php'), $files);
    sort($names);
    if (count(array_unique($names)) !== 18 || count($names) !== 18) exit(1);
    $user = trim(fgets(STDIN));
    $pass = stream_get_contents(STDIN);
    if ($user === '' || $pass === '' || $user === 'fresapos_app') exit(1);
    config(['database.connections.sqlsrv.username' => $user,
            'database.connections.sqlsrv.password' => $pass]);
    DB::purge('sqlsrv');
    $r = DB::selectOne("SELECT DB_NAME() AS dbname, SERVERPROPERTY('EngineEdition') AS edition,
        HAS_PERMS_BY_NAME(DB_NAME(),'DATABASE','VIEW DEFINITION') AS visible,
        HAS_PERMS_BY_NAME(DB_NAME(),'DATABASE','CREATE TABLE') AS can_create,
        HAS_PERMS_BY_NAME('dbo','SCHEMA','ALTER') AS can_alter,
        (SELECT COUNT_BIG(*) FROM sys.objects WHERE is_ms_shipped=0) AS objects_count");
    if ($r->dbname !== $cfg['database'] || (int)$r->edition !== 5 || (int)$r->visible !== 1
        || (int)$r->can_create !== 1 || (int)$r->can_alter !== 1 || (int)$r->objects_count !== 0
        || file_exists('/home/fresapos/enabled')) exit(1);
    echo "Destino, permisos y base vacía OK\n";
    if (Artisan::call('migrate', ['--force'=>true, '--no-interaction'=>true]) !== 0) exit(1);
    if (Artisan::call('migrate:status') !== 0) exit(1);
    echo Artisan::output();
    $ran = DB::table('migrations')->where('batch', 1)->pluck('migration')->all();
    sort($ran);
    if ($ran !== $names || DB::table('migrations')->count() !== 18) exit(1);
    echo "18 de 18 verificadas\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Migración interrumpida. Revisar el estado en privado. Código ".$e->getCode()."\n");
    exit(1);
}
PHP
  )
  read -r -p 'Administrador SQL: ' admin </dev/tty
  IFS= read -r -s -p 'Clave temporal de conexión: ' clave </dev/tty
  printf '\n'
  printf '%s\n%s' "$admin" "$clave" | runuser -u www-data -- php -r "$codigo"
)
```

Exige **18 de 18 verificadas** y todas las filas Ran en el lote 1. Si no aparece, mantén el cierre. La interrupción puede dejar objetos creados. Al terminar el proceso desaparece la sustitución local de credenciales. Repite la comprobación de identidad de la guía antes de configurar datos.

## Configurar seguridad y caja

**Solo tras autorizar la configuración inicial.** Usamos la conexión normal y verificamos el resultado antes de confirmar la transacción.

```bash
(
  set -eu
  cd /home/site/fresa
  test ! -e /home/fresapos/enabled
  test "$(cat RELEASE)" = 'v1.0.0 7e6c0c5bd3b92e4dce3e55f7b948deffefc44e89'
  runuser -u www-data -- php <<'PHP'
<?php
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Modules\Users\Infrastructure\Persistence\Models\Role;
use Modules\Users\Infrastructure\Persistence\Models\Permission;
use Modules\Users\Database\Seeders\SecuritySeeder;
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
function verificar($ok) { if (!$ok) throw new RuntimeException; }
try {
    verificar(app()->environment('production') && config('database.default') === 'sqlsrv'
        && config('database.connections.sqlsrv.host') === 'fresapos.database.windows.net'
        && DB::scalar('SELECT DB_NAME()') === 'free-sql-db-0527496'
        && DB::scalar('SELECT USER_NAME()') === 'fresapos_app'
        && DB::table('migrations')->where('batch',1)->count() === 18);
    DB::transaction(function () {
        foreach (['users','cash_registers','cash_payment_methods','cash_sessions'] as $table) {
            verificar(DB::table($table)->count() === 0);
        }
        verificar(Role::count() === 0 && Permission::count() === 0);
        verificar(Artisan::call('db:seed', ['--class'=>SecuritySeeder::class, '--force'=>true]) === 0);
        verificar(Artisan::call('cash:provision') === 0);
        verificar(Artisan::call('cash:payment-methods:provision') === 0);
        verificar(Role::count() === 4 && Permission::count() === 44);
        foreach (['admin'=>44,'supervisor'=>18,'cashier'=>13,'waiter'=>6] as $role=>$n) {
            $model = Role::where('guard_name','web')->where('name',$role)->firstOrFail();
            verificar($model->permissions()->count() === $n);
            echo "$role => $n permisos\n";
        }
        verificar(DB::table('cash_registers')->count() === 1
            && DB::table('cash_registers')->where('is_active',1)->count() === 1);
        $codes = DB::table('cash_payment_methods')->where('is_active',1)->pluck('code')->all();
        sort($codes);
        verificar($codes === ['card','cash','other','transfer']);
        verificar(DB::table('users')->count() === 0 && DB::table('cash_sessions')->count() === 0);
    });
    echo "Configuración confirmada. 4 roles, 44 permisos, 1 caja, 4 métodos, 0 sesiones y 0 usuarios\n";
} catch (Throwable) {
    fwrite(STDERR, "Configuración no confirmada. Revisar estado antes de continuar.\n");
    exit(1);
}
PHP
)
```

## Crear el primer administrador

Exige el mensaje de confirmación anterior. Solo con autorización y en terminal privada, introduce los datos reales cuando el asistente los solicite. No compartas contraseñas ni capturas con datos personales.

```bash
(
  set -eu
  cd /home/site/fresa
  test ! -e /home/fresapos/enabled
  runuser -u www-data -- php artisan users:provision-admin
)
```

El mensaje esperado indica que se creó el administrador inicial y solicita cambiar la contraseña. Continúa con la [apertura supervisada](despliegue-azure.md#reabrir-con-el-navegador). Al entrar cambia la contraseña, cierra sesión y vuelve a acceder.
