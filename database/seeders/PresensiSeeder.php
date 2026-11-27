<?php

namespace Database\Seeders;

use App\Models\JadwalLatihan;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class PresensiSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        
        // Jadwal latihan yang sudah selesai
        $jadwal1 = JadwalLatihan::where('tanggal', '2026-11-20')->first();
        $jadwal2 = JadwalLatihan::where('tanggal', '2026-11-22')->first();

        // Siswa kelompok U-10
        $siswaU10 = Siswa::whereHas('kelompokUsia', function($q) {
            $q->where('nama', 'U-10');
        })->get();

        // Presensi jadwal 1
        foreach ($siswaU10 as $index => $siswa) {
            $status = ['hadir', 'hadir', 'izin'][$index % 3];
            Presensi::create([
                'siswa_id' => $siswa->id,
                'jadwal_latihan_id' => $jadwal1->id,
                'status' => $status,
                'created_by' => $admin->id,
            ]);
        }

        // Presensi jadwal 2
        foreach ($siswaU10 as $index => $siswa) {
            $status = ['hadir', 'sakit', 'hadir'][$index % 3];
            Presensi::create([
                'siswa_id' => $siswa->id,
                'jadwal_latihan_id' => $jadwal2->id,
                'status' => $status,
                'created_by' => $admin->id,
            ]);
        }
    }
}