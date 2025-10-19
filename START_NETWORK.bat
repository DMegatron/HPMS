@echo off
echo ========================================
echo  HPMS - Local Network Server
echo ========================================
echo.
echo Starting Laravel server on: http://192.168.1.40:8000
echo Starting Vite dev server on: http://192.168.1.40:5173
echo.
echo Access from any device on your network using:
echo   http://192.168.1.40:8000
echo.
echo Press Ctrl+C to stop both servers
echo ========================================
echo.

start cmd /k "cd /d %~dp0 && php artisan serve --host=0.0.0.0 --port=8000"
start cmd /k "cd /d %~dp0 && npm run dev"

echo.
echo Both servers started in separate windows!
echo Close this window or press any key to exit...
pause >nul
