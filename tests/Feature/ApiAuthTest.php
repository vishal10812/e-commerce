<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiAuthTest extends TestCase
{
    use RefreshDatabase;

    private Role $customerRole;
    private Role $merchantRole;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customerRole = Role::create(['name' => 'Customer']);
        $this->merchantRole = Role::create(['name' => 'Merchant']);
    }

    public function test_customer_can_register_via_api(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'phone' => '9876543210',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'device_name' => 'postman',
        ]);

        $response->assertCreated()
            ->assertJsonStructure([
                'message',
                'token_type',
                'token',
                'user' => ['id', 'name', 'email', 'phone', 'status', 'role', 'role_id', 'created_at'],
            ])
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.role', 'Customer')
            ->assertJsonPath('user.email', 'customer@example.com');

        $this->assertDatabaseHas('users', [
            'email' => 'customer@example.com',
            'role_id' => $this->customerRole->id,
            'status' => 'active',
        ]);
    }

    public function test_active_user_can_login_and_fetch_profile_and_logout(): void
    {
        $hash = Hash::make('password123');
        $user = User::create([
            'role_id' => $this->merchantRole->id,
            'name' => 'Merchant One',
            'email' => 'merchant@example.com',
            'phone' => '9999999999',
            'password' => $hash,
            'password_hash' => $hash,
            'status' => 'active',
        ]);

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'merchant@example.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertOk()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.role', 'Merchant');

        $token = $loginResponse->json('token');

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.email', 'merchant@example.com');

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Logged out successfully.');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_inactive_user_cannot_login_via_api(): void
    {
        $hash = Hash::make('password123');
        User::create([
            'role_id' => $this->customerRole->id,
            'name' => 'Blocked User',
            'email' => 'blocked@example.com',
            'phone' => '8888888888',
            'password' => $hash,
            'password_hash' => $hash,
            'status' => 'inactive',
        ]);

        $this->postJson('/api/login', [
            'email' => 'blocked@example.com',
            'password' => 'password123',
        ])->assertForbidden();
    }

    public function test_invalid_credentials_return_validation_error(): void
    {
        $hash = Hash::make('password123');
        User::create([
            'role_id' => $this->customerRole->id,
            'name' => 'Valid User',
            'email' => 'valid@example.com',
            'phone' => '7777777777',
            'password' => $hash,
            'password_hash' => $hash,
            'status' => 'active',
        ]);

        $this->postJson('/api/login', [
            'email' => 'valid@example.com',
            'password' => 'wrong-password',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    public function test_logout_all_revokes_all_tokens(): void
    {
        $hash = Hash::make('password123');
        $user = User::create([
            'role_id' => $this->customerRole->id,
            'name' => 'Multi Device',
            'email' => 'multi@example.com',
            'phone' => '6666666666',
            'password' => $hash,
            'password_hash' => $hash,
            'status' => 'active',
        ]);

        $token1 = $user->createToken('web')->plainTextToken;
        $user->createToken('mobile');

        $this->assertDatabaseCount('personal_access_tokens', 2);

        $this->withToken($token1)
            ->postJson('/api/logout-all')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
