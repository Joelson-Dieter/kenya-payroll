@echo off
cd /d C:\laragon\www\kenya-payroll
"C:\laragon\bin\php\php-8.3.30\php.exe" artisan queue:work database --queue=reports,default --sleep=3 --timeout=900 --tries=1 --max-time=3600 >> storage\logs\queue-worker.log 2>&1
