#!/bin/sh
set -e

cd /var/www/html

if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY is not set. Generate one with: php artisan key:generate --show" >&2
    exit 1
fi

sed "s/__PORT__/${PORT:-10000}/g" /etc/nginx/templates/default.conf > /etc/nginx/http.d/default.conf

php artisan migrate --force --no-interaction

# Vocabulary and stories live in database/data/topics. Topics whose file has not changed are skipped, so a restart is
# cheap. The first load of all 200 topics over the network takes many minutes, which would exceed Render's port-scan
# timeout, so it runs in the background (one transaction per topic, so interrupted progress is kept); a failure must not
# stop the app from starting.
(php artisan db:seed --class=ContentSeeder --force --no-interaction || echo "Content seeding failed, continuing." >&2) &

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec /usr/bin/supervisord -c /etc/supervisord.conf
