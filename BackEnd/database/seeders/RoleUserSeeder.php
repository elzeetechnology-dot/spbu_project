<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Administrator (Akses Penuh)
        User::firstOrCreate(
            ['email' => 'admin@localhost.com'],
            [
                'name' => 'Admin Utama',
                'password' => Hash::make('password'),
                'role' => 'administrator',
            ]
        );

        // 2. Supervisor (Akses Kecuali Laporan Keuntungan)
        User::firstOrCreate(
            ['email' => 'supervisor@localhost.com'],
            [
                'name' => 'Super Visor',
                'password' => Hash::make('password'),
                'role' => 'supervisor',
            ]
        );

        // 3. Operator (Akses Terbatas: Dashboard & Absensi)
        User::firstOrCreate(
            ['email' => 'operator@localhost.com'],
            [
                'name' => 'Operator Layanan',
                'password' => Hash::make('password'),
                'role' => 'operator',
            ]
        );

        $this->command->info('User default berhasil dibuat atau sudah tersedia.');
    }
}
