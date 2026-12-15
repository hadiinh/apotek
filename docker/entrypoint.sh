#!/bin/sh
set -eu

mkdir -p /data
chown -R www-data:www-data /data /var/www/html/storage /var/www/html/bootstrap/cache
touch /data/database.sqlite
chown www-data:www-data /data/database.sqlite

su -s /bin/sh -c 'php artisan migrate --force' www-data

exec "$@"
