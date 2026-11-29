#!/bin/sh
set -eu

cd /var/www/html

php artisan migrate --force
php artisan storage:link || true
chown -R www-data:www-data storage bootstrap/cache

exec "$@"
