import clr
import time
import sys
from System.IO.Ports import SerialPort

print("=" * 65)
print("   LIVE MONITOR SENSOR HC-SR04, LDR & LED (SMARTPARK ITH) ")
print("   - Dekatkan tangan (< 10 cm) ke sensor ultrasonik Slot A")
print("   - Tutup sensor LDR pakai jari untuk tes kondisi gelap")
print("   Tekan Ctrl+C untuk kembali ke menu.")
print("=" * 65)

# 1. DETEKSI PORT USB ESP32 (WAJIB PORT USB ASLI, TOLAK COM1)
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
    print("Pastikan port tidak sedang dipakai program lain!")
    input("\nTekan Enter untuk keluar...")
    sys.exit(1)

time.sleep(1.0)
sp.Write("\x03\x03\r\n")
time.sleep(0.3)
_ = sp.ReadExisting()

code = r"""from machine import Pin, ADC, time_pulse_us
import time

trig = Pin(19, Pin.OUT)
echo = Pin(23, Pin.IN, Pin.PULL_DOWN)
led_a = Pin(13, Pin.OUT)

ldr = ADC(Pin(34))
try:
    ldr.atten(ADC.ATTN_11DB)
except:
    pass

while True:
    trig.value(0)
    time.sleep_us(2)
    trig.value(1)
    time.sleep_us(10)
    trig.value(0)
    
    d = time_pulse_us(echo, 1, 30000)
    if d <= 0:
        j = 999.0
    else:
        j = (d * 0.0343) / 2.0
        
    if 1.0 <= j < 10.0:
        st = "TERISI"
        led_a.value(1)
    else:
        st = "KOSONG"
        led_a.value(0)
        
    nilai_ldr = ldr.read()
    kondisi = "GELAP" if nilai_ldr > 2000 else "TERANG"
        
    print(f"Jarak: {j:5.1f} cm [{st:6s}]  ||  LDR: {nilai_ldr:4d} ({kondisi})  ||  LED: {'NYALA' if st=='TERISI' else 'MATI'}")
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
    print("\n[STOP] Monitor dihentikan.")
