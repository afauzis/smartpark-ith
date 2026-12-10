@echo off
title RESET PORT SERIAL COM3 - SMARTPARK ITH
color 0E
echo ====================================================================
echo             RESET PORT SERIAL COM3 (SMARTPARK ITH)
echo ====================================================================
echo.
echo Sedang membersihkan proses yang masih mengunci port COM3...
taskkill /F /IM python.exe >nul 2>&1
timeout /t 1 /nobreak >nul
echo.
echo [BERHASIL] Port COM3 sudah bersih dan siap digunakan kembali!
echo ====================================================================
echo.
pause

