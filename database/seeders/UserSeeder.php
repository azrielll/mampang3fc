<?php

namespace Database\Seeders;

use App\Models\KelompokUsia;
use App\Models\Pelatih;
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
            'password' => bcrypt(env('SEED_ADMIN_PASSWORD', 'password')),
            'role' => 'admin',
            'phone' => '085781438212',
            'is_active' => true,
            'must_change_password' => true,
        ]);

        // Pelatih
        $userPelatih = User::create([
            'name' => 'Pelatih Andi',
            'email' => 'pelatih1@mampang3fc.sch.id',
            'password' => bcrypt(env('SEED_PELATIH_PASSWORD', 'password')),
            'role' => 'pelatih',
            'phone' => '081234567891',
            'is_active' => true,
            'must_change_password' => true,
        ]);

        // Buat data pelatih (relasi)
        $kelompokUsia = KelompokUsia::first();
        
        if ($kelompokUsia) {
            Pelatih::create([
                'user_id' => $userPelatih->id,
                'kelompok_usia_id' => $kelompokUsia->id,
                'posisi' => 'Pelatih Kepala',
                'lisensi' => 'Lisensi C',
                'tahun_mulai' => 2023,
            ]);
        }
    }
}