// Memanggil modul Firebase v9 dari CDN
import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
import { getDatabase, ref, onValue, set } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-database.js";

// TODO: Ganti dengan Config Firebase lu yang asli!
const firebaseConfig = {
    apiKey: "AIzaSyAVhAhvBvqthnuA6Wxk2pbdHUPkcisRJXs",
    authDomain: "smartpark-ith.firebaseapp.com",
    databaseURL: "https://smartpark-ith-default-rtdb.firebaseio.com",
    projectId: "smartpark-ith",
    storageBucket: "smartpark-ith.firebasestorage.app",
    messagingSenderId: "171661763721",
    appId: "1:171661763721:web:b284dfba58231906581258",
    measurementId: "G-98SRBK4T7D"
  };

// Inisialisasi Firebase
const app = initializeApp(firebaseConfig);
const database = getDatabase(app);

// Export supaya bisa dipakai di app.js
export { database, ref, onValue, set };