<?php

namespace Database\Seeders;

use App\Models\Prestasi;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class PrestasiSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $siswa1 = Siswa::where('nis', '2024006')->first();
        $siswa2 = Siswa::where('nis', '2024009')->first();

        $prestasiData = [
            [
                'siswa_id' => $siswa1->id,
                'nama_prestasi' => 'Juara 1 Top Scorer Liga SD Kecamatan',
                'tingkat' => 'kecamatan',
                'tanggal' => '2026-10-15',
                'penyelenggara' => 'OSIS SD se-Kecamatan',
                'created_by' => $admin->id,
            ],
            [
                'siswa_id' => $siswa2->id,
                'nama_prestasi' => 'Pemain Terbaik Turnamen Independen Cup',
                'tingkat' => 'kota',
                'tanggal' => '2026-11-01',
                'penyelenggara' => 'Independen FC',
                'created_by' => $admin->id,
            ],
            [
                'siswa_id' => null,
                'nama_prestasi' => 'Juara 2 Kompetisi Futsal Antar SD',
                'tingkat' => 'kecamatan',
                'tanggal' => '2026-09-20',
                'penyelenggara' => 'Dinas Pendidikan Kecamatan',
                'keterangan' => 'Prestasi Tim',
                'created_by' => $admin->id,
            ],
            [
                'siswa_id' => null,
                'nama_prestasi' => 'Juara 3 Liga SD Jakarta Selatan',
                'tingkat' => 'kota',
                'tanggal' => '2026-08-10',
                'penyelenggara' => 'PSSI Jakarta Selatan',
                'keterangan' => 'Prestasi Tim',
                'created_by' => $admin->id,
            ],
        ];

        foreach ($prestasiData as $data) {
            Prestasi::create($data);
        }
    }
}