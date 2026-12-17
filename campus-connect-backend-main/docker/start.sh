#!/usr/bin/env bash
set -e

if [ -z "${APP_KEY:-}" ]; then
  export APP_KEY="$(php artisan key:generate --show)"
elif [[ "${APP_KEY}" != base64:* ]]; then
  export APP_KEY="base64:$(printf '%s' "${APP_KEY}" | openssl dgst -sha256 -binary | base64)"
fi

if [ -z "${APP_URL:-}" ]; then
  export APP_URL="${RENDER_EXTERNAL_URL:-http://localhost}"
fi

PORT="${PORT:-80}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf

php artisan config:cache
php artisan route:cache
php artisan migrate --force

if [ "${SEED_DB:-false}" = "true" ]; then
  php artisan db:seed --force
fi

exec apache2-foreground