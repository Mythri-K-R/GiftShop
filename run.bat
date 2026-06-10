@echo off
title Ratna Graphix — Dev Server
echo ============================================================
echo  Ratna Graphix Gift Shop
echo  PHP Dev Server at http://localhost:8000
echo ============================================================
echo.
echo  IMPORTANT: Make sure XAMPP MySQL is running before visiting the site.
echo  First-time setup: http://localhost:8000/setup.php
echo  Admin panel:      http://localhost:8000/admin/
echo.
echo  Press Ctrl+C to stop the server.
echo.

:: Try to open browser
start "" "http://localhost:8000"

:: Prefer XAMPP PHP, fall back to system PHP
if exist "D:\xampp\php\php.exe" (
    "D:\xampp\php\php.exe" -S localhost:8000 -t "%~dp0"
) else if exist "C:\xampp\php\php.exe" (
    "C:\xampp\php\php.exe" -S localhost:8000 -t "%~dp0"
) else (
    php -S localhost:8000 -t "%~dp0"
)
pause
