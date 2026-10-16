@echo off
cd /d "C:\laragon\www\kenya-payroll"
"C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" artisan queue:work database --queue=emails,default --sleep=3 --tries=3 --timeout=60 --verbose >> "C:\laragon\www\kenya-payroll\storage\logs\queue-worker.log" 2>&1
