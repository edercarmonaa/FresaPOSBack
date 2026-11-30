<?php

use Illuminate\Contracts\Console\Kernel;
use Modules\Users\Application\BootstrapAdministrator;
use Modules\Users\Contracts\IdentityAccess;
use Modules\Users\Database\Seeders\SecuritySeeder;
use Tests\Support\TestDatabaseGuard;

// Solo base independiente de pruebas vacia; reutiliza migraciones y servicios reales.
foreach (['APP_ENV' => 'testing', 'APP_KEY' => 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=', 'DB_CONNECTION' => 'sqlsrv_testing', 'SESSION_DRIVER' => 'array', 'CACHE_STORE' => 'array', 'QUEUE_CONNECTION' => 'sync'] as $name => $value) {
    putenv($name.'='.$value);
    $_ENV[$name] = $_SERVER[$name] = $value;
}
require getcwd().'/vendor/autoload.php';
$app = require getcwd().'/bootstrap/app.php';
$app->loadEnvironmentFrom('.env.testing');
$app->make(Kernel::class)->bootstrap();
if ($app->configurationIsCached() || ! $app->environment('testing')) {
    throw new RuntimeException('Unsafe test application');
}
$connection = config('database.connections.sqlsrv_testing');
config(['database.default' => 'sqlsrv_testing', 'database.connections' => ['sqlsrv_testing' => $connection], 'hashing.bcrypt.rounds' => 4]);
$database = app('db')->connection();
TestDatabaseGuard::assertConnected($database);
if ($database->select('SELECT name FROM sys.tables') !== []) {
    throw new RuntimeException('Requires an empty test database and no concurrent SQL suite');
}
$schemas = [];
foreach (['Modules/Users/database/migrations/2026_11_11_000001_create_user_security_tables.php', 'Modules/Auth/database/migrations/2026_11_11_000002_create_auth_access_tables.php', 'Modules/Audit/database/migrations/2026_11_11_000003_create_security_events.php'] as $file) {
    $schemas[] = require getcwd().'/'.$file;
}
$ownsSchema = false;
try {
    $database->transaction(function () use ($schemas): void {
        foreach ($schemas as $schema) {
            $schema->up();
        }
    });
    $ownsSchema = true;
    app(SecuritySeeder::class)->run();
    $id = app(BootstrapAdministrator::class)->create('UI11 isolated fixture', 'ui11.fixture', 'Ui11Initial!123');
    app(IdentityAccess::class)->changePassword($id, 'Ui11Initial!123', 'Ui11Changed!123');
    file_put_contents(getcwd().'/.tools/ui11-auth-ready.json', json_encode(['database' => $database->selectOne('SELECT DB_NAME() AS name')->name, 'ready' => true], JSON_THROW_ON_ERROR));
    $deadline = time() + 600;
    while (! is_file(getcwd().'/.tools/ui11-auth-stop') && time() < $deadline) {
        usleep(100000);
    }
} finally {
    if ($ownsSchema) {
        TestDatabaseGuard::assertConnected($database);
        foreach (array_reverse($schemas) as $schema) {
            $schema->down();
        }
    }
    file_put_contents(getcwd().'/.tools/ui11-auth-cleanup.json', json_encode(['database' => $database->selectOne('SELECT DB_NAME() AS name')->name, 'tables' => $database->select('SELECT name FROM sys.tables')], JSON_THROW_ON_ERROR));
}
