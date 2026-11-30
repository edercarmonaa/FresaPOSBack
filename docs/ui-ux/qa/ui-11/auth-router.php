<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Tests\Support\TestDatabaseGuard;

// Servidor aislado para E2E Auth. No permite conexiones ni mutaciones financieras.
$root = dirname(__DIR__, 4);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $path === '/favicon.ico') {
    header('Content-Type: image/x-icon');
    readfile($root.'/public/favicon.ico');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'GET' && is_string($path) && preg_match('~^/(css|js|fonts)/ui/[A-Za-z0-9_.-]+$~', $path, $match) && is_file($root.'/public'.$path)) {
    header('Content-Type: '.['css' => 'text/css', 'js' => 'application/javascript', 'fonts' => 'font/woff2'][$match[1]]);
    readfile($root.'/public'.$path);
    exit;
}
$isGet = $_SERVER['REQUEST_METHOD'] === 'GET' && (in_array($path, ['/', '/login', '/account', '/admin', '/auth/password'], true) || preg_match('~^/livewire-[a-f0-9]+/livewire(?:\.min)?\.js$~', (string) $path));
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST' && (in_array($path, ['/login', '/logout'], true) || preg_match('~^/livewire-[a-f0-9]+/update$~', (string) $path));
if (! $isGet && ! $isPost) {
    http_response_code(403);
    exit;
}
foreach (['APP_ENV' => 'testing', 'APP_KEY' => 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=', 'DB_CONNECTION' => 'sqlsrv_testing', 'SESSION_DRIVER' => 'file', 'SESSION_COOKIE' => 'ui11_browser_session', 'CACHE_STORE' => 'array', 'QUEUE_CONNECTION' => 'sync'] as $name => $value) {
    putenv($name.'='.$value);
    $_ENV[$name] = $_SERVER[$name] = $value;
}
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->loadEnvironmentFrom('.env.testing');
$request = Request::capture();
$app->instance('request', $request);
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();
if ($app->configurationIsCached() || ! $app->environment('testing')) {
    throw new RuntimeException('Unsafe browser application');
}
$connection = config('database.connections.sqlsrv_testing');
config(['database.default' => 'sqlsrv_testing', 'database.connections' => ['sqlsrv_testing' => $connection], 'session.driver' => 'file', 'session.files' => $root.'/.tools/ui11-browser-sessions', 'session.cookie' => 'ui11_browser_session', 'session.secure' => false, 'app.url' => 'http://127.0.0.1:8106']);
TestDatabaseGuard::assertConnected(app('db')->connection());
$response = $kernel->handle($request);
$response->headers->set('X-FresaPOS-QA', 'ui11-auth-test');
$response->send();
$kernel->terminate($request, $response);
