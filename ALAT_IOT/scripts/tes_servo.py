import clr
import time
import sys
from System.IO.Ports import SerialPort

print("=" * 65)
print("   TES MOTOR SERVO SG90 - PALANG PINTU GERBANG (SMARTPARK ITH)")
print("   Pin Sinyal: GPIO 15")
print("=" * 65)

avail_ports = list(SerialPort.GetPortNames())
usb_ports = [p for p in avail_ports if p.upper() != "COM1"]

if not usb_ports:
    print("\n" + "!" * 65)
    print(" [ERROR FATAL] ESP32 TIDAK TERDETEKSI DI PORT USB LAPTOP!")
    print("!" * 65)
    print(f" Port terdeteksi saat ini : {avail_ports}")
    print(" Catatan: COM1 adalah port internal laptop (BUKAN ESP32).")
    print("\nPENYEBAB & SOLUSI:")
    print(" 1. Kabel USB kendor/belum nancap rapat -> Colok ulang kabel USB.")
    print(" 2. Kabel yang dipakai HANYA KABEL CASAN (tidak ada jalur data).")
    print("    Gunakan kabel USB Data (yang bisa transfer file).")
    print(" 3. Coba pindahkan kabel USB ke lubang colokan laptop yang lain.")
    print(" 4. Pastikan lampu indikator merah di board ESP32 menyala.")
    print("=" * 65)
    input("\nTekan Enter setelah kabel diperbaiki untuk keluar...")
    sys.exit(1)

target_port = "COM3" if "COM3" in usb_ports else usb_ports[0]
print(f"-> Berhasil mendeteksi ESP32 di port: {target_port}")

sp = SerialPort(target_port, 115200)
sp.ReadTimeout = 2000
sp.WriteTimeout = 2000
sp.DtrEnable = False
sp.RtsEnable = False
try:
    sp.Open()
except Exception as e:
    print(f"\n[GAGAL BUKA PORT {target_port}]: {e}")
    print("Pastikan kabel USB ESP32 tertancap dan tidak ada program lain yang memakai port ini!")
    input("\nTekan Enter untuk keluar...")
    sys.exit(1)

time.sleep(1.0)
sp.Write("\x03\x03\r\n")
time.sleep(0.3)
_ = sp.ReadExisting()

code = r"""from machine import Pin, PWM
import time

servo = PWM(Pin(15), freq=50)

def set_sudut(derajat):
    min_u16 = 1638
    max_u16 = 8192
    u16 = int(min_u16 + (max_u16 - min_u16) * (derajat / 180.0))
    try:
        servo.duty_u16(u16)
    except:
        servo.duty(int(u16 / 64))

print("1. Menutup Palang Gerbang (0 Derajat)...")
set_sudut(0)
time.sleep(1.5)

print("2. MEMBUKA Palang Gerbang (90 Derajat) - Mobil Masuk...")
set_sudut(90)
time.sleep(2.5)

print("3. MENUTUP KEMBALI Palang Gerbang (0 Derajat)...")
set_sudut(0)
time.sleep(1.5)

try:
    servo.duty_u16(0)
except:
    servo.duty(0)

print("[SUKSES] Pengujian Motor Servo SG90 Selesai 100%!")
"""

sp.Write("\x05")
time.sleep(0.1)
for line in code.splitlines():
    sp.Write(line + "\r\n")
    time.sleep(0.015)
sp.Write("\x04")

for _ in range(16):
    time.sleep(0.5)
    chunk = sp.ReadExisting()
    if chunk:
        print(chunk, end="", flush=True)

sp.Close()
