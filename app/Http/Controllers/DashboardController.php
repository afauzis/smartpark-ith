<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class DashboardController extends Controller
{
    /**
     * Render the default dashboard view.
     */
    public function index()
    {
        return view('dashboard');
    }

    /**
     * Render the admin gate control view.
     */
    public function adminControl()
    {
        return view('admin.control');
    }

    /**
     * Compute the HMAC OCR code (PK-XXXXXX) for a given plate string.
     */
    public function computeParkingCode(string $rawPlate): string
    {
        $secret = (string) config('services.webcam_ocr.secret');

        abort_if($secret === '', 500, 'WEBCAM_OCR_SECRET belum dikonfigurasi.');

        $platBersih = (string) preg_replace('/[^A-Z0-9]/', '', strtoupper($rawPlate));
        $digest = strtoupper(substr(hash_hmac('sha256', $platBersih, $secret), 0, 6));

        return 'PK-'.$digest;
    }

    /**
     * Generate the same code used by the webcam OCR without exposing its secret.
     */
    public function parkingCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'plat_nomor' => ['required', 'string', 'max:32'],
        ]);

        return response()->json([
            'kode_unik' => $this->computeParkingCode($validated['plat_nomor']),
        ]);
    }

    /**
     * Execute a gate command on Firebase and record an audit log entry.
     */
    public function executeGateCommand(
        string $status,
        bool $isOverride,
        string $source = 'Web Admin',
        ?User $actor = null
    ): JsonResponse {
        if ($status === 'OPEN' && ! $isOverride) {
            try {
                $slots = Firebase::database()->getReference('smartpark/slots')->getValue() ?? [];
                $occupiedSlots = collect(['slot_a', 'slot_b', 'slot_c'])
                    ->filter(fn (string $slot): bool => strtoupper((string) data_get($slots, "{$slot}.status")) === 'TERISI')
                    ->count();

                if ($occupiedSlots === 3) {
                    return response()->json([
                        'message' => 'Gerbang tidak dapat dibuka karena semua slot parkir sudah terisi.',
                        'reason' => 'PARKING_FULL',
                    ], 409);
                }
            } catch (Throwable $exception) {
                Log::warning('Unable to verify parking capacity before opening gate.', [
                    'user_id' => $actor?->id ?? Auth::id(),
                    'error' => $exception->getMessage(),
                ]);

                return response()->json([
                    'message' => 'Status slot tidak dapat diverifikasi. Gerbang tetap ditutup demi keamanan.',
                ], 503);
            }
        }

        $timestampMs = now()->getTimestampMs();
        $formattedTime = now()->timezone('Asia/Makassar')->format('d/m/Y H:i:s').' WITA';
        $actorName = $actor?->name ?? Auth::user()?->name ?? 'Admin';

        try {
            $database = Firebase::database();

            $database->getReference('smartpark')->update([
                'gate' => $status,
                'gate_updated_at' => $timestampMs,
                'gate_override' => $isOverride,
                'gate_last_actor' => $actorName,
                'gate_last_source' => $source,
            ]);

            $database->getReference('smartpark/gate_logs')->push([
                'status' => $status,
                'override' => $isOverride,
                'actor' => $actorName,
                'source' => $source,
                'time' => $formattedTime,
                'timestamp_ms' => $timestampMs,
            ]);

            return response()->json([
                'message' => $status === 'OPEN'
                    ? 'Sinyal buka gerbang dikirim ke ESP32 (palang terbuka 4 detik).'
                    : 'Sinyal tutup gerbang dikirim ke Firebase.',
                'status' => $status,
                'override' => $isOverride,
                'time' => $formattedTime,
            ]);
        } catch (Throwable $exception) {
            Log::error('Firebase gate command failed.', [
                'status' => $status,
                'source' => $source,
                'user_id' => $actor?->id ?? Auth::id(),
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Perintah gerbang gagal dikirim.',
            ], 502);
        }
    }

    /**
     * Update the gate command from the protected Laravel web backend.
     */
    public function setGate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:OPEN,CLOSE'],
            'override' => ['sometimes', 'boolean'],
        ]);

        return $this->executeGateCommand(
            $validated['status'],
            (bool) ($validated['override'] ?? false),
            'Web Admin',
            $request->user()
        );
    }

    /**
     * Save or clear the authenticated user's personal parking slot bookmark in MySQL.
     */
    public function updateUserParking(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'string', Rule::in(['save', 'clear'])],
            'slot' => ['required_if:action,save', 'nullable', 'string', Rule::in(['SLOT A', 'SLOT B', 'SLOT C'])],
        ]);

        /** @var User $user */
        $user = $request->user();
        $user->recordParkingAction($validated['action'], $validated['slot'] ?? null);
        $user->fresh()->syncToFirebaseCloud();

        return response()->json([
            'message' => $validated['action'] === 'save'
                ? 'Lokasi parkir berhasil disimpan ke akunmu.'
                : 'Sesi parkir telah ditandai selesai.',
            'user' => $user->fresh()->toMobilePayload(),
        ]);
    }

    /**
     * Redirect or serve the Android APK installer for Expo visitors.
     */
    public function downloadAndroid(): RedirectResponse|BinaryFileResponse
    {
        $configuredUrl = (string) config('services.mobile.android_url');

        if ($configuredUrl !== '') {
            return redirect()->away($configuredUrl);
        }

        $localApkPath = public_path('downloads/spark-ith.apk');

        if (file_exists($localApkPath)) {
            return response()->download(
                $localApkPath,
                'SPARK-ITH-Mobile.apk',
                ['Content-Type' => 'application/vnd.android.package-archive']
            );
        }

        return redirect('/#download-aplikasi');
    }

    /**
     * Skip a stuck OCR queue item or clear all waiting items so Expo demos stay clean.
     */
    public function manageOcrQueue(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'string', Rule::in(['skip', 'clear_waiting'])],
            'queue_key' => ['required_if:action,skip', 'nullable', 'string', 'max:64'],
        ]);

        try {
            $database = Firebase::database();

            if ($validated['action'] === 'skip') {
                $key = (string) $validated['queue_key'];
                $database->getReference("antrean_plat/{$key}")->update([
                    'status' => 'dilewati',
                    'slot' => '-',
                ]);

                return response()->json([
                    'message' => "Antrean {$key} ditandai dilewati.",
                ]);
            }

            $allQueue = $database->getReference('antrean_plat')->getValue() ?? [];
            $updates = [];

            foreach ($allQueue as $key => $item) {
                if (! is_array($item)) {
                    continue;
                }

                $status = strtolower((string) ($item['status'] ?? ''));
                if (in_array($status, ['menunggu_slot', 'menunggu'], true)) {
                    $updates["{$key}/status"] = 'dilewati';
                    $updates["{$key}/slot"] = '-';
                }
            }

            if ($updates !== []) {
                $database->getReference('antrean_plat')->update($updates);
            }

            return response()->json([
                'message' => $updates !== []
                    ? 'Semua antrean menunggu berhasil dibersihkan.'
                    : 'Tidak ada antrean menunggu yang perlu dibersihkan.',
            ]);
        } catch (Throwable $exception) {
            Log::error('Failed to update OCR queue in Firebase.', [
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Gagal memperbarui antrean OCR di Firebase.',
            ], 502);
        }
    }
}
