<?php

$root = dirname(__DIR__, 4);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$files = [];
foreach (glob(__DIR__.'/fixtures/*.html') as $file) {
    $files['/'.basename($file)] = [$file, 'text/html; charset=utf-8'];
}
foreach (['css' => 'text/css', 'js' => 'application/javascript'] as $extension => $mime) {
    foreach (glob($root.'/public/'.$extension.'/ui/*.'.$extension) as $file) {
        $files['/'.$extension.'/ui/'.basename($file)] = [$file, $mime];
    }
}
$files['/fonts/ui/InterVariable.woff2'] = [$root.'/public/fonts/ui/InterVariable.woff2', 'font/woff2'];
$files['/qa-image.svg'] = [$root.'/docs/ui-ux/qa/ui-07a/image.svg', 'image/svg+xml'];
$files['/favicon.ico'] = [$root.'/public/favicon.ico', 'image/x-icon'];
if (is_string($path) && preg_match('~^/livewire-[a-f0-9]+/livewire(?:\.min)?\.js$~', $path)) {
    $files[$path] = [$root.'/vendor/livewire/livewire/dist/livewire.js', 'application/javascript'];
}
if ($_SERVER['REQUEST_METHOD'] !== 'GET' || ! isset($files[$path])) {
    http_response_code(404);
    exit;
}
header('Content-Type: '.$files[$path][1]);
header('X-Content-Type-Options: nosniff');
readfile($files[$path][0]);
