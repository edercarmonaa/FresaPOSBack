#!/usr/bin/env bash
set -euo pipefail
cd /home/site/fresa
[[ ${ORIGIN_SECRET:-} =~ ^[a-f0-9]{64}$ && ${SCHEDULER_SECRET:-} =~ ^[a-f0-9]{64}$ ]]
[[ $ORIGIN_SECRET != "$SCHEDULER_SECRET" && $LARAVEL_STORAGE_PATH == /home/fresapos/storage ]]
bash deploy/azure/gd.sh
mkdir -p "$LARAVEL_STORAGE_PATH"/{app/{private,public},framework/{cache/data,sessions,views,report-exports},logs} bootstrap/cache
for dir in "$LARAVEL_STORAGE_PATH"/{app/{private,public},framework/{cache/data,sessions,views,report-exports},logs} bootstrap/cache; do
    runuser -u www-data -- test -w "$dir" || chown www-data:www-data "$dir"
done
install -d -o www-data -g www-data -m 700 /tmp/fresapos
grep -Ev 'fastcgi_param[[:space:]]+(SERVER_NAME|SERVER_PORT|REMOTE_ADDR|HTTPS|REQUEST_SCHEME|HTTP_HOST)[[:space:]]' /etc/nginx/fastcgi_params > /etc/nginx/fresa_params
umask 077
while IFS= read -r line; do
    printf '%s\n' "${line//@SECRET@/$ORIGIN_SECRET}"
done < deploy/azure/nginx.conf > /etc/nginx/sites-available/default
chmod 600 /etc/nginx/sites-available/default
nginx -t
service nginx reload
