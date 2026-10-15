@echo off
cd /d C:\laragon\www\kenya-payroll

:restart
echo [%date% %time%] Starting Dieterai Payroll email worker...
"C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" artisan queue:work database --queue=emails --sleep=3 --tries=3 --timeout=90 >> storage\logs\queue-worker.log 2>&1

echo [%date% %time%] Worker stopped. Restarting in 5 seconds...
timeout /t 5 /nobreak >nul
goto restart
