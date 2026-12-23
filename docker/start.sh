#!/bin/sh
# Runs each time the hosted app starts.
set -e

# Render provides PORT and RENDER_EXTERNAL_URL.
export SERVER_NAME=":${PORT:-10000}"
export APP_URL="${APP_URL:-$RENDER_EXTERNAL_URL}"

# Render's generated key doesn't have the "base64:" label that Laravel needs.
case "$APP_KEY" in
    '' | base64:*) ;;
    *) export APP_KEY="base64:$APP_KEY" ;;
esac

php artisan optimize
php artisan migrate --force
php artisan db:seed --force

exec frankenphp run --config /etc/frankenphp/Caddyfile
