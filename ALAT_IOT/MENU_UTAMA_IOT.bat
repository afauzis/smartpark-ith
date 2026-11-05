@echo off
title PUSAT SISTEM SMARTPARK ITH - PERSIAPAN UJIAN TAHAP 2
:menu
cls
color 0F
echo ====================================================================
echo    SMARTPARK ITH - PUSAT PENGUJIAN LENGKAP UJIAN TAHAP 2 & EKSPO
echo                   (IoT, Computer Vision, Firebase)
echo ====================================================================
echo.
echo   --- SISTEM UTAMA INTEGRASI (DEMO UJIAN) ---
echo   [1] Jalankan SINKRONISASI LIVE FIREBASE (ESP32 ^<---^> Web Cloud)
echo   [2] Buka Portal Website SmartPark ITH di Browser
echo   [3] Aktifkan KAMERA AI WEBCAM EYESEC (Computer Vision / Baca Plat)
echo   [4] Jalankan SISTEM OFFLINE LENGKAP (3 Slot + 3 LED + Servo + LDR)
echo.
echo   --- FIRMWARE MANDIRI ESP32 (TANPA PC) ---
echo   [5] FLASH FIRMWARE MANDIRI KE CHIP ESP32 (Tanam main.py)
echo   [6] HAPUS INGATAN DARI CHIP ESP32 (Kembalikan ke Kondisi Pabrik)
echo.
echo   --- MENU PENGUJIAN UNIT (TROUBLESHOOTING) ---
echo   [7] Tes 3 Sensor Ultrasonik HC-SR04 + 3 Lampu LED
echo   [8] Tes Motor Servo Palang Gerbang SG90 (0 - 90 - 0 deg)
echo.
echo   --- PEMELIHARAAN SISTEM ---
echo   [0] Reset / Bebaskan Port COM Serial (Jika Macet / Access Denied)
echo   [F] Buka Folder Projek di File Explorer
echo   [X] Keluar
echo.
echo ====================================================================
set /p pilihan="Pilih menu [0-8, F, X] lalu tekan Enter: "

if /i "%pilihan%"=="1" (
    cls
    taskkill /F /IM python.exe >nul 2>&1
    timeout /t 1 /nobreak >nul
    python scripts\firebase_sync.py
    pause
    goto menu
)
if /i "%pilihan%"=="2" (
    start "" "%~dp0web\index.html"
    goto menu
)
if /i "%pilihan%"=="3" (
    cls
    python scripts\kamera_webcam_ai.py
    pause
    goto menu
)
if /i "%pilihan%"=="4" (
    cls
    taskkill /F /IM python.exe >nul 2>&1
    timeout /t 1 /nobreak >nul
    python scripts\sistem_lengkap.py
    pause
    goto menu
)
if /i "%pilihan%"=="5" (
    cls
    taskkill /F /IM python.exe >nul 2>&1
    timeout /t 1 /nobreak >nul
    python scripts\flash_esp32_main.py
    pause
    goto menu
)
if /i "%pilihan%"=="6" (
    cls
    taskkill /F /IM python.exe >nul 2>&1
    timeout /t 1 /nobreak >nul
    python scripts\hapus_ingatan_esp32.py
    pause
    goto menu
)
if /i "%pilihan%"=="7" (
    cls
    taskkill /F /IM python.exe >nul 2>&1
    timeout /t 1 /nobreak >nul
    python scripts\tes_3_sensor.py
    pause
    goto menu
)
if /i "%pilihan%"=="8" (
    cls
    taskkill /F /IM python.exe >nul 2>&1
    timeout /t 1 /nobreak >nul
    python scripts\tes_servo.py
    pause
    goto menu
)
if /i "%pilihan%"=="0" (
    cls
    echo Sedang membersihkan port serial...
    taskkill /F /IM python.exe >nul 2>&1
    timeout /t 1 /nobreak >nul
    echo.
    echo [BERHASIL] Port serial sudah bersih dan siap dipakai!
    pause
    goto menu
)
if /i "%pilihan%"=="F" (
    start explorer "%~dp0"
    goto menu
)
if /i "%pilihan%"=="X" (
    exit
)

goto menu
