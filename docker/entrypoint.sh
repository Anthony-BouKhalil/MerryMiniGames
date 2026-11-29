#!/bin/sh
set -eu

DB_DATABASE="${DB_DATABASE:-database/database.sqlite}"
mkdir -p "$(dirname "$DB_DATABASE")" storage/app storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
touch "$DB_DATABASE"
chown -R www-data:www-data storage bootstrap/cache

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
php artisan migrate --force --no-interaction

exec apache2-foreground