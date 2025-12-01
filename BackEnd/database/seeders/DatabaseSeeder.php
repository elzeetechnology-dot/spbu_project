<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Database\Seeders\RoleUserSeeder;
use Database\Seeders\TankSeeder;
use Database\Seeders\AdjustmentSeeder; // Import Hash Facade untuk password

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Panggil SEMUA Seeder (pastikan urutan yang benar)
        $this->call([
            RoleUserSeeder::class,      
            TankSeeder::class,          
            AdjustmentSeeder::class,    
        ]);
        
        // 2. 💡 PERBAIKAN: Menggunakan firstOrCreate untuk Akun Uji
        // Akun ini hanya akan dibuat jika email 'test@example.com' belum ada di database.
        User::firstOrCreate(
            ['email' => 'test@example.com'], // Kriteria unik untuk pencarian
            [
                'name' => 'Test User',
                'password' => Hash::make('password'), // Atur password default (ganti 'password' dengan password yang Anda inginkan)
                'email_verified_at' => now(),
            ]
        );
        
        // Opsional: Jika Anda masih ingin membuat 10 user factory
        // User::factory(10)->create();
    }
}