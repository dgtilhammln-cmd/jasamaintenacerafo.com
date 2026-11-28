<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        // 1. superadmin@jasamaintenancetrafo.com
        DB::table('users')->updateOrInsert(
            ['email' => 'superadmin@jasamaintenancetrafo.com'],
            [
                'name'              => 'Super Admin',
                'password'          => Hash::make('Jasamaintenancetrafo123!'),
                'role'              => 'superadmin',
                'permissions'       => null,
                'is_active'         => true,
                'email_verified_at' => now(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]
        );

        // 2. admin@jasamaintenancetrafo.com
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@jasamaintenancetrafo.com'],
            [
                'name'              => 'Super Admin',
                'password'          => Hash::make('Jasamaintenancetrafo123!'),
                'role'              => 'superadmin',
                'permissions'       => null,
                'is_active'         => true,
                'email_verified_at' => now(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]
        );
    }

    public function down(): void
    {
        // No-op for safety
    }
};
