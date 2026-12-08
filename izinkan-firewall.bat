@echo off
rem Mengizinkan perangkat di jaringan lokal membuka AUDrive (port 8000). Cukup dijalankan sekali.
rem Menghapus izin: netsh advfirewall firewall delete rule name="AUDrive LAN 8000"
net session >nul 2>&1
if errorlevel 1 (
    echo Meminta hak Administrator...
    powershell -NoProfile -Command "Start-Process -FilePath '%~f0' -Verb RunAs"
    exit /b
)
netsh advfirewall firewall delete rule name="AUDrive LAN 8000" >nul 2>&1
netsh advfirewall firewall add rule name="AUDrive LAN 8000" dir=in action=allow protocol=TCP localport=8000 remoteip=localsubnet profile=private,public
echo.
pause
