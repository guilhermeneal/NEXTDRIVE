#!/bin/sh
set -eu

cd /var/www/html

if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY must be configured in Render." >&2
    exit 1
fi

if [ -z "${MYSQL_ATTR_SSL_CA:-}" ] || [ ! -r "$MYSQL_ATTR_SSL_CA" ]; then
    echo "The Aiven CA certificate must be available at MYSQL_ATTR_SSL_CA." >&2
    exit 1
fi

php artisan config:clear
php artisan migrate --force
php artisan db:seed --force
php artisan optimize

exec /usr/bin/supervisord -c /etc/supervisord.conf
