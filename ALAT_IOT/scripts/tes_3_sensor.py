import clr
import time
import sys
from System.IO.Ports import SerialPort

print("=" * 85)
print("     MONITOR LIVE 3 SLOT PARKIR + 3 LAMPU LED (SMARTPARK ITH)")
print("=" * 85)
print(" Skema Sambungan Lengkap 3 Slot:")
print("  - Slot A : TRIG = Pin 19 | ECHO = Pin 23 | LED A = Pin 13")
print("  - Slot B : TRIG = Pin 18 | ECHO = Pin 5  | LED B = Pin 12")
print("  - Slot C : TRIG = Pin 17 | ECHO = Pin 16 | LED C = Pin 14")
print("  (VCC semua sensor/LED ke rel 3.3V, GND semua sensor/resistor ke rel GND)")
print("  (Dekatkan tangan < 10 cm ke salah satu sensor untuk menguji nyala LED)")
print("-" * 85)
print(" Tekan Ctrl+C di terminal ini untuk berhenti.")
print("=" * 85)

# 1. Cari port USB yang valid (Haram pakai COM1)
avail_ports = list(SerialPort.GetPortNames())
usb_ports = [p for p in avail_ports if p.upper() != "COM1"]

if not usb_ports:
    print("\n" + "!" * 85)
    print(" [ERROR FATAL] ESP32 TIDAK TERDETEKSI DI PORT USB LAPTOP!")
    print("!" * 85)
    print(f" Port terdeteksi saat ini : {avail_ports}")
    print(" Catatan: COM1 adalah port internal motherboard laptop (BUKAN ESP32).")
    print(" Pastikan kabel USB ESP32 tertancap kencang ke laptop.")
    print("=" * 85)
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

# Reset REPL
time.sleep(0.8)
sp.Write("\x03\x03\r\n")
time.sleep(0.3)
_ = sp.ReadExisting()

# MicroPython Code untuk 3 Sensor Ultrasonik + 3 LED
code = r"""from machine import Pin, time_pulse_us
import time

# Inisialisasi Slot A
trig1 = Pin(19, Pin.OUT)
echo1 = Pin(23, Pin.IN, Pin.PULL_DOWN)
led_a = Pin(13, Pin.OUT)

# Inisialisasi Slot B
trig2 = Pin(18, Pin.OUT)
echo2 = Pin(5, Pin.IN, Pin.PULL_DOWN)
led_b = Pin(12, Pin.OUT)

# Inisialisasi Slot C
trig3 = Pin(17, Pin.OUT)
echo3 = Pin(16, Pin.IN, Pin.PULL_DOWN)
led_c = Pin(14, Pin.OUT)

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
    # 1. Baca Slot A
    j1 = baca_jarak(trig1, echo1)
    st1 = "TERISI" if (1.0 <= j1 < 10.0) else "KOSONG"
    led_a.value(1 if st1 == "TERISI" else 0)
    time.sleep_ms(30)
    
    # 2. Baca Slot B
    j2 = baca_jarak(trig2, echo2)
    st2 = "TERISI" if (1.0 <= j2 < 10.0) else "KOSONG"
    led_b.value(1 if st2 == "TERISI" else 0)
    time.sleep_ms(30)
    
    # 3. Baca Slot C
    j3 = baca_jarak(trig3, echo3)
    st3 = "TERISI" if (1.0 <= j3 < 10.0) else "KOSONG"
    led_c.value(1 if st3 == "TERISI" else 0)
    
    # Status Teks Lampu
    la = "ON " if st1 == "TERISI" else "OFF"
    lb = "ON " if st2 == "TERISI" else "OFF"
    lc = "ON " if st3 == "TERISI" else "OFF"
    
    # Sisa Slot
    isi = (1 if st1 == "TERISI" else 0) + (1 if st2 == "TERISI" else 0) + (1 if st3 == "TERISI" else 0)
    sisa = 3 - isi
    
    print(f"A:{j1:4.1f}cm[{st1:6s}|{la}] | B:{j2:4.1f}cm[{st2:6s}|{lb}] | C:{j3:4.1f}cm[{st3:6s}|{lc}] || SISA:{sisa}/3")
    time.sleep(0.3)
"""

# Kirim ke ESP32 via Paste Mode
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
    # Matikan semua LED saat stop
    cleanup_code = "from machine import Pin\nPin(13, Pin.OUT).value(0)\nPin(12, Pin.OUT).value(0)\nPin(14, Pin.OUT).value(0)\n"
    sp.Write(cleanup_code)
    sp.Close()
    print("\n[STOP] Pengujian 3 sensor + 3 LED dihentikan. Semua LED dimatikan.")
