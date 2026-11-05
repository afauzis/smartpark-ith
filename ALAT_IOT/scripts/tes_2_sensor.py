import clr
import time
import sys
from System.IO.Ports import SerialPort

print("=" * 70)
print("     MONITOR LIVE 2 SLOT PARKIR + 2 LED (SMARTPARK ITH)")
print("=" * 70)
print(" Pin Sambungan:")
print("  - Slot A : TRIG = Pin 19 | ECHO = Pin 23 | LED A = Pin 13")
print("  - Slot B : TRIG = Pin 18 | ECHO = Pin 5  | LED B = Pin 12")
print("  (Dekatkan tangan < 10 cm ke tiap sensor untuk melihat LED nyala)")
print("-" * 70)
print(" Tekan Ctrl+C untuk berhenti.")
print("=" * 70)

# 1. Cari port USB yang valid (Haram pakai COM1)
avail_ports = list(SerialPort.GetPortNames())
usb_ports = [p for p in avail_ports if p.upper() != "COM1"]

if not usb_ports:
    print("\n" + "!" * 70)
    print(" [ERROR] ESP32 TIDAK TERDETEKSI DI PORT USB LAPTOP!")
    print("!" * 70)
    print(f" Port terdeteksi saat ini : {avail_ports}")
    print(" Catatan: COM1 adalah port internal laptop (BUKAN ESP32).")
    print("=" * 70)
    input("\nTekan Enter untuk keluar...")
    sys.exit(1)

target_port = "COM3" if "COM3" in usb_ports else usb_ports[0]
print(f"-> Terhubung ke ESP32 pada port: {target_port}")

sp = SerialPort(target_port, 115200)
sp.ReadTimeout = 2000
sp.WriteTimeout = 2000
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

code = r"""from machine import Pin, time_pulse_us
import time

# Slot A: Ultrasonik Pin 19/23 | LED Pin 13
trig1 = Pin(19, Pin.OUT)
echo1 = Pin(23, Pin.IN, Pin.PULL_DOWN)
led_a = Pin(13, Pin.OUT)

# Slot B: Ultrasonik Pin 18/5 | LED Pin 12
trig2 = Pin(18, Pin.OUT)
echo2 = Pin(5, Pin.IN, Pin.PULL_DOWN)
led_b = Pin(12, Pin.OUT)

def baca_jarak(trig, echo):
    trig.value(0)
    time.sleep_us(2)
    trig.value(1)
    time.sleep_us(10)
    trig.value(0)
    
    d = time_pulse_us(echo, 1, 30000)
    if d <= 0:
        return 999.0
    return (d * 0.0343) / 2.0

while True:
    j1 = baca_jarak(trig1, echo1)
    st1 = "TERISI" if (1.0 <= j1 < 10.0) else "KOSONG"
    led_a.value(1 if st1 == "TERISI" else 0)
    
    time.sleep_ms(30)
    
    j2 = baca_jarak(trig2, echo2)
    st2 = "TERISI" if (1.0 <= j2 < 10.0) else "KOSONG"
    led_b.value(1 if st2 == "TERISI" else 0)
    
    lampu_a = "ON " if st1 == "TERISI" else "OFF"
    lampu_b = "ON " if st2 == "TERISI" else "OFF"
    
    print(f"SLOT A: {j1:4.1f}cm [{st1:6s}] LED:{lampu_a}  ||  SLOT B: {j2:4.1f}cm [{st2:6s}] LED:{lampu_b}")
    time.sleep(0.3)
"""

sp.Write("\x05")
time.sleep(0.1)
for line in code.splitlines():
    sp.Write(line + "\r\n")
    time.sleep(0.015)
sp.Write("\x04")
time.sleep(0.3)
_ = sp.ReadExisting()

try:
    while True:
        chunk = sp.ReadExisting()
        if chunk:
            sys.stdout.write(chunk)
            sys.stdout.flush()
        time.sleep(0.05)
except KeyboardInterrupt:
    sp.Write("\x03\x03\r\n")
    sp.Close()
    print("\n[STOP] Pengujian dihentikan.")
