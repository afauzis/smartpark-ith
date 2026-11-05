import clr
import time
import sys
import threading
from System.IO.Ports import SerialPort

print("=" * 85)
print("     SISTEM PARKIR PINTAR TERINTEGRASI - SMARTPARK ITH (OFFLINE LENGKAP)")
print("=" * 85)
print(" Komponen Terhubung:")
print("  - Slot A : TRIG Pin 19 | ECHO Pin 23 | LED A Pin 13")
print("  - Slot B : TRIG Pin 18 | ECHO Pin 5  | LED B Pin 12")
print("  - Slot C : TRIG Pin 17 | ECHO Pin 16 | LED C Pin 14")
print("  - Motor Servo Palang Gerbang : Pin 15")
print("  - Sensor Cahaya LDR          : Pin 34")
print("  - Tombol Fisik Maket (Btn)   : Pin 4")
print("-" * 85)
print(" KONTROL GERBANG MANUAL:")
print("  -> Tekan tombol Enter di keyboard ini (atau pencet tombol fisik Pin 4)")
print("     untuk membuka palang gerbang secara manual!")
print("  -> Tekan Ctrl+C untuk berhenti.")
print("=" * 85)

avail_ports = list(SerialPort.GetPortNames())
usb_ports = [p for p in avail_ports if p.upper() != "COM1"]

if not usb_ports:
    print("\n" + "!" * 85)
    print(" [ERROR FATAL] ESP32 TIDAK TERDETEKSI DI PORT USB LAPTOP!")
    print("!" * 85)
    print(f" Port terdeteksi saat ini : {avail_ports}")
    print(" Catatan: COM1 adalah port internal laptop (BUKAN ESP32).")
    print(" Pastikan kabel USB ESP32 tertancap kencang ke laptop.")
    print("=" * 85)
    input("\nTekan Enter setelah kabel diperbaiki untuk keluar...")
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
    print("Pastikan kabel USB ESP32 tertancap dan port tidak dipakai program lain!")
    input("\nTekan Enter untuk keluar...")
    sys.exit(1)

time.sleep(0.8)
sp.Write("\x03\x03\r\n")
time.sleep(0.3)
_ = sp.ReadExisting()

code = r"""from machine import Pin, ADC, PWM, time_pulse_us
import time
import sys
import select

# 3 Slot Ultrasonik + 3 LED
trig1 = Pin(19, Pin.OUT); echo1 = Pin(23, Pin.IN, Pin.PULL_DOWN); led_a = Pin(13, Pin.OUT)
trig2 = Pin(18, Pin.OUT); echo2 = Pin(5, Pin.IN, Pin.PULL_DOWN);  led_b = Pin(12, Pin.OUT)
trig3 = Pin(17, Pin.OUT); echo3 = Pin(16, Pin.IN, Pin.PULL_DOWN); led_c = Pin(14, Pin.OUT)

btn = Pin(4, Pin.IN, Pin.PULL_UP)

ldr = ADC(Pin(34))
try:
    ldr.atten(ADC.ATTN_11DB)
except:
    pass

servo = PWM(Pin(15), freq=50)

def set_servo(deg):
    u16 = int(1638 + (8192 - 1638) * (deg / 180.0))
    try:
        servo.duty_u16(u16)
    except:
        servo.duty(int(u16 / 64))

set_servo(0)
time.sleep_ms(300)
try:
    servo.duty_u16(0)
except:
    servo.duty(0)

poll = select.poll()
poll.register(sys.stdin, select.POLLIN)

def baca_filter(trig, echo):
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
        time.sleep_ms(6)
    if not vals:
        return 999.0
    vals.sort()
    return vals[len(vals) // 2]

last_btn_state = 1
st1_t = False; st2_t = False; st3_t = False
print("[ESP32_SIAP_BEROPERASI]")

while True:
    # 1. Baca Jarak 3 Slot
    j1 = baca_filter(trig1, echo1)
    if not st1_t and (1.0 <= j1 <= 12.0): st1_t = True
    elif st1_t and (j1 > 15.0 or j1 < 1.0): st1_t = False
    led_a.value(1 if st1_t else 0)
    time.sleep_ms(15)
    
    j2 = baca_filter(trig2, echo2)
    if not st2_t and (1.0 <= j2 <= 12.0): st2_t = True
    elif st2_t and (j2 > 15.0 or j2 < 1.0): st2_t = False
    led_b.value(1 if st2_t else 0)
    time.sleep_ms(15)
    
    j3 = baca_filter(trig3, echo3)
    if not st3_t and (1.0 <= j3 <= 12.0): st3_t = True
    elif st3_t and (j3 > 15.0 or j3 < 1.0): st3_t = False
    led_c.value(1 if st3_t else 0)
    time.sleep_ms(15)
    
    stA = "TERISI" if st1_t else "KOSONG"
    stB = "TERISI" if st2_t else "KOSONG"
    stC = "TERISI" if st3_t else "KOSONG"
    
    try:
        val_ldr = ldr.read()
    except:
        val_ldr = 0
        
    sisa = (1 if not st1_t else 0) + (1 if not st2_t else 0) + (1 if not st3_t else 0)
    print(f"SLOT|{stA}|{j1:4.1f}|{stB}|{j2:4.1f}|{stC}|{j3:4.1f}|{sisa}|{val_ldr}")
    
    # Cek Perintah Buka Gerbang
    buka = False
    if poll.poll(0):
        line = sys.stdin.readline().strip()
        if "OPEN" in line:
            buka = True
            
    btn_val = btn.value()
    if btn_val == 0 and last_btn_state == 1:
        buka = True
    last_btn_state = btn_val
    
    if buka:
        print("[AKSI] Palang Gerbang Membuka 90 Derajat (Mobil Masuk)...")
        set_servo(90)
        time.sleep(2.5)
        print("[AKSI] Palang Gerbang Menutup 0 Derajat...")
        set_servo(0)
        time.sleep(1.0)
        try:
            servo.duty_u16(0)
        except:
            servo.duty(0)
        print("[GERBANG_SELESAI]")
        
    time.sleep(0.2)
"""

print("Mengunggah firmware ke ESP32...")
sp.Write("\x05")
time.sleep(0.1)
for line in code.splitlines():
    sp.Write(line + "\r\n")
    time.sleep(0.015)
sp.Write("\x04")
time.sleep(0.5)

stop_event = threading.Event()

def keyboard_listener():
    while not stop_event.is_set():
        try:
            _ = sys.stdin.readline()
            print("\n[INPUT KEYBOARD] Membuka Palang Gerbang...")
            sp.Write("OPEN\n")
        except:
            break

kb_thread = threading.Thread(target=keyboard_listener, daemon=True)
kb_thread.start()

buffer = ""
try:
    while True:
        chunk = sp.ReadExisting()
        if chunk:
            buffer += chunk
            while "\n" in buffer:
                line, buffer = buffer.split("\n", 1)
                line = line.strip()
                if not line:
                    continue
                if line.startswith("SLOT|"):
                    parts = line.split("|")
                    if len(parts) >= 9:
                        stA = parts[1]; jrA = parts[2]
                        stB = parts[3]; jrB = parts[4]
                        stC = parts[5]; jrC = parts[6]
                        sisa = parts[7]
                        ldr_v = parts[8]
                        sys.stdout.write(f"\r[STATUS] A:{stA:6s} ({jrA}cm) | B:{stB:6s} ({jrB}cm) | C:{stC:6s} ({jrC}cm) || SISA: {sisa}/3 (LDR: {ldr_v})")
                        sys.stdout.flush()
                else:
                    print(f"\n{line}")
        time.sleep(0.04)
except KeyboardInterrupt:
    stop_event.set()
    print("\n\n[STOP] Menghentikan sistem...")
    sp.Write("\x03\x03\r\n")
    sp.Close()
    print("[STOP] Port serial berhasil ditutup.")
