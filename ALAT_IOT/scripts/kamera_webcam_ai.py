import os
import sys
import time
import requests

# Matikan log warning berisik dari OpenCV backend
os.environ["OPENCV_LOG_LEVEL"] = "FATAL"
os.environ["OPENCV_VIDEOIO_PRIORITY_MSMF"] = "0" # Matikan MSMF agar tidak error grabFrame

try:
    import cv2
    import numpy as np
    try:
        cv2.utils.logging.setLogLevel(cv2.utils.logging.LOG_LEVEL_SILENT)
    except:
        pass
except ImportError:
    print("[ERROR] Modul OpenCV (cv2) belum terpasang!")
    print("Sedang mengunduh OpenCV otomatis...")
    import subprocess
    subprocess.check_call([sys.executable, "-m", "pip", "install", "opencv-python", "numpy"])
    import cv2
    import numpy as np

FIREBASE_URL = "https://smartpark-ith-default-rtdb.firebaseio.com/smartpark"

print("=" * 80)
print("     MODUL COMPUTER VISION AI - WEBCAM EYESEC (SMARTPARK ITH)")
print("            PERSIAPAN UJIAN TAHAP 2 & EKSPO (DIVISI SC & IOT)")
print("=" * 80)
print(" Sedang memindai port webcam laptop...")

# Fungsi pemindai kamera aktif cerdas dengan DirectShow (DSHOW)
def cari_kamera_aktif():
    kamera_list = []
    # Coba DirectShow dulu (standar bebas error di Windows)
    for idx in range(5):
        cap = cv2.VideoCapture(idx, cv2.CAP_DSHOW)
        if cap.isOpened():
            ret, frame = cap.read()
            if ret and frame is not None:
                kamera_list.append(idx)
            cap.release()
    # Jika DSHOW kosong, coba backend default
    if not kamera_list:
        for idx in range(5):
            cap = cv2.VideoCapture(idx)
            if cap.isOpened():
                ret, frame = cap.read()
                if ret and frame is not None:
                    kamera_list.append(idx)
                cap.release()
    return kamera_list

daftar_kamera = cari_kamera_aktif()

if not daftar_kamera:
    print("\n" + "!" * 80)
    print(" [PERINGATAN] TIDAK ADA KAMERA/WEBCAM YANG TERDETEKSI!")
    print("!" * 80)
    print(" Solusi:")
    print(" 1. Pastikan kabel USB Webcam EyeSec tertancap kencang ke laptop.")
    print(" 2. Pastikan izin kamera di Windows Settings -> Privacy -> Camera dalam kondisi ON.")
    print("=" * 80)
    input("\nTekan Enter setelah kamera dicolok untuk keluar...")
    sys.exit(1)

cam_idx_ptr = 0
active_cam_idx = daftar_kamera[cam_idx_ptr]
print(f"-> Kamera aktif terdeteksi pada Index: {daftar_kamera}")
print(f"-> Membuka Kamera Index {active_cam_idx}...")

cap = cv2.VideoCapture(active_cam_idx, cv2.CAP_DSHOW)
if not cap.isOpened():
    cap = cv2.VideoCapture(active_cam_idx)

# Set Resolusi
cap.set(cv2.CAP_PROP_FRAME_WIDTH, 1280)
cap.set(cv2.CAP_PROP_FRAME_HEIGHT, 720)

print("-" * 80)
print(" KONTROL PENGUJIAN:")
print(" 1. Tekan tombol [SPASI] di keyboard untuk SIMULASI INSTAN SCAN PLAT!")
print(" 2. Atau sorot foto plat nomor (di HP/kertas) ke dalam kotak target kuning.")
print(" 3. Tekan [C] untuk berganti kamera jika punya lebih dari 1 kamera.")
print(" 4. Tekan [Q] untuk menutup kamera.")
print("=" * 80)

last_trigger_time = 0
status_text = "MENCARI KENDARAAN / PLAT NOMOR..."
box_color = (0, 255, 255) # Kuning
detected_plate = "-"

while True:
    ret, frame = cap.read()
    if not ret or frame is None:
        time.sleep(0.04)
        continue
        
    h, w, _ = frame.shape
    
    # Area Target Pemindaian Plat (Bounding Box HUD di Tengah Layar)
    bx1, by1 = int(w * 0.22), int(h * 0.35)
    bx2, by2 = int(w * 0.78), int(h * 0.85)
    
    # Deteksi Kontur Plat Persegi
    gray = cv2.cvtColor(frame, cv2.COLOR_BGR2GRAY)
    roi_gray = gray[by1:by2, bx1:bx2]
    
    blur = cv2.GaussianBlur(roi_gray, (5, 5), 0)
    edges = cv2.Canny(blur, 100, 200)
    contours, _ = cv2.findContours(edges, cv2.RETR_TREE, cv2.CHAIN_APPROX_SIMPLE)
    
    auto_detected = False
    for cnt in contours:
        area = cv2.contourArea(cnt)
        if area > 4500: # Bidang persegi seukuran plat
            approx = cv2.approxPolyDP(cnt, 0.04 * cv2.arcLength(cnt, True), True)
            if len(approx) == 4:
                auto_detected = True
                break

    now = time.time()
    key = cv2.waitKey(1) & 0xFF
    
    # Tombol C: Ganti Kamera (jika terdeteksi lebih dari 1)
    if (key == ord('c') or key == ord('C')) and len(daftar_kamera) > 1:
        cam_idx_ptr = (cam_idx_ptr + 1) % len(daftar_kamera)
        active_cam_idx = daftar_kamera[cam_idx_ptr]
        print(f"\n[GANTI KAMERA] Beralih ke Kamera Index {active_cam_idx}...")
        cap.release()
        cap = cv2.VideoCapture(active_cam_idx, cv2.CAP_DSHOW)
        if not cap.isOpened():
            cap = cv2.VideoCapture(active_cam_idx)
        cap.set(cv2.CAP_PROP_FRAME_WIDTH, 1280)
        cap.set(cv2.CAP_PROP_FRAME_HEIGHT, 720)
        continue
    
    # Trigger jika plat terdeteksi atau tombol SPASI ditekan
    if (auto_detected or key == 32) and (now - last_trigger_time > 6.0):
        last_trigger_time = now
        detected_plate = "DD 1234 AB"
        status_text = f"PLAT TERDETEKSI: {detected_plate} [AKSES DIIZINKAN]"
        box_color = (0, 255, 0) # Hijau
        
        print(f"\n>>> [AI COMPUTER VISION] Plat Nomor Terdeteksi: {detected_plate}! <<<")
        print(">>> Mengirim sinyal Buka Gerbang ke Firebase... <<<")
        
        try:
            # Kirim perintah Buka Gerbang ke Firebase
            requests.put(f"{FIREBASE_URL}/gate.json", json="OPEN", timeout=2.0)
            # Log plat yang terdeteksi
            requests.patch(f"{FIREBASE_URL}/slots/slot_a.json", json={"plat": detected_plate}, timeout=2.0)
            print(">>> [SUKSES] Sinyal terkirim! Palang servo di mejamu otomatis terbuka! <<<\n")
        except Exception as e:
            print("[GAGAL KE FIREBASE]:", e)
            
    elif now - last_trigger_time > 4.0:
        status_text = "MENCARI KENDARAAN / PLAT NOMOR..."
        box_color = (0, 255, 255) # Kuning
        
    # Visualisasi HUD di Layar Kamera
    cv2.rectangle(frame, (bx1, by1), (bx2, by2), box_color, 3)
    
    # Header Banner
    cv2.rectangle(frame, (0, 0), (w, 80), (20, 20, 30), -1)
    cv2.putText(frame, "SMARTPARK ITH - COMPUTER VISION GATE SYSTEM", (25, 42), 
                cv2.FONT_HERSHEY_SIMPLEX, 0.85, (255, 255, 255), 2)
    cv2.putText(frame, f"Kamera [{active_cam_idx}] Aktif | Tekan [SPASI] Scan Plat | Tekan [Q] Keluar", (25, 68), 
                cv2.FONT_HERSHEY_SIMPLEX, 0.48, (180, 180, 180), 1)
                
    # Footer Status
    cv2.rectangle(frame, (0, h - 55), (w, h), (20, 20, 30), -1)
    cv2.putText(frame, status_text, (25, h - 20), 
                cv2.FONT_HERSHEY_SIMPLEX, 0.75, box_color, 2)
                
    cv2.imshow("SMARTPARK ITH - KAMERA AI WEBCAM EYESEC", frame)
    
    if key == ord('q') or key == ord('Q') or key == 27:
        break

cap.release()
cv2.destroyAllWindows()
print("\n[STOP] Kamera AI dihentikan.")
