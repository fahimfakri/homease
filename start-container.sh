#!/bin/sh
set -e

# Render assigns the service's port via PORT; Apache must listen on it.
if [ -z "$PORT" ]; then
    PORT=10000
fi

echo "Port $PORT" > /etc/apache2/ports.conf
sed -ri "s!<VirtualHost \*:[0-9]+>!<VirtualHost *:$PORT>!" /etc/apache2/sites-available/000-default.conf

php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan migrate --force

exec apache2-foreground
