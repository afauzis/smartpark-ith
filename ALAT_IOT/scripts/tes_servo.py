import clr
import time
import sys
from System.IO.Ports import SerialPort

print("=" * 65)
print("   TES MOTOR SERVO SG90 - PALANG PINTU GERBANG (SMARTPARK ITH)")
print("   Pin Sinyal: GPIO 15")
print("=" * 65)

def pilih_port_esp32():
    import winreg
    usb_candidates = []
    bth_ports = set()
    try:
        key = winreg.OpenKey(winreg.HKEY_LOCAL_MACHINE, r"HARDWARE\DEVICEMAP\SERIALCOMM")
        i = 0
        while True:
            try:
                dev_name, port_name, _ = winreg.EnumValue(key, i)
                p_up = port_name.upper()
                if "BTHMODEM" in dev_name.upper():
                    bth_ports.add(p_up)
                elif p_up != "COM1" and dev_name.upper() != r"\DEVICE\SERIAL0":
                    usb_candidates.append(p_up)
                i += 1
            except OSError:
                break
    except Exception:
        pass
    avail_ports = [p.upper() for p in SerialPort.GetPortNames()]
    if not usb_candidates:
        usb_candidates = [p for p in avail_ports if p != "COM1" and p not in bth_ports]
    usb_candidates = sorted(set(usb_candidates), key=lambda x: int(x.replace("COM", "")) if x.replace("COM", "").isdigit() else 99)
    if not usb_candidates:
        print("\n[ERROR FATAL] ESP32 TIDAK TERDETEKSI DI PORT USB LAPTOP!")
        input("\nTekan Enter untuk keluar...")
        sys.exit(1)
    if len(usb_candidates) == 1:
        return usb_candidates[0]
    default_p = usb_candidates[-1]
    print(f"\nTerdeteksi beberapa port: {', '.join(usb_candidates)}")
    pilih = input(f"Ketik nomor port ESP32 (contoh: 5 untuk COM5) atau Enter untuk [{default_p}]: ").strip().upper()
    if not pilih:
        return default_p
    return f"COM{pilih}" if pilih.isdigit() else pilih

target_port = pilih_port_esp32()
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
