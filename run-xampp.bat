@echo off
setlocal
cd /d "%~dp0"
title Alex Turner Portfolio - XAMPP Runner
echo ============================================================
echo  Alex Turner Portfolio - Laravel 11 + MySQL + Tailwind CSS
echo ============================================================
echo.
echo Before continuing, make sure:
echo   1. XAMPP Apache + MySQL are STARTED
echo   2. A MySQL database named  alex_portfolio  exists
echo      (create it in http://localhost/phpmyadmin)
echo   3. Composer is installed (https://getcomposer.org)
echo.
pause

where composer >nul 2>nul
if errorlevel 1 (
  echo [ERROR] Composer not found. Install it from https://getcomposer.org/download/ then run this again.
  pause
  exit /b 1
)

if not exist vendor (
  echo Installing Composer packages...
  call composer install --no-interaction
  if errorlevel 1 ( echo [ERROR] composer install failed. & pause & exit /b 1 )
)

if not exist .env (
  echo Creating .env from .env.example ...
  copy .env.example .env >nul
)

findstr /C:"APP_KEY=base64:" .env >nul
if errorlevel 1 (
  echo Generating application key...
  php artisan key:generate
)

echo Running migrations and seeders...
php artisan migrate --seed --force
if errorlevel 1 (
  echo.
  echo [ERROR] Migration failed. Check MySQL is running and database "alex_portfolio" exists,
  echo and that DB_USERNAME / DB_PASSWORD in .env are correct.
  pause
  exit /b 1
)

if not exist public\storage (
  echo Linking storage for uploaded images...
  php artisan storage:link
)

echo.
echo ============================================================
echo  Site:  http://localhost:8000
echo  Admin: http://localhost:8000/login
echo         admin@alex.local  (password: see README.md)
echo  Press Ctrl+C to stop the server.
echo ============================================================
start http://localhost:8000
php artisan serve --host=127.0.0.1 --port=8000
pause
