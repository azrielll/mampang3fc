<?php

namespace Database\Seeders;

use App\Models\JadwalLatihan;
use App\Models\KelompokUsia;
use Illuminate\Database\Seeder;

class JadwalLatihanSeeder extends Seeder
{
    public function run(): void
    {
        $kelompokU8 = KelompokUsia::where('nama', 'U-8')->first();
        $kelompokU10 = KelompokUsia::where('nama', 'U-10')->first();
        $kelompokU12 = KelompokUsia::where('nama', 'U-12')->first();

        $jadwalData = [
            ['kelompok_usia_id' => $kelompokU10->id, 'tanggal' => '2026-11-20', 'waktu_mulai' => '07:00:00', 'waktu_selesai' => '09:00:00', 'lokasi' => 'Lapangan Sekolah', 'materi' => 'Latihan fisik dan passing', 'status' => 'selesai'],
            ['kelompok_usia_id' => $kelompokU10->id, 'tanggal' => '2026-11-22', 'waktu_mulai' => '07:00:00', 'waktu_selesai' => '09:00:00', 'lokasi' => 'Lapangan Sekolah', 'materi' => 'Dribbling dan shooting', 'status' => 'selesai'],
            ['kelompok_usia_id' => $kelompokU10->id, 'tanggal' => '2026-11-27', 'waktu_mulai' => '07:00:00', 'waktu_selesai' => '09:00:00', 'lokasi' => 'Lapangan Sekolah', 'materi' => 'Mini game dan strategi', 'status' => 'berlangsung'],
            ['kelompok_usia_id' => $kelompokU10->id, 'tanggal' => '2026-11-29', 'waktu_mulai' => '07:00:00', 'waktu_selesai' => '09:00:00', 'lokasi' => 'Lapangan Sekolah', 'materi' => 'Ball control dan heading', 'status' => 'terjadwal'],
            ['kelompok_usia_id' => $kelompokU12->id, 'tanggal' => '2026-11-28', 'waktu_mulai' => '15:00:00', 'waktu_selesai' => '17:00:00', 'lokasi' => 'Lapangan Sekolah', 'materi' => 'Tactical training', 'status' => 'terjadwal'],
        ];

        foreach ($jadwalData as $data) {
            JadwalLatihan::create($data);
        }
    }
}