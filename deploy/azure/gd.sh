#!/usr/bin/env bash
set -euo pipefail

# Prefer the platform module when it already satisfies the catalog.
probe='exit(function_exists("imagewebp") && function_exists("imagecreatefromwebp")
    && gd_info()["WebP Support"] && gd_info()["JPEG Support"] && gd_info()["PNG Support"] ? 0 : 1);'
check_fpm() {
    php-fpm "$@" -i | grep -E '^WebP Support => enabled$' >/dev/null
}
check_runtime() {
    local full_probe='foreach (["gd","sqlsrv","pdo_sqlsrv","zip","exif","mbstring"] as $ext) {
        if (!extension_loaded($ext)) { fwrite(STDERR, "Falta $ext en PHP CLI".PHP_EOL); exit(1); }
    }'
    runuser -u www-data -- php -r "$full_probe$probe" && check_fpm && php-fpm -t
}
if php -r "$probe" && check_fpm; then
    check_runtime
    exit 0
fi

sha=3d92681e935cabfa041a7994b5a1071f5d65f891b488b2a1c8744e44ba71df2d
src="/home/fresapos/runtime/php-8.3.38/gd-$sha.so"
ini=/usr/local/etc/php/conf.d/docker-php-ext-gd.ini
[[ $(uname -m) == x86_64 && $(php -n -r 'echo PHP_VERSION;') == 8.3.38 ]]
[[ $(php -n -r 'echo basename(ini_get("extension_dir"));') == no-debug-non-zts-20230831 ]]
[[ -f $src && ! -L $src && -f $ini && ! -L $ini ]]
grep -Eq '^[[:space:]]*extension[[:space:]]*=[[:space:]]*"?gd(\.so)?"?[[:space:]]*$' "$ini"

# Never load a shared library directly from the writable mount.
work=$(mktemp -d /usr/local/lib/php/fresa-gd.XXXXXXXX)
so="$work/gd.so"
install -m 0644 "$src" "$so"
echo "$sha  $so" | sha256sum -c -
php -n -d "extension=$so" -r "$probe"
check_fpm -n -d "extension=$so"
chmod 0755 "$work"

# Switch only GD in the ephemeral container. Keep the other INI files.
cp "$ini" "$work/original.ini"
sed -E "s|^[[:space:]]*extension[[:space:]]*=[[:space:]]*\"?gd(\\.so)?\"?[[:space:]]*$|extension=$so|" "$ini" > "$work/new.ini"
chmod 0644 "$work/new.ini"
mv "$work/new.ini" "$ini"
if ! check_runtime; then
    mv "$work/original.ini" "$ini"
    echo 'Falló la validación de GD. Se restauró el INI original.' >&2
    exit 1
fi
