@echo off
title [KAMERA AI COMPUTER VISION] - WEBCAM EYESEC SMARTPARK ITH
color 0A
cd /d "%~dp0"
echo ====================================================================
echo        MEMULAI MODUL KAMERA AI COMPUTER VISION (WEBCAM EYESEC)
echo ====================================================================
echo.
echo Memeriksa modul OpenCV...
python -c "import cv2" 2>nul || (
    echo Menginstall pustaka OpenCV untuk kamera...
    pip install opencv-python numpy
)
echo.
echo Membuka kamera webcam EyeSec...
python scripts\kamera_webcam_ai.py
echo.
pause

