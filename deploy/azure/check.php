<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

try {
    if (PHP_MAJOR_VERSION !== 8 || PHP_MINOR_VERSION !== 3
        || ! app()->environment('production') || config('app.debug') || ! config('app.key')
        || config('app.url') !== 'https://fresapos.karedit.com.mx'
        || config('database.default') !== 'sqlsrv'
        || config('database.connections.sqlsrv.encrypt') !== 'yes'
        || config('database.connections.sqlsrv.trust_server_certificate') !== 'no'
        || ! str_ends_with(config('database.connections.sqlsrv.host'), '.database.windows.net')
        || ! config('session.secure') || ! config('session.encrypt')
        || config('cache.default') !== 'file' || storage_path() !== '/home/fresapos/storage'
        || ! preg_match('/^[a-f0-9]{64}$/D', (string) config('azure.scheduler_secret'))
        || ! function_exists('proc_open') || ! is_writable(sys_get_temp_dir())) {
        throw new RuntimeException;
    }
    app('encrypter');
    foreach (['sqlsrv', 'pdo_sqlsrv', 'gd', 'exif', 'zip', 'mbstring', 'dom', 'xmlreader', 'xmlwriter', 'fileinfo'] as $extension) {
        if (! extension_loaded($extension)) {
            throw new RuntimeException;
        }
    }
    if (! gd_info()['WebP Support'] || ! gd_info()['JPEG Support'] || ! gd_info()['PNG Support']) {
        throw new RuntimeException;
    }
    foreach (['local', 'public'] as $name) {
        $disk = Storage::disk($name);
        $probe = '.check-'.bin2hex(random_bytes(12));
        try {
            if (! $disk->put($probe, 'ok') || $disk->get($probe) !== 'ok') {
                throw new RuntimeException;
            }
        } finally {
            if (! $disk->delete($probe)) {
                throw new RuntimeException;
            }
        }
    }
    if (DB::scalar('SELECT DB_NAME()') !== config('database.connections.sqlsrv.database')) {
        throw new RuntimeException;
    }
    echo "Configuración, discos y SQL correctos.\n";
} catch (Throwable) {
    fwrite(STDERR, "Revisar configuración, runtime, discos o SQL. Mantener cerrado.\n");
    exit(1);
}
