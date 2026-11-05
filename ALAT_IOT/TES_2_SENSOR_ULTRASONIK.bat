@echo off
title [TES 2 SENSOR ULTRASONIK] - SMARTPARK ITH
color 0B
cd /d "%~dp0"
echo Memeriksa dan membersihkan port serial...
taskkill /F /IM python.exe >nul 2>&1
timeout /t 1 /nobreak >nul
cls
python scripts\tes_2_sensor.py
echo.
pause

