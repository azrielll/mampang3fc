<?php

namespace Database\Seeders;

use App\Models\KelompokUsia;
use Illuminate\Database\Seeder;

class KelompokUsiaSeeder extends Seeder
{
    public function run(): void
    {
        $kelompok = [
            ['nama' => 'U-8', 'keterangan' => 'Usia 8 tahun ke bawah', 'is_active' => true],
            ['nama' => 'U-10', 'keterangan' => 'Usia 10 tahun ke bawah', 'is_active' => true],
            ['nama' => 'U-12', 'keterangan' => 'Usia 12 tahun ke bawah', 'is_active' => true],
        ];

        foreach ($kelompok as $item) {
            KelompokUsia::create($item);
        }
    }
}