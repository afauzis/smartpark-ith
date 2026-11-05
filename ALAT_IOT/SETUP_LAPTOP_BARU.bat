@echo off
title INSTALL DEPENDENSI LAPTOP BARU - SMARTPARK ITH
color 0A
cd /d "%~dp0"
echo ====================================================================
echo        PERSIAPAN LAPTOP BARU / TEMAN UNTUK SMARTPARK ITH
echo ====================================================================
echo.
echo Script ini dijalankan HANYA SEKALI jika folder ini dipindahkan
echo ke laptop lain / laptop ujian yang belum pernah dipakai sebelumnya.
echo.
echo Syarat wajib: Laptop sudah terpasang Python (Centang 'Add to PATH').
echo.
echo Sedang memeriksa dan menginstall library yang dibutuhkan...
echo 1. pythonnet     (Koneksi port serial Windows USB ESP32)
echo 2. requests      (Koneksi internet Google Firebase Cloud)
echo 3. opencv-python (Computer Vision AI untuk Kamera Webcam EyeSec)
echo 4. numpy         (Pengolahan matriks citra plat nomor)
echo.
pip install pythonnet requests opencv-python numpy
echo.
echo ====================================================================
echo [SELESAI] Semua dependensi sistem sudah terpasang 100%!
echo Sekarang kamu bisa langsung klik file-file .bat lainnya tanpa IDE.
echo ====================================================================
pause
