@echo off
title UPLOAD SEMUA KODE KE GITHUB SMARTPARK-ITH
color 0B
cd /d "D:\SEMESTER 5\PTC\smartpark-ith-main"
echo ====================================================================
echo      UPLOAD KODE LENGKAP KE GITHUB (SMARTPARK ITH)
echo      Target: https://github.com/afauzis/smartpark-ith
echo ====================================================================
echo.
echo [1/3] Menyalin file ALAT_IOT terbaru ke dalam folder projek utama...
xcopy /E /I /Y "D:\SEMESTER 5\PTC\ALAT_IOT" "D:\SEMESTER 5\PTC\smartpark-ith-main\ALAT_IOT" >nul 2>&1

echo [2/3] Menyiapkan commit Git...
git add .
git commit -m "feat: update sistem IoT Smart Parking, ESP32 firmware, 3 slot ultrasonik, 3 LED, servo gate, Firebase sync, dan AI webcam" >nul 2>&1

echo [3/3] Mengunggah ke GitHub...
echo.
echo Catatan: Jika jendela browser muncul otomatis, silakan klik
echo 'Authorize GitCredentialManager' / Sign in ke akun GitHub kamu.
echo.

git push -u origin main

if %errorlevel% neq 0 (
    echo.
    echo --------------------------------------------------------------------
    echo [INFO] Menyelaraskan dengan branch remote (merge)...
    git pull origin main --allow-unrelated-histories --no-edit
    git push -u origin main
)

echo.
echo ====================================================================
echo [SELESAI] Buka repositori: https://github.com/afauzis/smartpark-ith
echo ====================================================================
pause

