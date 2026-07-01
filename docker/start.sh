#!/bin/sh
set -e

[ -f .env ] || cp .env.example .env

mkdir -p database storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache
touch database/database.sqlite

php artisan key:generate --force --no-interaction
php artisan optimize:clear
php artisan migrate --force --seed

exec php artisan serve --host=0.0.0.0 --port=8000
