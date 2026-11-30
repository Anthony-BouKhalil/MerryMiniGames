#!/bin/sh
set -eu

mkdir -p storage/app storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

if ! php -r '
$manifest = json_decode(@file_get_contents("public/build/manifest.json"), true);
if (!is_array($manifest) || !$manifest) {
    exit(1);
}
foreach ($manifest as $asset) {
    if (!isset($asset["file"]) || !is_file("public/build/" . $asset["file"])) {
        exit(1);
    }
}
'; then
    mkdir -p public/build
    cp -R /opt/merryminigames-build/. public/build/
fi

if [ -z "${APP_KEY:-}" ]; then
    APP_KEY_FILE=storage/app/docker-app-key

    if [ -s "$APP_KEY_FILE" ]; then
        APP_KEY="$(cat "$APP_KEY_FILE")"
    else
        APP_KEY="$(php artisan key:generate --show)"
        printf '%s' "$APP_KEY" > "$APP_KEY_FILE"
        chmod 600 "$APP_KEY_FILE"
    fi

    export APP_KEY
fi

php artisan package:discover --ansi

exec apache2-foreground