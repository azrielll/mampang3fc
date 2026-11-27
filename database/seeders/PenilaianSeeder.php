<?php

namespace Database\Seeders;

use App\Models\Penilaian;
use App\Models\Pelatih;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class PenilaianSeeder extends Seeder
{
    public function run(): void
    {
        $pelatih = Pelatih::first();
        
        // Siswa kelompok U-10
        $siswaU10 = Siswa::whereHas('kelompokUsia', function($q) {
            $q->where('nama', 'U-10');
        })->get();

        foreach ($siswaU10 as $siswa) {
            Penilaian::create([
                'siswa_id' => $siswa->id,
                'pelatih_id' => $pelatih->id,
                'tanggal' => '2026-11-15',
                'passing' => rand(3, 5),
                'dribbling' => rand(3, 5),
                'shooting' => rand(2, 5),
                'ball_control' => rand(3, 5),
                'keterangan' => 'Penilaian bulan November',
            ]);

            Penilaian::create([
                'siswa_id' => $siswa->id,
                'pelatih_id' => $pelatih->id,
                'tanggal' => '2026-11-25',
                'passing' => rand(3, 5),
                'dribbling' => rand(3, 5),
                'shooting' => rand(3, 5),
                'ball_control' => rand(3, 5),
                'keterangan' => 'Penilaian akhir November',
            ]);
        }
    }
}