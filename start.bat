@echo off
chcp 65001 >nul
title Web Inventaris Tegal - Server Lokal
cd /d "%~dp0"

echo ============================================================
echo              WEB INVENTARIS TEGAL - LARAVEL 10
echo ============================================================
echo  URL    : http://127.0.0.1:8000
echo  Admin  : admin@inventaris.test / admin123
echo  User   : user@inventaris.test  / user123
echo ============================================================
echo  Tekan CTRL+C untuk menghentikan server.
echo ============================================================
echo.

start "" powershell -NoProfile -WindowStyle Hidden -Command "Start-Sleep -Seconds 3; Start-Process 'http://127.0.0.1:8000'"

php artisan serve --host=127.0.0.1 --port=8000
pause
