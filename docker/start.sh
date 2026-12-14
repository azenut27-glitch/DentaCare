#!/bin/sh
set -e

# Render (and most PaaS providers) inject a PORT variable. Apache listens on
# port 80 by default, so rewrite its config to listen on $PORT instead.
PORT="${PORT:-80}"
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# This deployment uses only the SQLite database bundled with the web service.
# Ignore old Render database variables so they cannot select a remote driver.
unset DB_URL DATABASE_URL
export DB_CONNECTION=sqlite
export DB_DATABASE=/var/www/html/database/database.sqlite
export SESSION_DRIVER=file
export CACHE_STORE=file
export QUEUE_CONNECTION=sync

# Fall back to a file-based SQLite database if one is configured but missing.
DB_FILE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
[ -f "$DB_FILE" ] || touch "$DB_FILE"

# APP_KEY should be set in the Render dashboard. If it is missing, generate one
# so the app can still boot (sessions are invalidated on each restart).
if [ -z "${APP_KEY:-}" ]; then
    echo "WARNING: APP_KEY is not set. Set it in your host's environment variables."
    echo "         Generate one with: php artisan key:generate --show"
    mkdir -p storage/app
    if [ -f storage/app/app.key ]; then
        APP_KEY="$(cat storage/app/app.key)"
    else
        APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
        printf '%s' "$APP_KEY" > storage/app/app.key
    fi
    export APP_KEY
fi

# Drop any config cached by a previous deploy so env changes always apply.
php artisan config:clear >/dev/null 2>&1 || true

# Run migrations on every boot; this is a no-op when the schema is up to date.
php artisan migrate --force --no-interaction \
    || echo "WARNING: Migration failed. Check the DB_* environment variables."

# Cache config/views for faster responses. Route caching is skipped because the
# app registers Closure-based routes, which Laravel cannot cache.
php artisan config:cache
php artisan view:cache
php artisan storage:link 2>/dev/null || true

# The artisan commands above run as root, so re-own the writable directories
# after them. Otherwise www-data (Apache) cannot append to files like
# storage/logs/laravel.log that root just created.
chown -R www-data:www-data storage bootstrap/cache database

exec apache2-foreground
