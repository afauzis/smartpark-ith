import clr
import time
import sys
from System.IO.Ports import SerialPort

print("=" * 80)
print("     FLASH FIRMWARE PERMANEN KE DALAM MEMORI ESP32 (MAIN.PY)")
print("            SMARTPARK ITH - PERSIAPAN UJIAN TAHAP 2")
print("=" * 80)
print(" Fungsi Script Ini:")
print(" Menanam program 3 Slot + 3 LED + Servo + LDR LANGSUNG ke chip ESP32.")
print(" Setelah di-flash, ESP32 kamu bisa jalan SENDIRI secara mandiri")
print(" kapanpun dicolok ke sumber daya (laptop/powerbank/charger HP)!")
print("-" * 80)

# 1. Cari port USB yang valid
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

# Script MicroPython Lengkap yang akan ditanam permanen ke main.py
firmware_code = r'''from machine import Pin, ADC, PWM, time_pulse_us
import time
import sys
import select

# Inisialisasi 3 Slot Ultrasonik
trig1 = Pin(19, Pin.OUT); echo1 = Pin(23, Pin.IN, Pin.PULL_DOWN)
trig2 = Pin(18, Pin.OUT); echo2 = Pin(5, Pin.IN, Pin.PULL_DOWN)
trig3 = Pin(17, Pin.OUT); echo3 = Pin(16, Pin.IN, Pin.PULL_DOWN)

# LED Indikator Tiap Slot
led_a = Pin(13, Pin.OUT)
led_b = Pin(12, Pin.OUT)
led_c = Pin(14, Pin.OUT)

# Sensor Cahaya LDR & Tombol Fisik
ldr = ADC(Pin(34))
try:
    ldr.atten(ADC.ATTN_11DB)
except:
    pass
btn = Pin(4, Pin.IN, Pin.PULL_UP)

# Motor Servo Palang Gerbang
servo = PWM(Pin(15), freq=50)

def set_servo(deg):
    u16 = int(1638 + (8192 - 1638) * (deg / 180.0))
    try:
        servo.duty_u16(u16)
    except:
        servo.duty(int(u16 / 64))

# Posisi awal palang tertutup
set_servo(0)
time.sleep_ms(300)
try:
    servo.duty_u16(0)
except:
    servo.duty(0)

poll = select.poll()
poll.register(sys.stdin, select.POLLIN)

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
        time.sleep_ms(6)
    if not vals:
        return 999.0
    vals.sort()
    return vals[len(vals) // 2]

last_btn = 1
st1_terisi = False
st2_terisi = False
st3_terisi = False

print("[SMARTPARK_FIRMWARE_RUNNING]")

while True:
    # 1. Baca Slot A, B, C dengan Histeresis Anti-Flicker
    j1 = baca_jarak(trig1, echo1)
    if not st1_terisi and (1.0 <= j1 <= 12.0): st1_terisi = True
    elif st1_terisi and (j1 > 15.0 or j1 < 1.0): st1_terisi = False
    led_a.value(1 if st1_terisi else 0)
    time.sleep_ms(15)
    
    j2 = baca_jarak(trig2, echo2)
    if not st2_terisi and (1.0 <= j2 <= 12.0): st2_terisi = True
    elif st2_terisi and (j2 > 15.0 or j2 < 1.0): st2_terisi = False
    led_b.value(1 if st2_terisi else 0)
    time.sleep_ms(15)
    
    j3 = baca_jarak(trig3, echo3)
    if not st3_terisi and (1.0 <= j3 <= 12.0): st3_terisi = True
    elif st3_terisi and (j3 > 15.0 or j3 < 1.0): st3_terisi = False
    led_c.value(1 if st3_terisi else 0)
    time.sleep_ms(15)
    
    st1 = "TERISI" if st1_terisi else "KOSONG"
    st2 = "TERISI" if st2_terisi else "KOSONG"
    st3 = "TERISI" if st3_terisi else "KOSONG"
    
    # 2. Baca Sensor LDR
    try:
        nl = ldr.read()
    except:
        nl = 0
    
    # 3. Cetak data telemetri ke Serial USB
    print(f"MULTI|{st1}|{j1:.1f}|{st2}|{j2:.1f}|{st3}|{j3:.1f}|{nl}")
    
    # 4. Cek Perintah Buka dari Komputer / Web / Tombol
    buka = False
    if poll.poll(0):
        line = sys.stdin.readline().strip()
        if "OPEN" in line:
            buka = True
            
    cb = btn.value()
    if cb == 0 and last_btn == 1:
        buka = True
    last_btn = cb
    
    if buka:
        print("[AKSI] Palang Gerbang Membuka 90 Derajat...")
        set_servo(90)
        time.sleep(2.5)
        print("[AKSI] Palang Gerbang Menutup 0 Derajat...")
        set_servo(0)
        time.sleep(1.0)
        try:
            servo.duty_u16(0)
        except:
            servo.duty(0)
        print("[SELESAI_GERBANG]")
        
    time.sleep(0.2)
'''

print("\nSedang menulis kode firmware ke file 'main.py' di dalam ESP32...")
time.sleep(0.5)

installer_code = f"""
code_str = {repr(firmware_code)}
with open('main.py', 'w') as f:
    f.write(code_str)
print('>>> FLASH_BERHASIL <<<')
"""

sp.Write("\x05")
time.sleep(0.1)
for line in installer_code.splitlines():
    sp.Write(line + "\r\n")
    time.sleep(0.015)
sp.Write("\x04")

time.sleep(1.5)
resp = sp.ReadExisting()

if "FLASH_BERHASIL" in resp:
    print("\n" + "=" * 80)
    print(" [SUKSES BESAR] FIRMWARE MANDIRI BERHASIL DITANAM KE CHIP ESP32!")
    print("=" * 80)
    print(" 1. Sekarang program sudah tersimpan permanen di memori flash ESP32.")
    print(" 2. ESP32 sekarang BISA JALAN SENDIRI (Autonomous Standalone).")
    print("    Kamu bisa cabut dari laptop dan colok ke Powerbank / Charger HP,")
    print("    alat akan langsung aktif mendeteksi mobil dan membuka gerbang!")
    print(" 3. Kalau mau menghapus ingatannya kembali ke kondisi pabrik,")
    print("    jalankan file: 'HAPUS_INGATAN_ESP32.bat'")
    print("=" * 80)
else:
    print("\n[INFO] Menunggu konfirmasi dari ESP32...")
    time.sleep(1.0)
    resp += sp.ReadExisting()
    if "FLASH_BERHASIL" in resp:
        print("\n[SUKSES] Firmware berhasil ditanam ke ESP32!")
    else:
        print("Respon ESP32:", resp)

sp.Close()
input("\nTekan Enter untuk selesai...")
