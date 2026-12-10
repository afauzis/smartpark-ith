@echo off
title [SISTEM SMARTPARK LENGKAP] - ITH
color 0E
cd /d "%~dp0"
echo Memeriksa dan membersihkan port COM3...
taskkill /F /IM python.exe >nul 2>&1
timeout /t 1 /nobreak >nul
cls
python scripts\sistem_lengkap.py
echo.
pause
