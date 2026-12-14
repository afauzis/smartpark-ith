<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MobileApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_mobile_info_endpoint_returns_hardware_specs(): void
    {
        $response = $this->getJson('/api/mobile/info');

        $response->assertOk()
            ->assertJsonPath('app', 'SPARK ITH')
            ->assertJsonPath('hardware.total_slots', 3)
            ->assertJsonPath('hardware.ultrasonic_max_cm', 4);
    }

    public function test_mobile_user_can_register_login_and_sync_parking(): void
    {
        Config::set('services.webcam_ocr.secret', 'kunci_rahasia_smart_parking_2026');

        $registerResponse = $this->postJson('/api/mobile/register', [
            'name' => 'Mahasiswa Expo',
            'email' => 'expo@ith.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'vehicle_plate' => 'db 3630 en',
        ]);

        $registerResponse->assertCreated()
            ->assertJsonPath('user.vehicle_plate', 'DB 3630 EN')
            ->assertJsonPath('user.parking_code', 'PK-5C3B56')
            ->assertJsonPath('user.is_admin', false);

        $token = (string) $registerResponse->json('token');
        $this->assertNotEmpty($token);

        $parkingSave = $this->withToken($token)->postJson('/api/mobile/parking', [
            'action' => 'save',
            'slot' => 'SLOT A',
        ]);

        $parkingSave->assertOk()
            ->assertJsonPath('user.active_parking_slot', 'SLOT A');

        $meResponse = $this->withToken($token)->getJson('/api/mobile/me');
        $meResponse->assertOk()
            ->assertJsonPath('user.active_parking_slot', 'SLOT A');

        $nonAdminGate = $this->withToken($token)->postJson('/api/mobile/admin/gate', [
            'status' => 'OPEN',
        ]);
        $nonAdminGate->assertForbidden();
    }

    public function test_mobile_admin_can_compute_ocr_parking_code(): void
    {
        Config::set('services.webcam_ocr.secret', 'kunci_rahasia_smart_parking_2026');

        $admin = User::query()->create([
            'name' => 'Admin Syafiq',
            'email' => 'admin@ith.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $loginResponse = $this->postJson('/api/mobile/login', [
            'email' => 'admin@ith.ac.id',
            'password' => 'password123',
        ]);

        $loginResponse->assertOk()
            ->assertJsonPath('user.is_admin', true);

        $token = (string) $loginResponse->json('token');

        $codeResponse = $this->withToken($token)->postJson('/api/mobile/admin/parking-code', [
            'plat_nomor' => 'DB 3630 EN',
        ]);

        $codeResponse->assertOk()
            ->assertJsonPath('kode_unik', 'PK-5C3B56');

        $this->assertSame('admin@ith.ac.id', $admin->email);
    }
}
