@echo off
title FLASH FIRMWARE MANDIRI KE ESP32 - SMARTPARK ITH
color 0E
cd /d "%~dp0"
echo Memeriksa dan membersihkan port serial...
taskkill /F /IM python.exe >nul 2>&1
timeout /t 1 /nobreak >nul
cls
python scripts\flash_esp32_main.py
echo.
pause

