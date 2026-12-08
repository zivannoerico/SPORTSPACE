<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('sportspace.admin.email');
        $password = config('sportspace.admin.password');

        if (empty($email) || empty($password)) {
            $this->command?->warn('SuperAdminSeeder dilewati: SPORTSPACE_ADMIN_EMAIL atau SPORTSPACE_ADMIN_PASSWORD belum diisi di .env.');

            return;
        }

        $now = now();

        DB::table('users')->updateOrInsert(
            ['email' => $email],
            [
                'name' => config('sportspace.admin.name', 'Super Admin SportSpace'),
                'whatsapp_number' => config('sportspace.admin.whatsapp', ''),
                'role' => 'super_admin',
                'status' => 'active',
                'email_verified_at' => $now,
                'password' => Hash::make($password),
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );
    }
}
