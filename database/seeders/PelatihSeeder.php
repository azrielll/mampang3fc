<?php

namespace Database\Seeders;

use App\Models\KelompokUsia;
use App\Models\Pelatih;
use App\Models\User;
use Illuminate\Database\Seeder;

class PelatihSeeder extends Seeder
{
    public function run(): void
    {
        $pelatihUser = User::where('role', 'pelatih')->first();
        $kelompokU10 = KelompokUsia::where('nama', 'U-10')->first();

        Pelatih::create([
            'user_id' => $pelatihUser->id,
            'kelompok_usia_id' => $kelompokU10->id,
            'posisi' => 'Pelatih Kepala',
            'lisensi' => 'Lisensi C',
            'tahun_mulai' => 2023,
        ]);
    }
}