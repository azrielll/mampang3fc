<?php

namespace Database\Seeders;

use App\Models\KelompokUsia;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $kelompokU8 = KelompokUsia::where('nama', 'U-8')->first();
        $kelompokU10 = KelompokUsia::where('nama', 'U-10')->first();
        $kelompokU12 = KelompokUsia::where('nama', 'U-12')->first();

        $siswaData = [
            // U-8
            ['nis' => '2024001', 'nama' => 'Ahmad Fadli', 'kelas' => '2A', 'kelompok_usia_id' => $kelompokU8->id, 'jenis_kelamin' => 'laki-laki', 'posisi' => 'Striker', 'nomor_punggung' => 10],
            ['nis' => '2024002', 'nama' => 'Budi Santoso', 'kelas' => '2B', 'kelompok_usia_id' => $kelompokU8->id, 'jenis_kelamin' => 'laki-laki', 'posisi' => 'Defender', 'nomor_punggung' => 5],
            ['nis' => '2024003', 'nama' => 'Citra Dewi', 'kelas' => '2A', 'kelompok_usia_id' => $kelompokU8->id, 'jenis_kelamin' => 'perempuan', 'posisi' => 'Midfielder', 'nomor_punggung' => 7],
            
            // U-10
            ['nis' => '2024004', 'nama' => 'Dedi Kurniawan', 'kelas' => '4A', 'kelompok_usia_id' => $kelompokU10->id, 'jenis_kelamin' => 'laki-laki', 'posisi' => 'Goalkeeper', 'nomor_punggung' => 1],
            ['nis' => '2024005', 'nama' => 'Eka Putri', 'kelas' => '4B', 'kelompok_usia_id' => $kelompokU10->id, 'jenis_kelamin' => 'perempuan', 'posisi' => 'Winger', 'nomor_punggung' => 11],
            ['nis' => '2024006', 'nama' => 'Fajar Ramadhan', 'kelas' => '4A', 'kelompok_usia_id' => $kelompokU10->id, 'jenis_kelamin' => 'laki-laki', 'posisi' => 'Striker', 'nomor_punggung' => 9],
            
            // U-12
            ['nis' => '2024007', 'nama' => 'Gilang Saputra', 'kelas' => '6A', 'kelompok_usia_id' => $kelompokU12->id, 'jenis_kelamin' => 'laki-laki', 'posisi' => 'Defender', 'nomor_punggung' => 4],
            ['nis' => '2024008', 'nama' => 'Hana Maulida', 'kelas' => '6B', 'kelompok_usia_id' => $kelompokU12->id, 'jenis_kelamin' => 'perempuan', 'posisi' => 'Midfielder', 'nomor_punggung' => 8],
            ['nis' => '2024009', 'nama' => 'Irfan Hakim', 'kelas' => '6A', 'kelompok_usia_id' => $kelompokU12->id, 'jenis_kelamin' => 'laki-laki', 'posisi' => 'Striker', 'nomor_punggung' => 10],
            ['nis' => '2024010', 'nama' => 'Joko Susilo', 'kelas' => '6B', 'kelompok_usia_id' => $kelompokU12->id, 'jenis_kelamin' => 'laki-laki', 'posisi' => 'Winger', 'nomor_punggung' => 11],
        ];

        foreach ($siswaData as $data) {
            Siswa::create($data);
        }
    }
}