@echo off
title HAPUS INGATAN MANDIRI DARI ESP32 - SMARTPARK ITH
color 0C
cd /d "%~dp0"
echo Memeriksa dan membersihkan port serial...
taskkill /F /IM python.exe >nul 2>&1
timeout /t 1 /nobreak >nul
cls
python scripts\hapus_ingatan_esp32.py
echo.
pause

