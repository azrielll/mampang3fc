<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            KelompokUsiaSeeder::class,
            UserSeeder::class,
            PelatihSeeder::class,
            SiswaSeeder::class,
            OrangTuaSiswaSeeder::class,
            JadwalLatihanSeeder::class,
            PresensiSeeder::class,
            PenilaianSeeder::class,
            PrestasiSeeder::class,
            InformasiSeeder::class,
            PertandinganSeeder::class,
            RiwayatGolSeeder::class,
        ]);
    }
}