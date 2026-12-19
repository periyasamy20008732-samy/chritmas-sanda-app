#!/bin/sh
set -e

# Render gives the port in $PORT
PORT="${PORT:-10000}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

php artisan config:cache
php artisan view:cache
php artisan migrate --force

# first deploy only: set RUN_SEED=true in Render, then remove it
if [ "${RUN_SEED}" = "true" ]; then
    php artisan db:seed --force
fi

exec apache2-foreground