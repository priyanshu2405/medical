#!/bin/sh
set -e
composer install
[ -f .env ] || { cp .env.example .env; php artisan key:generate; }
php artisan serve
