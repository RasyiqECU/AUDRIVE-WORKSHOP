@echo off
rem Mematikan proses AUDrive yang dinyalakan start-audrive.bat, lalu MySQL dan Apache.
setlocal
title Stop AUDrive
set "ROOT=%~dp0"
set "XAMPP=C:\xampp"

echo ===== Mematikan AUDrive =====

rem Hanya jendela berpenanda AUDRIVE_WIN_ beserta turunannya; program lain tidak disentuh
powershell -NoProfile -Command "$p = @(Get-CimInstance Win32_Process | Where-Object Name -eq 'cmd.exe' | Where-Object CommandLine -like '*AUDRIVE_WIN_*'); $p | ForEach-Object { taskkill /T /F /PID $_.ProcessId | Out-Null }; Write-Host ('[STOP]  ' + $p.Count + ' proses aplikasi (serve, vite, queue, schedule, AI)')"

rem Sisa file ini membuat tampilan mencari Vite yang sudah mati
if exist "%ROOT%public\hot" del /q "%ROOT%public\hot"

rem MySQL dimatikan secara bersih agar datanya aman
tasklist /FI "IMAGENAME eq mysqld.exe" 2>nul | find /I "mysqld.exe" >nul
if errorlevel 1 (
    echo [OK]    MySQL sudah mati
) else (
    "%XAMPP%\mysql\bin\mysqladmin.exe" -u root shutdown
    if errorlevel 1 (echo [GAGAL] MySQL tidak bisa dimatikan. Matikan lewat XAMPP Control Panel.) else (echo [STOP]  MySQL)
)

tasklist /FI "IMAGENAME eq httpd.exe" 2>nul | find /I "httpd.exe" >nul
if errorlevel 1 (
    echo [OK]    Apache sudah mati
) else (
    taskkill /F /IM httpd.exe >nul 2>&1
    if errorlevel 1 (echo [GAGAL] Apache tidak bisa dimatikan. Coba jalankan sebagai Administrator.) else (echo [STOP]  Apache)
)

echo.
pause
