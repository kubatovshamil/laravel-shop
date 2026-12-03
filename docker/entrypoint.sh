#!/bin/sh
set -e

mkdir -p database storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache
touch database/database.sqlite

php artisan migrate --force --seed
php artisan cache:clear

exec "$@"
