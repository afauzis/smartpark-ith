@echo off
title [TES GERBANG SERVO] - SMARTPARK ITH
color 0B
cd /d "%~dp0"
echo Memeriksa dan membersihkan port COM3...
taskkill /F /IM python.exe >nul 2>&1
timeout /t 1 /nobreak >nul
cls
python scripts\tes_servo.py
echo.
pause
