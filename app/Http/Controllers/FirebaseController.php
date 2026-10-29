<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Laravel\Firebase\Facades\Firebase;

class FirebaseController extends Controller
{
    public function index()
    {
        // 1. Menyambungkan ke Realtime Database menggunakan package Kreait
        $database = Firebase::database();
        
        // 2. Mengambil data dari node 'parking_slots' (sensor HC-SR04 Syafiq)
        $slotsRef = $database->getReference('parking_slots');
        $dataParkir = $slotsRef->getValue();

        // 3. Mengambil data dari node 'esp32_heartbeat' untuk status alat
        $heartbeatRef = $database->getReference('esp32_heartbeat');
        $lastHeartbeat = $heartbeatRef->getValue();

        // 4. Melempar data tersebut ke file resources/views/dashboard.blade.php
        return view('dashboard', [
            'dataParkir' => $dataParkir,
            'lastHeartbeat' => $lastHeartbeat
        ]);
    }
}