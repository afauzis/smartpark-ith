# ==============================================================================
# SMARTPARK ITH - FIRMWARE RESMI ESP32 (MICROPYTHON)
# Capstone PTC - Syafiq Muttaqin (NIM: 241011130)
# Komponen: 3x Sensor Ultrasonik HC-SR04 + 3x Lampu LED + 1x Motor Servo SG90
# ==============================================================================
# CARA PAKAI DI THONNY IDE:
# 1. Colok ESP32 ke laptop.
# 2. Buka Thonny IDE -> Pilih Interpreter di pojok kanan bawah: "MicroPython (ESP32)".
# 3. Buka file ini di Thonny.
# 4. Klik menu File -> Save as -> Pilih "MicroPython device" -> Beri nama: main.py
# 5. Selesai! ESP32 akan langsung menjalankan kode ini secara otomatis tiap kali hidup.
# ==============================================================================

from machine import Pin, PWM, time_pulse_us
import time
import sys
import select

# ------------------------------------------------------------------------------
# 1. INISIALISASI PIN SENSOR & AKTUATOR
# ------------------------------------------------------------------------------
# Slot A: Ultrasonik Pin 19/23 | LED Pin 13
trig1 = Pin(19, Pin.OUT); echo1 = Pin(23, Pin.IN, Pin.PULL_DOWN); led_a = Pin(13, Pin.OUT)

# Slot B: Ultrasonik Pin 18/5  | LED Pin 12
trig2 = Pin(18, Pin.OUT); echo2 = Pin(5, Pin.IN, Pin.PULL_DOWN);  led_b = Pin(12, Pin.OUT)

# Slot C: Ultrasonik Pin 17/16 | LED Pin 14
trig3 = Pin(17, Pin.OUT); echo3 = Pin(16, Pin.IN, Pin.PULL_DOWN); led_c = Pin(14, Pin.OUT)

# Tombol Fisik Manual Opsional (Pin 4)
btn = Pin(4, Pin.IN, Pin.PULL_UP)

# Motor Servo SG90 Palang Gerbang (Pin 15)
servo = PWM(Pin(15), freq=50)

def set_servo(deg):
    u16 = int(1638 + (8192 - 1638) * (deg / 180.0))
    try:
        servo.duty_u16(u16)
    except:
        servo.duty(int(u16 / 64))

def buka():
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
    time.sleep_ms(200) # Stabilisasi tegangan setelah servo berhenti
    print("[SELESAI_GERBANG]")
set_servo(0)
time.sleep_ms(300)
try:
    servo.duty_u16(0)
except:
    servo.duty(0)
time.sleep_ms(200)

poll = select.poll()
poll.register(sys.stdin, select.POLLIN)

# ------------------------------------------------------------------------------
# 2. FUNGSI PEMBACAAN ULTRASONIK (FILTER MEDIAN + AUTO-RECOVERY ANTI-HANG)
# ------------------------------------------------------------------------------
def baca_jarak(trig, echo):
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
        elif echo.value() == 1:
            # Auto-reset jika pin ECHO HC-SR04 nyangkut HIGH akibat kejut arus servo
            echo.init(Pin.OUT)
            echo.value(0)
            time.sleep_ms(3)
            echo.init(Pin.IN, Pin.PULL_DOWN)
        time.sleep_ms(8)
    if not vals:
        return 999.0
    vals.sort()
    return vals[len(vals) // 2]

# Variabel status histeresis (anti kedap-kedip)
last_btn = 1
st1_terisi = False
st2_terisi = False
st3_terisi = False

print("[SMARTPARK_FIRMWARE_RUNNING]")

# ------------------------------------------------------------------------------
# 3. LOOP UTAMA
# ------------------------------------------------------------------------------
while True:
    # 1. Baca Slot A dengan histeresis toleransi
    j1 = baca_jarak(trig1, echo1)
    if not st1_terisi and (1.0 <= j1 <= 12.0): st1_terisi = True
    elif st1_terisi and (j1 > 15.0 or j1 < 1.0): st1_terisi = False
    led_a.value(1 if st1_terisi else 0)
    time.sleep_ms(15)
    
    # 2. Baca Slot B dengan histeresis toleransi
    j2 = baca_jarak(trig2, echo2)
    if not st2_terisi and (1.0 <= j2 <= 12.0): st2_terisi = True
    elif st2_terisi and (j2 > 15.0 or j2 < 1.0): st2_terisi = False
    led_b.value(1 if st2_terisi else 0)
    time.sleep_ms(15)
    
    # 3. Baca Slot C dengan histeresis toleransi
    j3 = baca_jarak(trig3, echo3)
    if not st3_terisi and (1.0 <= j3 <= 12.0): st3_terisi = True
    elif st3_terisi and (j3 > 15.0 or j3 < 1.0): st3_terisi = False
    led_c.value(1 if st3_terisi else 0)
    time.sleep_ms(15)
    
    st1 = "TERISI" if st1_terisi else "KOSONG"
    st2 = "TERISI" if st2_terisi else "KOSONG"
    st3 = "TERISI" if st3_terisi else "KOSONG"
    
    # Format telemetri serial untuk dikirim ke Dashboard Web / Firebase
    print(f"MULTI|{st1}|{j1:.1f}|{st2}|{j2:.1f}|{st3}|{j3:.1f}")
    
    # Cek Perintah Buka Gerbang dari USB Serial / Tombol Fisik
    buka_cmd = False
    if poll.poll(0):
        line = sys.stdin.readline().strip().upper()
        if "OPEN" in line or line == "O":
            buka_cmd = True
            
    cb = btn.value()
    if cb == 0 and last_btn == 1:
        buka_cmd = True
    last_btn = cb
    
    if buka_cmd:
        buka()
        
    time.sleep(0.2)
