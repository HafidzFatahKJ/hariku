@echo off
rem Menjalankan HariKu: MariaDB, backend Laravel (port 8000), frontend Vue (port 5173).
cd /d "%~dp0"
set "MARIADB=C:\Program Files\MariaDB 13.1"
where php >nul 2>nul || (echo PHP tidak ditemukan. Buka ulang terminal atau pasang PHP dulu. & pause & exit /b 1)
where npm >nul 2>nul || (echo Node.js tidak ditemukan. Pasang Node.js dulu. & pause & exit /b 1)

netstat -ano | find ":3306 " | find "LISTENING" >nul
if errorlevel 1 (
    if exist "%MARIADB%\bin\mariadbd.exe" (
        start "HariKu - MariaDB" /min "%MARIADB%\bin\mariadbd.exe" "--defaults-file=%MARIADB%\data\my.ini" --console
        timeout /t 4 >nul
    ) else (
        echo MariaDB/MySQL belum berjalan. Nyalakan dulu ^(misalnya lewat XAMPP^), lalu jalankan ulang file ini.
        pause & exit /b 1
    )
)

start "HariKu - Backend" cmd /k "cd backend && php artisan serve --port=8000"
start "HariKu - Frontend" cmd /k "cd frontend && npm run dev -- --open"
