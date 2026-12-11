@echo off
setlocal
TITLE KotobaNest V2 - Install, Upgrade and Start
cd /d C:\Users\akash\kotobanest_final

IF NOT EXIST artisan (
  echo ERROR: artisan was not found in C:\Users\akash\kotobanest_final
  pause
  exit /b 1
)

echo ============================================
echo      KotobaNest V2 Platform Upgrade
echo ============================================

echo.
echo [1/9] Composer dependencies...
call composer install
if errorlevel 1 goto error

echo.
echo [2/9] Node dependencies...
call npm install
if errorlevel 1 goto error

echo.
echo [3/9] Clearing Laravel caches...
php artisan optimize:clear
if errorlevel 1 goto error

echo.
echo [4/9] Database migrations...
php artisan migrate --force
if errorlevel 1 goto error

echo.
echo [5/9] Safe base seed...
php artisan db:seed --force
if errorlevel 1 goto error

echo.
echo [6/9] Building N5-N1 curriculum, exams and placement bank...
php artisan kotobanest:upgrade
if errorlevel 1 goto error

echo.
echo [7/9] Dictionary import...
php artisan dictionary:import
if errorlevel 1 echo WARNING: Dictionary import failed. You can retry later.

echo.
echo [8/9] Kanji stroke-order font...
php artisan font:import-stroke-order
if errorlevel 1 echo WARNING: Stroke-order font import failed. You can retry later.

echo.
echo [9/9] Frontend production build...
call npm run build
if errorlevel 1 goto error

php artisan storage:link >nul 2>&1
php artisan optimize:clear

echo.
echo Starting KotobaNest...
start "KotobaNest Laravel" cmd /k "cd /d C:\Users\akash\kotobanest_final && php artisan serve"
timeout /t 3 /nobreak >nul
start "" http://127.0.0.1:8000
exit /b 0

:error
echo.
echo ============================================
echo ERROR: Upgrade stopped because a command failed.
echo Read the error above and send it to ChatGPT.
echo ============================================
pause
exit /b 1
