@echo off
call composer install || goto :end
if not exist .env (
  copy .env.example .env
  php artisan key:generate
)
php artisan serve
:end
pause
