<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Throwable;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'vehicle_plate',
    'active_parking_slot',
    'active_parking_at',
    'parking_history',
    'api_token_hash',
])]
#[Hidden(['password', 'remember_token', 'api_token_hash'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'active_parking_at' => 'datetime',
            'parking_history' => 'array',
        ];
    }

    /**
     * Determine whether the user has administrator privileges.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Normalize a vehicle plate string for display and storage.
     */
    public static function normalizePlate(?string $plate): ?string
    {
        if ($plate === null) {
            return null;
        }

        $cleaned = preg_replace('/\s+/', ' ', strtoupper(trim($plate)));
        $alnum = preg_replace('/[^A-Z0-9 ]/', '', (string) $cleaned);
        $trimmed = trim((string) $alnum);

        return $trimmed !== '' ? $trimmed : null;
    }

    /**
     * Compute the HMAC OCR unique parking code (PK-XXXXXX) for the user's vehicle plate.
     */
    public function computedParkingCode(): ?string
    {
        $plate = self::normalizePlate($this->vehicle_plate);
        $secret = (string) config('services.webcam_ocr.secret');

        if ($plate === null || $secret === '') {
            return null;
        }

        $compactPlate = (string) preg_replace('/[^A-Z0-9]/', '', $plate);

        if ($compactPlate === '') {
            return null;
        }

        $digest = strtoupper(substr(hash_hmac('sha256', $compactPlate, $secret), 0, 6));

        return 'PK-'.$digest;
    }

    /**
     * Generate and persist a new API bearer token for mobile authentication.
     */
    public function issueApiToken(): string
    {
        $plainToken = bin2hex(random_bytes(32));

        $this->forceFill([
            'api_token_hash' => hash('sha256', $plainToken),
        ])->save();

        return $plainToken;
    }

    /**
     * Revoke the active API bearer token.
     */
    public function revokeApiToken(): void
    {
        $this->forceFill([
            'api_token_hash' => null,
        ])->save();
    }

    /**
     * Automatically expire saved parking location if older than 8 hours.
     */
    public function syncActiveParkingExpiry(): void
    {
        if ($this->active_parking_slot === null || $this->active_parking_at === null) {
            return;
        }

        if ($this->active_parking_at->diffInHours(now()) >= 8) {
            $expiredSlot = $this->active_parking_slot;
            $history = is_array($this->parking_history) ? $this->parking_history : [];

            array_unshift($history, [
                'slot' => $expiredSlot,
                'action' => 'Kedaluwarsa otomatis (8 jam)',
                'time' => now()->timezone('Asia/Makassar')->format('d/m/Y H:i').' WITA',
                'timestamp_ms' => now()->getTimestampMs(),
            ]);

            $this->forceFill([
                'active_parking_slot' => null,
                'active_parking_at' => null,
                'parking_history' => array_slice($history, 0, 15),
            ])->save();
        }
    }

    /**
     * Record a parking save or clear action and persist to MySQL.
     */
    public function recordParkingAction(string $action, ?string $slot = null): void
    {
        $history = is_array($this->parking_history) ? $this->parking_history : [];
        $formattedTime = now()->timezone('Asia/Makassar')->format('d/m/Y H:i').' WITA';

        if ($action === 'save' && $slot !== null) {
            $normalizedSlot = strtoupper(trim($slot));

            array_unshift($history, [
                'slot' => $normalizedSlot,
                'action' => 'Masuk',
                'time' => $formattedTime,
                'timestamp_ms' => now()->getTimestampMs(),
            ]);

            $this->forceFill([
                'active_parking_slot' => $normalizedSlot,
                'active_parking_at' => now(),
                'parking_history' => array_slice($history, 0, 15),
            ])->save();

            return;
        }

        $previousSlot = $this->active_parking_slot;

        if ($previousSlot !== null) {
            array_unshift($history, [
                'slot' => $previousSlot,
                'action' => 'Selesai',
                'time' => $formattedTime,
                'timestamp_ms' => now()->getTimestampMs(),
            ]);
        }

        $this->forceFill([
            'active_parking_slot' => null,
            'active_parking_at' => null,
            'parking_history' => array_slice($history, 0, 15),
        ])->save();
    }

    /**
     * Format the user payload for Mobile API and Web frontend sync.
     *
     * @return array{
     *     id: int,
     *     name: string,
     *     email: string,
     *     role: string,
     *     is_admin: bool,
     *     vehicle_plate: ?string,
     *     parking_code: ?string,
     *     active_parking_slot: ?string,
     *     active_parking_time: ?string,
     *     active_parking_timestamp_ms: ?int,
     *     parking_history: array<int, array<string, mixed>>
     * }
     */
    public function toMobilePayload(): array
    {
        $this->syncActiveParkingExpiry();

        return [
            'id' => (int) $this->id,
            'name' => (string) $this->name,
            'email' => (string) $this->email,
            'role' => (string) ($this->role ?? 'dosen_mahasiswa'),
            'is_admin' => $this->isAdmin(),
            'vehicle_plate' => self::normalizePlate($this->vehicle_plate),
            'parking_code' => $this->computedParkingCode(),
            'active_parking_slot' => $this->active_parking_slot,
            'active_parking_time' => $this->active_parking_at
                ? $this->active_parking_at->timezone('Asia/Makassar')->format('H:i').' WITA'
                : null,
            'active_parking_timestamp_ms' => $this->active_parking_at?->getTimestampMs(),
            'parking_history' => is_array($this->parking_history) ? $this->parking_history : [],
        ];
    }

    /**
     * Compute the salted SHA-256 credential digest used for Firebase cloud sync fallback.
     */
    public static function cloudCredentialHash(string $email, string $plainPassword): string
    {
        $normalizedEmail = strtolower(trim($email));

        return hash('sha256', 'spark-ith-v1:'.$normalizedEmail.':'.$plainPassword);
    }

    /**
     * Mirror user profile and optional credential hash to Firebase Realtime Database for mobile sync.
     */
    public function syncToFirebaseCloud(?string $plainPassword = null): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        try {
            $normalizedEmail = strtolower(trim((string) $this->email));
            $accountKey = hash('sha256', $normalizedEmail);
            $payload = $this->toMobilePayload();

            if ($plainPassword !== null && $plainPassword !== '') {
                $payload['credential_hash'] = self::cloudCredentialHash($normalizedEmail, $plainPassword);
            }

            Firebase::database()
                ->getReference('smartpark/mobile_accounts/'.$accountKey)
                ->update($payload);
        } catch (Throwable) {
            // Best-effort cloud mirror; ignore network failures.
        }
    }
}
