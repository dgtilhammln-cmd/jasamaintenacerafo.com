<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@jasamaintenancetrafo.com'],
            [
                'name'              => 'Super Admin',
                'email'             => 'admin@jasamaintenancetrafo.com',
                'password'          => Hash::make('AdminTrafo@2026!'),
                'role'              => 'admin',
                'is_active'         => true,
                'email_verified_at' => now(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]
        );

        $this->command->info('✅ Admin user berhasil dibuat!');
        $this->command->info('   Email    : admin@jasamaintenancetrafo.com');
        $this->command->info('   Password : AdminTrafo@2026!');
        $this->command->info('   Login    : https://jasamaintenancetrafo.hvmdigital.id/admin/login');
    }
}
