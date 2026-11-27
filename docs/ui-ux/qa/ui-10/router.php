<?php

// Servidor de evidencia aislado: solo GET, sin sesiones, SQL ni acciones de negocio.
$root = dirname(__DIR__, 4);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$cases = json_decode(file_get_contents(__DIR__.'/../ui-09/cases.json'), true, flags: JSON_THROW_ON_ERROR);
$files = [];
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
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit;
}
foreach ($cases as $case) {
    foreach (['before', 'after'] as $phase) {
        if ($path !== '/'.$phase.'-'.$case['id'].'.html') {
            continue;
        }
        $html = file_get_contents(__DIR__.'/../ui-09/fixtures/'.$case['id'].'.html');
        $html = str_replace('127.0.0.1:8103', '127.0.0.1:8104', $html);
        if ($phase === 'after') {
            $html = str_replace('    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.18"></script>', '', $html);
            $html = preg_replace('~(<link rel="stylesheet" href="[^"]*/css/ui/tokens\.css">)~', '<link rel="stylesheet" href="/css/ui/tailwind.css">$1', $html, 1);
        }
        header('Content-Type: text/html; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        echo $html;
        exit;
    }
}
if (! isset($files[$path])) {
    http_response_code(404);
    exit;
}
header('Content-Type: '.$files[$path][1]);
header('X-Content-Type-Options: nosniff');
readfile($files[$path][0]);
