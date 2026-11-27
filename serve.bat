@echo off
REM Menjalankan server pengembangan dengan batas unggah 10 MB
REM (php artisan serve memakai php.ini CLI yang sering hanya 2 MB).
cd /d "%~dp0public"
echo Server berjalan di http://127.0.0.1:8000  (tekan Ctrl+C untuk berhenti)
php -d upload_max_filesize=10M -d post_max_size=12M -S 127.0.0.1:8000 ..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php
