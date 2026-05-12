<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DropHSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_root_points_to_frontend(): void
    {
        config(['app.frontend_url' => 'http://127.0.0.1:5173']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Open the web app', false);
        $response->assertSee('http://127.0.0.1:5173', false);
    }

    public function test_api_login_me_and_public_doctors(): void
    {
        $user = User::factory()->create([
            'email' => 'smoke@test.local',
            'password' => 'password',
            'role' => 'patient',
        ]);

        Patient::factory()->create([
            'user_id' => $user->id,
        ]);

        Doctor::query()->create([
            'name' => 'Dr. Smoke Test',
            'specialization' => 'General',
            'email' => 'dr-smoke@test.local',
            'phone_number' => null,
            'availability_status' => 'active',
        ]);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'smoke@test.local',
            'password' => 'password',
            'device_name' => 'phpunit',
        ]);

        $login->assertOk()
            ->assertJsonStructure(['token', 'user']);

        $token = $login->json('token');
        $this->assertNotEmpty($token);

        $this->withHeaders([
            'Authorization' => 'Bearer '.$token,
            'Accept' => 'application/json',
        ])
            ->getJson('/api/v1/auth/user')
            ->assertOk()
            ->assertJsonPath('data.email', 'smoke@test.local');

        $this->getJson('/api/v1/doctors')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }
}
