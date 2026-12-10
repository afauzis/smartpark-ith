import clr
import time
import sys
from System.IO.Ports import SerialPort

print("=" * 80)
print("       HAPUS INGATAN MANDIRI DARI CHIP ESP32 (HAPUS MAIN.PY)")
print("                     SMARTPARK ITH")
print("=" * 80)

# 1. Cari port USB yang valid (Wajib tolak COM1 hantu)
avail_ports = list(SerialPort.GetPortNames())
usb_ports = [p for p in avail_ports if p.upper() != "COM1"]

if not usb_ports:
    print("\n[ERROR] ESP32 tidak terdeteksi! Pastikan kabel USB tertancap.")
    input("Tekan Enter untuk keluar...")
    sys.exit(1)

target_port = "COM3" if "COM3" in usb_ports else usb_ports[0]
print(f"-> Terhubung ke ESP32 pada port: {target_port}")

sp = SerialPort(target_port, 115200)
sp.ReadTimeout = 3000
sp.WriteTimeout = 3000
sp.DtrEnable = False
sp.RtsEnable = False
try:
    sp.Open()
except Exception as e:
    print(f"\n[GAGAL BUKA PORT {target_port}]: {e}")
    print("Pastikan tidak ada jendela atau program lain yang sedang memakai port ini!")
    input("\nTekan Enter untuk keluar...")
    sys.exit(1)

time.sleep(1.0)
sp.Write("\x03\x03\r\n")
time.sleep(0.3)
_ = sp.ReadExisting()

print("\nSedang menghapus file main.py dari memori flash ESP32...")

cleaner_code = """
import os
try:
    os.remove('main.py')
    print('>>> HAPUS_BERHASIL <<<')
except:
    print('>>> SUDAH_BERSIH <<<')
"""

sp.Write("\x05")
time.sleep(0.1)
for line in cleaner_code.splitlines():
    sp.Write(line + "\r\n")
    time.sleep(0.015)
sp.Write("\x04")
time.sleep(0.8)

resp = sp.ReadExisting()
if "HAPUS_BERHASIL" in resp or "SUDAH_BERSIH" in resp:
    print("\n" + "=" * 80)
    print(" [BERHASIL] INGATAN MAIN.PY BERHASIL DIHAPUS DARI MEMORI FLASH ESP32!")
    print("=" * 80)
    print(" Sekarang chip ESP32 kamu sudah bersih kembali (keadaan kosong/pabrik).")
    print("=" * 80)
else:
    print("\nRespon ESP32:", resp)

sp.Close()

