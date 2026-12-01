@echo off
rem Menyalakan XAMPP (MySQL + Apache) dan semua proses AUDrive.
rem Matikan dengan stop-audrive.bat.
setlocal
title Start AUDrive
set "ROOT=%~dp0"
set "XAMPP=C:\xampp"

echo ===== Menyalakan AUDrive =====

for %%P in (php npm py) do (
    where %%P >nul 2>&1 || (echo [GAGAL] Perintah "%%P" tidak ditemukan. & goto :akhir)
)
if not exist "%XAMPP%\mysql_start.bat" (echo [GAGAL] XAMPP tidak ditemukan di %XAMPP%. & goto :akhir)

rem --- MySQL ---
call :portAktif 3306
if not errorlevel 1 (
    echo [OK]    MySQL sudah berjalan
) else (
    echo [START] MySQL
    start "XAMPP MySQL" /MIN /D "%XAMPP%" cmd /c "%XAMPP%\mysql_start.bat"
    call :tunggu 3306
    if errorlevel 1 (echo [GAGAL] MySQL tidak menyala. Cek XAMPP Control Panel. & goto :akhir)
)

rem --- Apache ---
tasklist /FI "IMAGENAME eq httpd.exe" 2>nul | find /I "httpd.exe" >nul
if not errorlevel 1 (
    echo [OK]    Apache sudah berjalan
) else (
    echo [START] Apache
    start "XAMPP Apache" /MIN /D "%XAMPP%" cmd /c "%XAMPP%\apache_start.bat"
)

rem --- Proses aplikasi, masing-masing di jendela sendiri ---
call :jalankan SERVE    "%ROOT%."          "php artisan serve"
call :jalankan VITE     "%ROOT%."          "npm run dev"
call :jalankan QUEUE    "%ROOT%."          "php artisan queue:work"
call :jalankan SCHEDULE "%ROOT%."          "php artisan schedule:work"
call :jalankan AI       "%ROOT%ai-service" "py -m uvicorn main:app --host 127.0.0.1 --port 8001"

echo.
echo Aplikasi   : http://localhost:8000
echo Staf/Owner : http://localhost:8000/internal/login
echo AI service : http://127.0.0.1:8001/health
echo phpMyAdmin : http://localhost/phpmyadmin
echo.
echo Lima jendela diminimalkan di taskbar. Bila ada yang error, buka jendelanya.
goto :akhir

:jalankan
rem %1 = penanda, %2 = folder, %3 = perintah
powershell -NoProfile -Command "if (Get-CimInstance Win32_Process | Where-Object Name -eq 'cmd.exe' | Where-Object CommandLine -like '*AUDRIVE_WIN_%~1 *') { exit 0 } else { exit 1 }"
if not errorlevel 1 (
    echo [OK]    %~3 sudah berjalan
    exit /b 0
)
echo [START] %~3
start "AUDRIVE %~1" /MIN /D %2 cmd /k "title AUDRIVE_WIN_%~1 & %~3"
exit /b 0

:portAktif
powershell -NoProfile -Command "if (Get-NetTCPConnection -State Listen -LocalPort %1 -ErrorAction SilentlyContinue) { exit 0 } else { exit 1 }"
exit /b %errorlevel%

:tunggu
for /L %%I in (1,1,30) do (
    call :portAktif %1
    if not errorlevel 1 exit /b 0
    ping -n 2 127.0.0.1 >nul
)
exit /b 1

:akhir
echo.
pause
