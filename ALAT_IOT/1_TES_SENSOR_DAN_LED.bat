@echo off
title [TES 3 SENSOR & 3 LED] - SMARTPARK ITH
color 0A
cd /d "%~dp0"
echo Memeriksa dan membersihkan port COM3...
taskkill /F /IM python.exe >nul 2>&1
timeout /t 1 /nobreak >nul
cls
python scripts\tes_3_sensor.py
echo.
pause
