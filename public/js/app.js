import { database, ref, onValue } from './firebase-config.js';

// ==========================================
// 1. JAM REAL-TIME DI HEADER
// ==========================================
function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    document.getElementById('currentTime').innerText = `${timeString} WITA`;
}
setInterval(updateTime, 1000);
updateTime();

// ==========================================
// 2. LOGIKA ESP32 HEARTBEAT (STATUS ONLINE/OFFLINE)
// ==========================================
let lastHeartbeatTime = 0;
const espStatusBadge = document.getElementById('espStatus');

function updateEspStatus(isOnline) {
    if (isOnline) {
        espStatusBadge.innerText = 'ESP32 Online';
        espStatusBadge.style.backgroundColor = '#16a34a'; // Hijau
    } else {
        espStatusBadge.innerText = 'ESP32 Offline';
        espStatusBadge.style.backgroundColor = '#ef4444'; // Merah
    }
}

// Dengerin detak jantung dari ESP32
const heartbeatRef = ref(database, 'esp32_heartbeat');
onValue(heartbeatRef, (snapshot) => {
    if (snapshot.exists()) {
        lastHeartbeatTime = Date.now();
        updateEspStatus(true);
    }
});

// Timer pengecekan tiap 5 detik (kalau 10 detik gak ada kabar = Offline)
setInterval(() => {
    if (Date.now() - lastHeartbeatTime > 10000) {
        updateEspStatus(false);
    }
}, 5000);

// ==========================================
// 3. LOGIKA SLOT PARKIR & PLAT NOMOR (COMPUTER VISION)
// ==========================================
const parkingRef = ref(database, 'parking_slots');
const logList = document.getElementById('plateLogList');

onValue(parkingRef, (snapshot) => {
    const data = snapshot.val();
    if (data) {
        let emptyCount = 0;
        let newLogsHTML = ''; // Untuk nampung riwayat plat

        // Cek masing-masing slot (A, B, C)
        ['a', 'b', 'c'].forEach(slot => {
            const slotData = data[`slot_${slot}`];
            const statusElem = document.getElementById(`status-${slot}`);
            const plateElem = document.getElementById(`plate-${slot}`);

            if (slotData && slotData.terisi) {
                // Kalau ada mobil
                statusElem.innerText = 'TERISI';
                statusElem.style.backgroundColor = '#ef4444'; // Merah
                
                // Tampilkan nomor plat dari kamera Nadia, kalau gak kebaca tampilkan strip
                const platNomor = slotData.plat && slotData.plat !== "-" ? slotData.plat : "TAK DIKENALI";
                plateElem.innerText = platNomor;
                
                // Tambahkan ke log riwayat di panel kanan
                if (platNomor !== "TAK DIKENALI") {
                    newLogsHTML += `<li class="log-item">🚗 <strong>${platNomor}</strong> parkir di Slot ${slot.toUpperCase()}</li>`;
                }

            } else {
                // Kalau kosong
                statusElem.innerText = 'KOSONG';
                statusElem.style.backgroundColor = '#16a34a'; // Hijau
                plateElem.innerText = '-';
                emptyCount++;
            }
        });

        // Update teks jumlah ketersediaan parkir (3/3)
        const summaryVal = document.getElementById('summary-value');
        if (emptyCount === 0) {
            summaryVal.innerText = "0 / 3 SLOT (PARKIR PENUH)";
            summaryVal.style.color = "#ef4444";
        } else {
            summaryVal.innerText = `${emptyCount} / 3 SLOT KOSONG`;
            summaryVal.style.color = "#16a34a";
        }

        // Update panel riwayat plat di sebelah kanan
        if (newLogsHTML !== '') {
            logList.innerHTML = newLogsHTML;
        } else {
            logList.innerHTML = '<li class="log-item empty-log">Belum ada kendaraan terdeteksi.</li>';
        }
    }
});

// ==========================================
// 4. LOGIKA TOMBOL OVERRIDE (BUKA PALANG)
// ==========================================
import { set, ref as dbRef } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-database.js";

const btnOverride = document.getElementById('btnOverride');

if (btnOverride) {
    btnOverride.addEventListener('click', () => {
        // Kirim perintah 'OPEN' ke node gate_command di Firebase agar dibaca ESP32
        const commandRef = dbRef(database, 'gate_command');
        
        set(commandRef, {
            command: "OPEN",
            timestamp: Date.now()
        }).then(() => {
            alert("Perintah Terkirim: Palang Parkir Dibuka Manual!");
        }).catch((error) => {
            alert("Gagal mengirim perintah: " + error.message);
        });
    });
}