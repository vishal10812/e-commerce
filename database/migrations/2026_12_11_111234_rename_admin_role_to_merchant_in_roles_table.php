<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('roles')) {
            return;
        }

        $adminRole = DB::table('roles')->where('name', 'Admin')->first();
        $merchantRole = DB::table('roles')->where('name', 'Merchant')->first();

        if ($adminRole && ! $merchantRole) {
            DB::table('roles')
                ->where('id', $adminRole->id)
                ->update(['name' => 'Merchant']);
        } elseif ($adminRole && $merchantRole) {
            DB::table('users')
                ->where('role_id', $adminRole->id)
                ->update(['role_id' => $merchantRole->id]);

            DB::table('roles')
                ->where('id', $adminRole->id)
                ->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('roles')) {
            return;
        }

        $merchantRole = DB::table('roles')->where('name', 'Merchant')->first();
        $adminRole = DB::table('roles')->where('name', 'Admin')->first();

        if ($merchantRole && ! $adminRole) {
            DB::table('roles')
                ->where('id', $merchantRole->id)
                ->update(['name' => 'Admin']);
        }
    }
};
