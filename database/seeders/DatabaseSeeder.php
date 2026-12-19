<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        Role::firstOrCreate(['name' => 'Merchant']);
        Role::firstOrCreate(['name' => 'Customer']);

        $superAdminData = [
            'role_id' => $superAdminRole->id,
            'name' => 'Super Admin',
            'phone' => null,
            'password_hash' => Hash::make((string) config('admin.super_admin_password')),
            'status' => 'active',
        ];

        if (Schema::hasColumn('users', 'password')) {
            $superAdminData['password'] = Hash::make((string) config('admin.super_admin_password'));
        }

        User::updateOrCreate(
            ['email' => (string) config('admin.super_admin_email')],
            $superAdminData,
        );

        $this->call([
            CategorySeeder::class,
        ]);
    }
}
