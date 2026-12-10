import clr
import time
import sys
import threading
import requests
from System.IO.Ports import SerialPort

FIREBASE_URL = "https://smartpark-ith-default-rtdb.firebaseio.com/smartpark"

print("=" * 85)
print("     SMARTPARK ITH - SINKRONISASI LIVE CLOUD FIREBASE & DASHBOARD WEB")
print("=" * 85)
print(" Komponen Terhubung:")
print("  - Slot A : TRIG = Pin 19 | ECHO = Pin 23 | LED A = Pin 13")
print("  - Slot B : TRIG = Pin 18 | ECHO = Pin 5  | LED B = Pin 12")
print("  - Slot C : TRIG = Pin 17 | ECHO = Pin 16 | LED C = Pin 14")
print("  - Servo  : Sinyal PWM = Pin 15 (Palang Gerbang Masuk)")
print("-" * 85)
print(" CARA PENGUJIAN LIVE:")
print(" 1. Buka file 'D:\\SEMESTER 5\\PTC\\ALAT_IOT\\web\\index.html' di browser.")
print(" 2. Dekatkan tangan ke Sensor A / B / C -> Denah di web otomatis MERAH!")
print(" 3. Klik tombol 'Buka Gerbang' di Web -> Motor Servo di meja membuka!")
print(" Tekan Ctrl+C di terminal ini untuk berhenti.")
print("=" * 85)

# 1. Deteksi Cerdas Port USB ESP32 (Tolak COM1 & Port Bluetooth Laptop)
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

    # Urutkan berdasarkan nomor COM (port terbaru yang dicolok biasanya nomor paling besar)
    usb_candidates = sorted(set(usb_candidates), key=lambda x: int(x.replace("COM", "")) if x.replace("COM", "").isdigit() else 99)

    if not usb_candidates:
        print("\n" + "!" * 85)
        print(" [ERROR FATAL] ESP32 TIDAK TERDETEKSI DI PORT USB LAPTOP!")
        print("!" * 85)
        print(f" Port terbaca di laptop ini : {avail_ports} (Port Bluetooth diabaikan: {list(bth_ports)})")
        print(" Pastikan kabel USB Data ESP32 tertancap kencang ke laptop!")
        print("=" * 85)
        input("\nTekan Enter untuk keluar...")
        sys.exit(1)

    if len(usb_candidates) == 1:
        return usb_candidates[0]

    default_p = usb_candidates[-1]
    print(f"\nTerdeteksi beberapa port serial: {', '.join(usb_candidates)}")
    pilih = input(f"Ketik port ESP32 (misal {default_p} atau angkanya saja), atau tekan Enter untuk [{default_p}]: ").strip().upper()
    if not pilih:
        return default_p
    if pilih.isdigit():
        pilih = f"COM{pilih}"
    return pilih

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
    print("Pastikan tidak ada jendela atau terminal lain (seperti Thonny) yang memakai port ini!")
    input("\nTekan Enter untuk keluar...")
    sys.exit(1)

time.sleep(0.8)
sp.Write("\x03\x03\r\n")
time.sleep(0.3)
_ = sp.ReadExisting()

# Firmware MicroPython Lengkap (3 Slot + 3 LED + Servo + Filter Median)
esp32_code = r"""from machine import Pin, PWM, time_pulse_us
import time
import sys
import select

# Inisialisasi 3 Slot Ultrasonik & 3 LED
trig1 = Pin(19, Pin.OUT); echo1 = Pin(23, Pin.IN, Pin.PULL_DOWN); led_a = Pin(13, Pin.OUT)
trig2 = Pin(18, Pin.OUT); echo2 = Pin(5, Pin.IN, Pin.PULL_DOWN);  led_b = Pin(12, Pin.OUT)
trig3 = Pin(17, Pin.OUT); echo3 = Pin(16, Pin.IN, Pin.PULL_DOWN); led_c = Pin(14, Pin.OUT)

# Motor Servo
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

btn = Pin(4, Pin.IN, Pin.PULL_UP)
poll = select.poll()
poll.register(sys.stdin, select.POLLIN)

def baca_jarak_filter(trig, echo):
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
            echo.init(Pin.OUT)
            echo.value(0)
            time.sleep_ms(3)
            echo.init(Pin.IN, Pin.PULL_DOWN)
        time.sleep_ms(8)
    if not vals:
        return 999.0
    vals.sort()
    return vals[len(vals) // 2]

last_btn = 1
st1_t = False
st2_t = False
st3_t = False

print("[ESP32_ONLINE]")

while True:
    # 1. Slot A
    j1 = baca_jarak_filter(trig1, echo1)
    if not st1_t and (1.0 <= j1 <= 12.0): st1_t = True
    elif st1_t and (j1 > 15.0 or j1 < 1.0): st1_t = False
    led_a.value(1 if st1_t else 0)
    time.sleep_ms(15)
    
    # 2. Slot B
    j2 = baca_jarak_filter(trig2, echo2)
    if not st2_t and (1.0 <= j2 <= 12.0): st2_t = True
    elif st2_t and (j2 > 15.0 or j2 < 1.0): st2_t = False
    led_b.value(1 if st2_t else 0)
    time.sleep_ms(15)
    
    # 3. Slot C
    j3 = baca_jarak_filter(trig3, echo3)
    if not st3_t and (1.0 <= j3 <= 12.0): st3_t = True
    elif st3_t and (j3 > 15.0 or j3 < 1.0): st3_t = False
    led_c.value(1 if st3_t else 0)
    time.sleep_ms(15)
    
    stA = "TERISI" if st1_t else "KOSONG"
    stB = "TERISI" if st2_t else "KOSONG"
    stC = "TERISI" if st3_t else "KOSONG"
    
    print(f"MULTI|{stA}|{j1:.1f}|{stB}|{j2:.1f}|{stC}|{j3:.1f}")
    
    # Cek perintah buka gerbang dari web atau tombol
    buka_cmd = False
    if poll.poll(0):
        line = sys.stdin.readline().strip()
        if "OPEN" in line:
            buka_cmd = True
            
    cb = btn.value()
    if cb == 0 and last_btn == 1:
        buka_cmd = True
    last_btn = cb
    
    if buka_cmd:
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
        
    time.sleep(0.25)
"""

print("\n[1/3] Mengunggah firmware sensor ke ESP32...")
sp.Write("\x05")
time.sleep(0.1)
for line in esp32_code.splitlines():
    sp.Write(line + "\r\n")
    time.sleep(0.015)
sp.Write("\x04")
time.sleep(0.5)

print("[2/3] Memeriksa koneksi awal ke Google Firebase...")
try:
    res = requests.get(f"{FIREBASE_URL}/gate.json", timeout=4)
    print(f"      Status Gate Firebase saat ini: {res.text.strip()}")
    requests.put(f"{FIREBASE_URL}/gate.json", json="CLOSE", timeout=4)
except Exception as e:
    print(f"      [PERINGATAN] Gagal terhubung ke Firebase: {e}")
    print("      Pastikan laptop terhubung ke jaringan internet/WiFi!")

print("[3/3] SINKRONISASI LIVE BERJALAN! Siap digunakan.\n")

stop_flag = False
current_data = {
    "a": {"status": "KOSONG", "jarak": 999.0},
    "b": {"status": "KOSONG", "jarak": 999.0},
    "c": {"status": "KOSONG", "jarak": 999.0}
}
lock = threading.Lock()

def firebase_sync_worker():
    last_sent_str = ""
    last_sent_time = 0
    prev_status = {"a": "KOSONG", "b": "KOSONG", "c": "KOSONG"}
    
    while not stop_flag:
        time.sleep(0.35)
        with lock:
            stA = current_data["a"]["status"]
            jrA = current_data["a"]["jarak"]
            stB = current_data["b"]["status"]
            jrB = current_data["b"]["jarak"]
            stC = current_data["c"]["status"]
            jrC = current_data["c"]["jarak"]
            
        now = time.time()
        curr_sig = f"{stA}-{stB}-{stC}"
        
        # Kirim update multi-path ke Firebase agar data plat/kode_unik dari AI tidak tertimpa saat mobil masih parkir
        if (curr_sig != last_sent_str) or (now - last_sent_time > 2.0):
            try:
                payload = {
                    "slot_a/status": stA, "slot_a/jarak": jrA,
                    "slot_b/status": stB, "slot_b/jarak": jrB,
                    "slot_c/status": stC, "slot_c/jarak": jrC
                }
                # Reset plat & kode_unik hanya jika mobil baru keluar (TERISI -> KOSONG)
                for k, st_curr in [("a", stA), ("b", stB), ("c", stC)]:
                    if prev_status[k] == "TERISI" and st_curr == "KOSONG":
                        payload[f"slot_{k}/plat"] = "-"
                        payload[f"slot_{k}/kode_unik"] = "-"
                    prev_status[k] = st_curr

                requests.patch(f"{FIREBASE_URL}/slots.json", json=payload, timeout=2.0)
                last_sent_str = curr_sig
                last_sent_time = now
            except:
                pass
                
        # Cek apakah user menekan tombol 'Buka Gerbang' di Web
        try:
            r = requests.get(f"{FIREBASE_URL}/gate.json", timeout=1.5)
            val = r.text.strip().replace('"', '').upper()
            if val == "OPEN":
                print("\n>>> [SINYAL WEB DITERIMA] Permintaan Buka Gerbang dari Website! <<<")
                sp.Write("OPEN\n")
                time.sleep(0.5)
                requests.put(f"{FIREBASE_URL}/gate.json", json="CLOSE", timeout=1.5)
        except:
            pass

sync_th = threading.Thread(target=firebase_sync_worker, daemon=True)
sync_th.start()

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
                    
                if line.startswith("MULTI|"):
                    parts = line.split("|")
                    if len(parts) >= 7:
                        stA = parts[1]
                        jrA = float(parts[2])
                        stB = parts[3]
                        jrB = float(parts[4])
                        stC = parts[5]
                        jrC = float(parts[6])
                        
                        with lock:
                            current_data["a"] = {"status": stA, "jarak": jrA}
                            current_data["b"] = {"status": stB, "jarak": jrB}
                            current_data["c"] = {"status": stC, "jarak": jrC}
                            
                        kosong_count = (1 if stA=="KOSONG" else 0) + (1 if stB=="KOSONG" else 0) + (1 if stC=="KOSONG" else 0)
                        sys.stdout.write(f"\r[ESP32 -> WEB] A: {stA:6s} ({jrA:4.1f}cm) | B: {stB:6s} ({jrB:4.1f}cm) | C: {stC:6s} ({jrC:4.1f}cm) || TERSEDIA: {kosong_count}/3   ")
                        sys.stdout.flush()
                elif line.startswith("[AKSI]") or line.startswith("[SELESAI_GERBANG]"):
                    print(f"\n{line}")
                    
        time.sleep(0.04)
        
except KeyboardInterrupt:
    stop_flag = True
    print("\n\n[MENUTUP] Menghentikan sinkronisasi...")
    sp.Write("\x03\x03\r\n")
    sp.Close()
    print("[STOP] Port serial berhasil ditutup.")
