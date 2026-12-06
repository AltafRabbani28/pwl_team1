#!/bin/sh
set -e

php artisan storage:link || true
php artisan migrate --force
php artisan db:sync-sequences
php artisan db:seed --force
php artisan db:sync-sequences
php artisan optimize:clear
php artisan optimize

exec frankenphp run --config /etc/caddy/Caddyfile
