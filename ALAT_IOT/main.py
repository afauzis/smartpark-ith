# SMARTPARK ITH - firmware ESP32 mandiri (MicroPython)
# Upload main.py dan config.py ke root filesystem ESP32.

from machine import ADC, Pin, PWM, time_pulse_us
import time
import sys
import select
import ujson
import urequests
import network

try:
    from config import WIFI_SSID, WIFI_PASSWORD, FIREBASE_URL
    from config import LDR_PIN, LED_PIN, LDR_DARK_THRESHOLD
except ImportError:
    WIFI_SSID = "GANTI_DENGAN_WIFI"
    WIFI_PASSWORD = "GANTI_DENGAN_PASSWORD"
    FIREBASE_URL = "https://smartpark-ith-default-rtdb.firebaseio.com/smartpark"
    LDR_PIN = 34
    LED_PIN = 27
    LDR_DARK_THRESHOLD = 1800

DEVICE_ID = "esp32-maket-01"

trig1 = Pin(19, Pin.OUT); echo1 = Pin(23, Pin.IN, Pin.PULL_DOWN); led_a = Pin(13, Pin.OUT)
trig2 = Pin(18, Pin.OUT); echo2 = Pin(5, Pin.IN, Pin.PULL_DOWN); led_b = Pin(12, Pin.OUT)
trig3 = Pin(17, Pin.OUT); echo3 = Pin(16, Pin.IN, Pin.PULL_DOWN); led_c = Pin(14, Pin.OUT)
btn = Pin(4, Pin.IN, Pin.PULL_UP)
servo = PWM(Pin(15), freq=50)
ldr = ADC(Pin(LDR_PIN)); ldr.atten(ADC.ATTN_11DB)
ldr_led = Pin(LED_PIN, Pin.OUT)

def set_servo(deg):
    duty = int(1638 + (8192 - 1638) * (deg / 180.0))
    try:
        servo.duty_u16(duty)
    except:
        servo.duty(int(duty / 64))

def stop_servo():
    try:
        servo.duty_u16(0)
    except:
        servo.duty(0)

def connect_wifi():
    wlan = network.WLAN(network.STA_IF)
    wlan.active(True)
    if not wlan.isconnected():
        print("[WIFI] Menghubungkan...")
        wlan.connect(WIFI_SSID, WIFI_PASSWORD)
        deadline = time.ticks_add(time.ticks_ms(), 20000)
        while not wlan.isconnected() and time.ticks_diff(deadline, time.ticks_ms()) > 0:
            time.sleep_ms(250)
    print("[WIFI] Terhubung: " + wlan.ifconfig()[0] if wlan.isconnected() else "[WIFI] Gagal terhubung")
    return wlan

def firebase_patch(path, payload):
    response = None
    try:
        response = urequests.patch(FIREBASE_URL + path + ".json", data=ujson.dumps(payload), headers={"Content-Type": "application/json"})
        ok = response.status_code in (200, 204)
        response.close()
        return ok
    except Exception as error:
        if response: response.close()
        print("[FIREBASE] PATCH gagal:", error)
        return False

def firebase_get(path):
    response = None
    try:
        response = urequests.get(FIREBASE_URL + path + ".json")
        value = response.json()
        response.close()
        return value
    except Exception as error:
        if response: response.close()
        print("[FIREBASE] GET gagal:", error)
        return None

def baca_jarak(trig, echo):
    values = []
    for _ in range(3):
        trig.value(0); time.sleep_us(2); trig.value(1); time.sleep_us(10); trig.value(0)
        pulse = time_pulse_us(echo, 1, 25000)
        if pulse > 0: values.append((pulse * 0.0343) / 2.0)
        time.sleep_ms(8)
    if not values: return 999.0
    values.sort(); return values[len(values) // 2]

def buka_gerbang():
    set_servo(90); time.sleep_ms(2500); set_servo(0); time.sleep_ms(1000); stop_servo()

set_servo(0); time.sleep_ms(300); stop_servo()
poll = select.poll(); poll.register(sys.stdin, select.POLLIN)
wlan = connect_wifi()
st1 = False; st2 = False; st3 = False; last_btn = 1
last_heartbeat = 0; last_telemetry = 0; last_gate_check = 0; last_gate_command = "CLOSE"
print("[SMARTPARK_FIRMWARE_RUNNING]")

while True:
    now = time.ticks_ms()
    if not wlan.isconnected(): wlan = connect_wifi()
    j1 = baca_jarak(trig1, echo1); j2 = baca_jarak(trig2, echo2); j3 = baca_jarak(trig3, echo3)
    if not st1 and 1.0 <= j1 <= 12.0: st1 = True
    elif st1 and (j1 > 15.0 or j1 < 1.0): st1 = False
    if not st2 and 1.0 <= j2 <= 12.0: st2 = True
    elif st2 and (j2 > 15.0 or j2 < 1.0): st2 = False
    if not st3 and 1.0 <= j3 <= 12.0: st3 = True
    elif st3 and (j3 > 15.0 or j3 < 1.0): st3 = False
    led_a.value(st1); led_b.value(st2); led_c.value(st3)
    ldr_value = ldr.read(); is_dark = ldr_value < LDR_DARK_THRESHOLD; ldr_led.value(is_dark)

    if time.ticks_diff(now, last_heartbeat) >= 5000:
        wlan = network.WLAN(network.STA_IF)
        firebase_patch("/device", {"id": DEVICE_ID, "online": True, "last_seen": time.time(), "ip": wlan.ifconfig()[0] if wlan.isconnected() else "-", "rssi": wlan.status('rssi') if wlan.isconnected() else 0, "wifi": "CONNECTED" if wlan.isconnected() else "DISCONNECTED"})
        last_heartbeat = now
    if time.ticks_diff(now, last_telemetry) >= 2000:
        firebase_patch("/slots", {"slot_a": {"status": "TERISI" if st1 else "KOSONG", "jarak": round(j1, 1)}, "slot_b": {"status": "TERISI" if st2 else "KOSONG", "jarak": round(j2, 1)}, "slot_c": {"status": "TERISI" if st3 else "KOSONG", "jarak": round(j3, 1)}})
        firebase_patch("/sensors", {"ldr": {"value": ldr_value, "dark": is_dark, "threshold": LDR_DARK_THRESHOLD}, "led": {"ambient": is_dark, "slot_a": bool(st1), "slot_b": bool(st2), "slot_c": bool(st3)}})
        last_telemetry = now
    if time.ticks_diff(now, last_gate_check) >= 1000:
        gate_value = firebase_get("/gate") or "CLOSE"
        command = str(gate_value.get("status", "CLOSE") if isinstance(gate_value, dict) else gate_value).upper()
        if command == "OPEN" and last_gate_command != "OPEN":
            buka_gerbang(); firebase_patch("/gate", "CLOSE")
        last_gate_command = command; last_gate_check = now
    if poll.poll(0) and "OPEN" in sys.stdin.readline().strip().upper(): buka_gerbang()
    current_btn = btn.value()
    if current_btn == 0 and last_btn == 1: buka_gerbang()
    last_btn = current_btn
    print("MULTI|%s|%.1f|%s|%.1f|%s|%.1f|LDR|%d|LED|%d" % ("TERISI" if st1 else "KOSONG", j1, "TERISI" if st2 else "KOSONG", j2, "TERISI" if st3 else "KOSONG", j3, ldr_value, 1 if is_dark else 0))
    time.sleep_ms(200)
