<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAuthFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_renders_without_legacy_vishal_text(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('vishal', false);
        $response->assertSee('Sign In');
        $response->assertSee('Customer Sign Up');
        $response->assertSee('Merchant Workspace');
    }

    public function test_unified_auth_view_is_used_without_register_blade(): void
    {
        $this->assertFileDoesNotExist(resource_path('views/auth/register.blade.php'));

        $this->get('/login')
            ->assertOk()
            ->assertViewIs('auth.login');

        $this->get('/register')
            ->assertOk()
            ->assertViewIs('auth.login')
            ->assertViewHas('initialTab', 'signup');
    }

    public function test_customer_can_register_and_is_redirected_to_customer_dashboard(): void
    {
        $customerRole = Role::create(['name' => 'Customer']);

        $response = $this->post('/register', [
            'form_type' => 'signup',
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'phone' => '9876543210',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/customer/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'customer@example.com',
            'role_id' => $customerRole->id,
            'status' => 'active',
        ]);
    }

    public function test_users_are_redirected_to_their_role_dashboards_on_login(): void
    {
        $superAdminRole = Role::create(['name' => 'Super Admin']);
        $merchantRole = Role::create(['name' => 'Merchant']);
        $customerRole = Role::create(['name' => 'Customer']);

        $password = Hash::make('Secret@123');

        User::factory()->create([
            'role_id' => $superAdminRole->id,
            'email' => 'super@example.com',
            'password' => $password,
            'password_hash' => $password,
        ]);

        User::factory()->create([
            'role_id' => $merchantRole->id,
            'email' => 'merchant@example.com',
            'password' => $password,
            'password_hash' => $password,
        ]);

        User::factory()->create([
            'role_id' => $customerRole->id,
            'email' => 'cust@example.com',
            'password' => $password,
            'password_hash' => $password,
        ]);

        $this->post('/login', [
            'email' => 'super@example.com',
            'password' => 'Secret@123',
            'remember' => '1',
        ])
            ->assertRedirect('/super-admin/dashboard');
        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login', ['email' => 'merchant@example.com', 'password' => 'Secret@123'])
            ->assertRedirect('/merchant/dashboard');
        $this->post('/logout');

        $this->post('/login', ['email' => 'cust@example.com', 'password' => 'Secret@123'])
            ->assertRedirect('/customer/dashboard');

        $this->get('/customer/dashboard')
            ->assertOk()
            ->assertDontSee('id="app-sidebar"', false);
    }

    public function test_inactive_user_cannot_log_in(): void
    {
        $customerRole = Role::create(['name' => 'Customer']);
        $password = Hash::make('Secret@123');

        User::factory()->create([
            'role_id' => $customerRole->id,
            'email' => 'blocked@example.com',
            'password' => $password,
            'password_hash' => $password,
            'status' => 'inactive',
        ]);

        $response = $this->post('/login', [
            'email' => 'blocked@example.com',
            'password' => 'Secret@123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_merchant_cannot_open_super_admin_merchant_creation_route(): void
    {
        $merchantRole = Role::create(['name' => 'Merchant']);
        $merchant = User::factory()->create(['role_id' => $merchantRole->id]);

        $response = $this->actingAs($merchant)->post('/super-admin/merchants', [
            'name' => 'Another Merchant',
            'email' => 'another-merchant@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertForbidden();
    }

    public function test_super_admin_can_create_multiple_merchants_update_toggle_and_delete(): void
    {
        $superAdminRole = Role::create(['name' => 'Super Admin']);
        $merchantRole = Role::create(['name' => 'Merchant']);
        $customerRole = Role::create(['name' => 'Customer']);
        $superAdmin = User::factory()->create(['role_id' => $superAdminRole->id]);
        $customer = User::factory()->create(['role_id' => $customerRole->id]);

        $this->actingAs($superAdmin)->post('/super-admin/merchants', [
            'name' => 'First Merchant',
            'email' => 'first-merchant@example.com',
            'phone' => '9876543211',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/super-admin/dashboard');

        $this->actingAs($superAdmin)->post('/super-admin/merchants', [
            'name' => 'Second Merchant',
            'email' => 'second-merchant@example.com',
            'phone' => '9876543212',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/super-admin/dashboard');

        $firstMerchant = User::where('email', 'first-merchant@example.com')->firstOrFail();

        $this->assertDatabaseHas('users', [
            'email' => 'first-merchant@example.com',
            'role_id' => $merchantRole->id,
            'status' => 'active',
            'created_by' => $superAdmin->id,
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'second-merchant@example.com',
            'role_id' => $merchantRole->id,
            'status' => 'active',
            'created_by' => $superAdmin->id,
        ]);

        $this->actingAs($superAdmin)->patch("/super-admin/merchants/{$firstMerchant->id}", [
            'name' => 'First Merchant Updated',
            'email' => 'first-merchant-updated@example.com',
            'phone' => '9999999999',
            'status' => 'active',
        ])->assertRedirect('/super-admin/dashboard');

        $this->assertDatabaseHas('users', [
            'id' => $firstMerchant->id,
            'name' => 'First Merchant Updated',
            'email' => 'first-merchant-updated@example.com',
            'updated_by' => $superAdmin->id,
        ]);

        $this->actingAs($superAdmin)
            ->patch("/super-admin/merchants/{$firstMerchant->id}/status")
            ->assertRedirect('/super-admin/dashboard');

        $this->assertDatabaseHas('users', [
            'id' => $firstMerchant->id,
            'status' => 'inactive',
        ]);

        $this->actingAs($superAdmin)
            ->delete("/super-admin/merchants/{$firstMerchant->id}")
            ->assertRedirect('/super-admin/dashboard');

        $this->assertDatabaseMissing('users', ['id' => $firstMerchant->id]);

        $this->actingAs($superAdmin)
            ->delete("/super-admin/merchants/{$customer->id}")
            ->assertNotFound();
    }
}
