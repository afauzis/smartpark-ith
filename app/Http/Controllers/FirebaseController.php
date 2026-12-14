<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Throwable;

class FirebaseController extends Controller
{
    /**
     * Return the current Firebase Realtime Database snapshot matching the Expo schema.
     */
    public function index(): JsonResponse
    {
        try {
            $database = Firebase::database();
            $smartpark = $database->getReference('smartpark')->getValue() ?? [];
            $antreanPlat = $database->getReference('antrean_plat')->getValue() ?? [];
            $slots = data_get($smartpark, 'slots', []);
            $lastSeen = (int) data_get($smartpark, 'device.last_seen', 0);

            $hasSlotTelemetry = collect(['slot_a', 'slot_b', 'slot_c'])
                ->contains(static fn (string $slot): bool => data_get($slots, "{$slot}.jarak") !== null);

            return response()->json([
                'online' => $lastSeen > 0 && (now()->timestamp - $lastSeen) <= 15,
                'has_telemetry' => $hasSlotTelemetry,
                'slots' => $slots,
                'gate' => data_get($smartpark, 'gate', 'CLOSE'),
                'gate_override' => (bool) data_get($smartpark, 'gate_override', false),
                'gate_updated_at' => data_get($smartpark, 'gate_updated_at'),
                'gate_logs' => data_get($smartpark, 'gate_logs', []),
                'antrean_plat' => $antreanPlat,
            ]);
        } catch (Throwable $exception) {
            return response()->json(['message' => 'Firebase tidak dapat diakses.'], 503);
        }
    }
}
