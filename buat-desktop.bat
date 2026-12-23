@echo off
rem ======================================================================
rem  Membuat aplikasi desktop HariKu dengan NW.js (sama seperti Praktikum 13)
rem
rem  Langkahnya:
rem   1. Build project Vue  -> menghasilkan folder frontend\dist
rem   2. Acak kode JS di folder dist (obfuscate, Praktikum 7)
rem   3. Salin NW.js (jenis Binary) ke folder HariKu-Desktop
rem   4. Salin folder dist dan file manifest package.json ke dalamnya
rem   5. Bungkus jadi HariKu-Desktop.zip (aplikasi PORTABLE, tanpa instalasi)
rem
rem  Hasil: buka HariKu-Desktop\nw.exe
rem ======================================================================
cd /d "%~dp0"

rem Lokasi NW.js. Bisa diganti: buat-desktop.bat "C:\lokasi\nwjs"
set "NWJS=%~dp0nwjs"
if not "%~1"=="" set "NWJS=%~1"
set "HASIL=HariKu-Desktop"

if not exist "%NWJS%\nw.exe" (
    echo NW.js tidak ditemukan di "%NWJS%"
    echo Contoh: buat-desktop.bat "C:\lokasi\nwjs-v0.118.0-win-x64"
    pause
    exit /b 1
)

echo [1/5] Build project Vue (npm run build)...
cd frontend
call npm run build
if errorlevel 1 (
    echo Build gagal.
    pause
    exit /b 1
)

echo [2/5] Mengacak kode JS (npm run obfuscate)...
call npm run obfuscate
if errorlevel 1 (
    echo Obfuscate gagal. Coba jalankan npm install di folder frontend.
    pause
    exit /b 1
)
cd ..

echo [3/5] Menyalin NW.js ke folder %HASIL% ...
rem /XD dist dan /XF package.json: isi contoh praktikum tidak ikut disalin
robocopy "%NWJS%" "%HASIL%" /E /NFL /NDL /NJH /NJS /XD dist /XF package.json >nul

echo [4/5] Menyalin dist dan manifest package.json ...
if exist "%HASIL%\dist" rmdir /s /q "%HASIL%\dist"
robocopy "frontend\dist" "%HASIL%\dist" /E /NFL /NDL /NJH /NJS >nul
copy /y "frontend\nw-package.json" "%HASIL%\package.json" >nul

echo [5/5] Membuat %HASIL%.zip (versi portable) ...
if exist "%HASIL%.zip" del "%HASIL%.zip"
powershell -NoProfile -Command "Compress-Archive -Path '%HASIL%' -DestinationPath '%HASIL%.zip'"

echo.
echo Selesai!
echo  - Jalankan aplikasi : %HASIL%\nw.exe
echo  - Versi portable    : %HASIL%.zip (ekstrak lalu buka nw.exe)
echo Ingat: backend Laravel dan MySQL harus sudah dinyalakan (jalankan.bat).
pause
