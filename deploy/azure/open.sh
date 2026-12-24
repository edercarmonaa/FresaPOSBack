#!/usr/bin/env bash
set -euo pipefail
cd /home/site/fresa
gate=/home/fresapos/enabled
[[ ! -e $gate && $(cat RELEASE) == "${1:?expected tag and commit}" ]]
php deploy/azure/check.php
php artisan config:cache
php artisan route:cache
php artisan view:cache
php deploy/azure/check.php
php artisan up
# Laravel está disponible solo para la prueba interna. Nginx permanece cerrado.
php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(Illuminate\Http\Request::create("https://fresapos.karedit.com.mx/up"));
exit($response->getStatusCode() === 200 ? 0 : 1);'
trap 'mv -f "$gate" /home/fresapos/failed 2>/dev/null || true' ERR INT TERM
cp RELEASE "$gate"
[[ $(curl -fsS --max-time 30 -o /dev/null -w "%{http_code}" https://fresapos.karedit.com.mx/up) == 200 ]]
[[ $(curl -fsS --max-time 30 -o /dev/null -w "%{http_code}" https://fresapos.karedit.com.mx/login) == 200 ]]
printf '%s %s OK\n' "$(date -u +%FT%TZ)" "$(cat RELEASE)" >> /home/fresapos/releases.log
trap - ERR INT TERM
