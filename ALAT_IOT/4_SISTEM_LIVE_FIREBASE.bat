@echo off
title [SINKRONISASI LIVE FIREBASE] - SMARTPARK ITH
color 0E
cd /d "%~dp0"
echo Memeriksa dan membersihkan port COM3...
taskkill /F /IM python.exe >nul 2>&1
timeout /t 1 /nobreak >nul
cls
python scripts\firebase_sync.py
echo.
pause

