<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Mampang 3 FC',
            'email' => 'admin@mampang3fc.sch.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'is_active' => true,
        ]);

        // Pelatih
        User::create([
            'name' => 'Pelatih Andi',
            'email' => 'pelatih1@mampang3fc.sch.id',
            'password' => bcrypt('password'),
            'role' => 'pelatih',
            'phone' => '081234567891',
            'is_active' => true,
        ]);

        // Orang Tua (3 akun)
        for ($i = 1; $i <= 3; $i++) {
            User::create([
                'name' => "Orang Tua $i",
                'email' => "orangtua$i@example.com",
                'password' => bcrypt('password'),
                'role' => 'orang_tua',
                'phone' => '08123456789' . $i,
                'is_active' => true,
            ]);
        }
    }
}