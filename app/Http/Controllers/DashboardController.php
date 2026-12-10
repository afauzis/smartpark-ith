<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Throwable;

class DashboardController extends Controller
{
    // Mengarahkan ke file dashboard.blade.php yang sudah kamu buat
    public function index()
    {
        return view('dashboard');
    }

    // Halaman khusus kontrol admin
    public function adminControl()
    {
        return view('admin.control');
    }

    /**
     * Generate the same code used by the webcam OCR without exposing its secret.
     */
    public function parkingCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'plat_nomor' => ['required', 'string', 'max:32'],
        ]);

        $secret = (string) config('services.webcam_ocr.secret');

        abort_if($secret === '', 500, 'WEBCAM_OCR_SECRET belum dikonfigurasi.');

        $platBersih = preg_replace('/[^A-Z0-9]/', '', strtoupper($validated['plat_nomor']));
        $digest = strtoupper(substr(hash_hmac('sha256', $platBersih, $secret), 0, 6));

        return response()->json([
            'kode_unik' => 'PK-'.$digest,
        ]);
    }

    /**
     * Update the gate command from the protected Laravel backend.
     */
    public function setGate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:OPEN,CLOSE'],
            'override' => ['sometimes', 'boolean'],
        ]);

        $isOverride = (bool) ($validated['override'] ?? false);

        if ($validated['status'] === 'OPEN' && ! $isOverride) {
            try {
                $slots = Firebase::database()->getReference('smartpark/slots')->getValue() ?? [];
                $occupiedSlots = collect(['slot_a', 'slot_b', 'slot_c'])
                    ->filter(fn (string $slot) => strtoupper((string) data_get($slots, "{$slot}.status")) === 'TERISI')
                    ->count();

                if ($occupiedSlots === 3) {
                    return response()->json([
                        'message' => 'Gerbang tidak dapat dibuka karena semua slot parkir sudah terisi.',
                        'reason' => 'PARKING_FULL',
                    ], 409);
                }
            } catch (Throwable $exception) {
                Log::warning('Unable to verify parking capacity before opening gate.', [
                    'user_id' => Auth::id(),
                    'error' => $exception->getMessage(),
                ]);

                return response()->json([
                    'message' => 'Status slot tidak dapat diverifikasi. Gerbang tetap ditutup demi keamanan.',
                ], 503);
            }
        }

        try {
            Firebase::database()->getReference('smartpark')->update([
                'gate' => $validated['status'],
                'gate_updated_at' => now()->getTimestampMs(),
                'gate_override' => $isOverride,
            ]);

            return response()->json([
                'message' => 'Perintah gerbang berhasil dikirim.',
                'status' => $validated['status'],
            ]);
        } catch (Throwable $exception) {
            Log::error('Firebase gate command failed.', [
                'status' => $validated['status'],
                'user_id' => Auth::id(),
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Perintah gerbang gagal dikirim.',
            ], 502);
        }
    }
}
