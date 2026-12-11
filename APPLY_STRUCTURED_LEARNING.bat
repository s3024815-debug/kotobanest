@echo off
setlocal
cd /d C:\Users\akash\kotobanest_final

echo ============================================
echo KotobaNest Structured Learning Upgrade
echo ============================================

echo [1/5] Clearing Laravel caches...
php artisan optimize:clear
if errorlevel 1 goto error

echo [2/5] Running migrations...
php artisan migrate
if errorlevel 1 goto error

echo [3/5] Adding assignments, richer lesson content and final exam questions...
php artisan db:seed --class=StructuredLearningUpgradeSeeder
if errorlevel 1 goto error

echo [4/5] Building frontend assets...
call npm run build
if errorlevel 1 goto error

echo [5/5] Starting KotobaNest...
start "KotobaNest Laravel" cmd /k "cd /d C:\Users\akash\kotobanest_final && php artisan serve"
timeout /t 3 /nobreak >nul
start "" http://127.0.0.1:8000
exit /b 0

:error
echo.
echo Upgrade stopped because a command failed.
echo Read the error above and send it to ChatGPT.
pause
