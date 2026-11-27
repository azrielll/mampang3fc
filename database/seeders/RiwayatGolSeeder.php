<?php

namespace Database\Seeders;

use App\Models\RiwayatGol;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class RiwayatGolSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = Siswa::where('nama', 'like', '%Ahmad%')->first() ?? Siswa::first();

        $data = [
            ['nama_event' => 'MLSC Tangerang Series 2 2024', 'kategori' => 'KU 12', 'jumlah_gol' => 1],
            ['nama_event' => 'MLSC Tangerang Series 1 2024', 'kategori' => 'KU 12', 'jumlah_gol' => 2],
            ['nama_event' => 'Liga Pelajar Jakarta 2024', 'kategori' => 'KU 12', 'jumlah_gol' => 3],
        ];

        foreach ($data as $item) {
            RiwayatGol::create(array_merge($item, [
                'siswa_id' => $siswa->id,
            ]));
        }

        // Tambahkan untuk beberapa siswa lain
        $siswaLain = Siswa::where('nama', '!=', $siswa->nama)->take(3)->get();
        foreach ($siswaLain as $s) {
            RiwayatGol::create([
                'siswa_id' => $s->id,
                'nama_event' => 'MLSC Tangerang Series 2 2024',
                'kategori' => 'KU 12',
                'jumlah_gol' => rand(0, 4),
            ]);
        }
    }
}