import clr
import time
import sys
from System.IO.Ports import SerialPort

print("=" * 85)
print("     MONITOR LIVE 3 SLOT PARKIR + 3 LAMPU LED (SMARTPARK ITH)")
print("           [DILENGKAPI FILTER MEDIAN ANTI-KEDAP-KEDIP]")
print("=" * 85)
print(" Skema Sambungan Lengkap 3 Slot:")
print("  - Slot A : TRIG = Pin 19 | ECHO = Pin 23 | LED A = Pin 13")
print("  - Slot B : TRIG = Pin 18 | ECHO = Pin 5  | LED B = Pin 12")
print("  - Slot C : TRIG = Pin 17 | ECHO = Pin 16 | LED C = Pin 14")
print("-" * 85)
print(" Tekan Ctrl+C di terminal ini untuk berhenti.")
print("=" * 85)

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
        print(f" Port terbaca: {avail_ports}")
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
    print("Pastikan Thonny IDE atau terminal lain sudah ditutup!")
    input("\nTekan Enter untuk keluar...")
    sys.exit(1)

time.sleep(0.5)
sp.Write("\x03\x03\r\n")
time.sleep(0.3)
_ = sp.ReadExisting()

code = r"""from machine import Pin, time_pulse_us
import time

trig1 = Pin(19, Pin.OUT); echo1 = Pin(23, Pin.IN, Pin.PULL_DOWN); led_a = Pin(13, Pin.OUT)
trig2 = Pin(18, Pin.OUT); echo2 = Pin(5, Pin.IN, Pin.PULL_DOWN);  led_b = Pin(12, Pin.OUT)
trig3 = Pin(17, Pin.OUT); echo3 = Pin(16, Pin.IN, Pin.PULL_DOWN); led_c = Pin(14, Pin.OUT)

def baca_jarak_stabil(trig, echo):
    vals = []
    for _ in range(3):
        trig.value(0)
        time.sleep_us(2)
        trig.value(1)
        time.sleep_us(10)
        trig.value(0)
        d = time_pulse_us(echo, 1, 25000)
        if d > 0:
            vals.append((d * 0.0343) / 2.0)
        time.sleep_ms(8)
    if not vals:
        return 999.0
    vals.sort()
    return vals[len(vals) // 2]

st1_terisi = False
st2_terisi = False
st3_terisi = False

while True:
    j1 = baca_jarak_stabil(trig1, echo1)
    if not st1_terisi and (1.0 <= j1 <= 12.0): st1_terisi = True
    elif st1_terisi and (j1 > 15.0 or j1 < 1.0): st1_terisi = False
    led_a.value(1 if st1_terisi else 0)
    time.sleep_ms(15)
    
    j2 = baca_jarak_stabil(trig2, echo2)
    if not st2_terisi and (1.0 <= j2 <= 12.0): st2_terisi = True
    elif st2_terisi and (j2 > 15.0 or j2 < 1.0): st2_terisi = False
    led_b.value(1 if st2_terisi else 0)
    time.sleep_ms(15)
    
    j3 = baca_jarak_stabil(trig3, echo3)
    if not st3_terisi and (1.0 <= j3 <= 12.0): st3_terisi = True
    elif st3_terisi and (j3 > 15.0 or j3 < 1.0): st3_terisi = False
    led_c.value(1 if st3_terisi else 0)
    
    s1_txt = "TERISI" if st1_terisi else "KOSONG"
    s2_txt = "TERISI" if st2_terisi else "KOSONG"
    s3_txt = "TERISI" if st3_terisi else "KOSONG"
    la = "ON " if st1_terisi else "OFF"
    lb = "ON " if st2_terisi else "OFF"
    lc = "ON " if st3_terisi else "OFF"
    sisa = 3 - ((1 if st1_terisi else 0) + (1 if st2_terisi else 0) + (1 if st3_terisi else 0))
    
    print(f"A:{j1:4.1f}cm[{s1_txt:6s}|{la}] | B:{j2:4.1f}cm[{s2_txt:6s}|{lb}] | C:{j3:4.1f}cm[{s3_txt:6s}|{lc}] || SISA:{sisa}/3")
    time.sleep(0.2)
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
    cleanup_code = "from machine import Pin\nPin(13, Pin.OUT).value(0)\nPin(12, Pin.OUT).value(0)\nPin(14, Pin.OUT).value(0)\n"
    sp.Write(cleanup_code)
    sp.Close()
    print("\n[STOP] Pengujian 3 sensor + 3 LED dihentikan.")
