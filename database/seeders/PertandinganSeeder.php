<?php

namespace Database\Seeders;

use App\Models\Pertandingan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PertandinganSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $pertandinganData = [
            [
                'tanggal' => '2026-11-15',
                'waktu' => '09:00:00',
                'lawan' => 'SD Negeri Mampang 2',
                'lokasi' => 'Lapangan SD Mampang 3',
                'jenis' => 'friendly',
                'status' => 'selesai',
                'skor_mampang3' => 3,
                'skor_lawan' => 2,
                'hasil' => 'menang',
                'created_by' => $admin->id,
            ],
            [
                'tanggal' => '2026-11-22',
                'waktu' => '10:00:00',
                'lawan' => 'SD Al-Azhar Jakarta',
                'lokasi' => 'GOR Mampang',
                'jenis' => 'turnamen',
                'status' => 'selesai',
                'skor_mampang3' => 1,
                'skor_lawan' => 1,
                'hasil' => 'seri',
                'keterangan' => 'Turnamen Futsal Antar SD',
                'created_by' => $admin->id,
            ],
            [
                'tanggal' => '2026-12-05',
                'waktu' => '14:00:00',
                'lawan' => 'SD Pembangunan Jaya',
                'lokasi' => 'Lapangan SD Pembangunan',
                'jenis' => 'liga',
                'status' => 'terjadwal',
                'created_by' => $admin->id,
            ],
        ];

        foreach ($pertandinganData as $data) {
            Pertandingan::create($data);
        }
    }
}