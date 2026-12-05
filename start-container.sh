#!/bin/sh
set -e

# Render assigns the service's port via PORT; Apache must listen on it.
if [ -z "$PORT" ]; then
    PORT=10000
fi

echo "Listen $PORT" > /etc/apache2/ports.conf
sed -ri "s!<VirtualHost \*:[0-9]+>!<VirtualHost *:$PORT>!" /etc/apache2/sites-available/000-default.conf

php artisan package:discover --ansi
php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan migrate --force

# Free tier has no Shell access, so seed the admin on every boot; the
# seeder is idempotent (updateOrCreate) and skips with a warning when
# ADMIN_EMAIL/ADMIN_PASSWORD are not set.
php artisan db:seed --class=AdminUserSeeder --force

exec apache2-foreground
