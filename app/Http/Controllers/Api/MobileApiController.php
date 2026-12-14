<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\DashboardController;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class MobileApiController extends Controller
{
    /**
     * Return public metadata and hardware thresholds for the SPARK ITH mobile app.
     */
    public function info(): JsonResponse
    {
        $localApkExists = file_exists(public_path('downloads/spark-ith.apk'));
        $configuredUrl = (string) config('services.mobile.android_url');

        return response()->json([
            'app' => 'SPARK ITH',
            'institution' => 'Institut Teknologi Bacharuddin Jusuf Habibie',
            'version' => '1.1.0-expo',
            'android_download_url' => $configuredUrl !== ''
                ? $configuredUrl
                : ($localApkExists ? url('/download/android') : null),
            'hardware' => [
                'total_slots' => 3,
                'ultrasonic_min_cm' => 0.5,
                'ultrasonic_max_cm' => 4.0,
                'confirm_enter_ms' => 1500,
                'confirm_exit_ms' => 1000,
                'gate_open_seconds' => 4.0,
                'button_cooldown_seconds' => 3.0,
                'ldr_adc_max' => 4095,
            ],
        ]);
    }

    /**
     * Register a new campus user account in MySQL and issue an API bearer token.
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)],
            'password' => ['required', 'confirmed', Password::min(6)],
            'vehicle_plate' => ['nullable', 'string', 'max:24'],
        ]);

        $user = User::query()->create([
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'dosen_mahasiswa',
            'vehicle_plate' => User::normalizePlate($validated['vehicle_plate'] ?? null),
            'email_verified_at' => now(),
        ]);

        $token = $user->issueApiToken();
        $user->syncToFirebaseCloud($validated['password']);

        return response()->json([
            'message' => 'Akun SPARK ITH berhasil dibuat.',
            'token' => $token,
            'user' => $user->toMobilePayload(),
        ], 201);
    }

    /**
     * Authenticate an existing MySQL user (Student/Lecturer or Admin) and issue a bearer token.
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()
            ->where('email', strtolower(trim($validated['email'])))
            ->first();

        if ($user === null || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Email atau kata sandi tidak sesuai.',
            ], 422);
        }

        $token = $user->issueApiToken();
        $user->syncToFirebaseCloud($validated['password']);

        return response()->json([
            'message' => 'Berhasil masuk ke akun SPARK ITH.',
            'token' => $token,
            'user' => $user->toMobilePayload(),
        ]);
    }

    /**
     * Return the authenticated user's profile, role, vehicle plate, and synced parking state.
     */
    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json([
            'user' => $user->toMobilePayload(),
        ]);
    }

    /**
     * Update the authenticated user's name, email, or vehicle plate number.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id),
            ],
            'vehicle_plate' => ['nullable', 'string', 'max:24'],
        ]);

        $user->fill([
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'vehicle_plate' => User::normalizePlate($validated['vehicle_plate'] ?? null),
        ])->save();

        $user->fresh()->syncToFirebaseCloud();

        return response()->json([
            'message' => 'Profil dan identitas kendaraan berhasil diperbarui.',
            'user' => $user->fresh()->toMobilePayload(),
        ]);
    }

    /**
     * Save or clear the user's personal parking slot reminder in MySQL.
     */
    public function updateParking(Request $request): JsonResponse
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
                ? 'Lokasi parkir tersimpan di akunmu.'
                : 'Sesi parkir ditandai selesai.',
            'user' => $user->fresh()->toMobilePayload(),
        ]);
    }

    /**
     * Revoke the user's active mobile API bearer token.
     */
    public function logout(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->revokeApiToken();

        return response()->json([
            'message' => 'Berhasil keluar dari akun.',
        ]);
    }

    /**
     * Compute the OCR unique code (PK-XXXXXX) for Admin vehicle search on mobile.
     */
    public function parkingCode(Request $request, DashboardController $dashboard): JsonResponse
    {
        $validated = $request->validate([
            'plat_nomor' => ['required', 'string', 'max:32'],
        ]);

        return response()->json([
            'kode_unik' => $dashboard->computeParkingCode($validated['plat_nomor']),
        ]);
    }

    /**
     * Trigger a manual override gate command from the Mobile Admin dashboard.
     */
    public function setGate(Request $request, DashboardController $dashboard): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:OPEN,CLOSE'],
            'override' => ['sometimes', 'boolean'],
        ]);

        /** @var User $user */
        $user = $request->user();

        return $dashboard->executeGateCommand(
            $validated['status'],
            (bool) ($validated['override'] ?? true),
            'Mobile Admin',
            $user
        );
    }

    /**
     * Manage OCR queue items (skip or clear waiting) from the Mobile Admin dashboard.
     */
    public function manageOcrQueue(Request $request, DashboardController $dashboard): JsonResponse
    {
        return $dashboard->manageOcrQueue($request);
    }
}
