<?php

namespace Database\Seeders;

use App\Models\Informasi;
use App\Models\User;
use Illuminate\Database\Seeder;

class InformasiSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $informasiData = [
            [
                'judul' => 'Pembukaan Pendaftaran Anggota Baru Mampang 3 FC',
                'slug' => 'pembukaan-pendaftaran-anggota-baru-mampang-3-fc',
                'kategori' => 'pengumuman',
                'konten' => 'Mampang 3 FC membuka pendaftaran anggota baru untuk tahun ajaran 2027. Pendaftaran dibuka untuk siswa kelas 1-6 yang memiliki minat di bidang sepak bola. Silakan hubungi pembina ekskul untuk informasi lebih lanjut.',
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'created_by' => $admin->id,
            ],
            [
                'judul' => 'Jadwal Latihan Rutin Bulan Desember 2026',
                'slug' => 'jadwal-latihan-rutin-bulan-desember-2026',
                'kategori' => 'umum',
                'konten' => 'Latihan rutin untuk bulan Desember akan dilaksanakan setiap Rabu dan Jumat pukul 07:00-09:00 di Lapangan Sekolah. Mohon para siswa untuk hadir tepat waktu.',
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'created_by' => $admin->id,
            ],
            [
                'judul' => 'Turnamen Futsal Antar SD Se-Jakarta Selatan',
                'slug' => 'turnamen-futsal-antar-sd-se-jakarta-selatan',
                'kategori' => 'pertandingan',
                'konten' => 'Mampang 3 FC akan mengikuti Turnamen Futsal Antar SD yang akan diselenggarakan pada 15-17 Desember 2026 di GOR Mampang. Dukungan dari orang tua sangat diharapkan.',
                'is_published' => true,
                'published_at' => now()->subDays(2),
                'created_by' => $admin->id,
            ],
            [
                'judul' => 'Fajar Ramadhan Raih Top Scorer Liga Kecamatan',
                'slug' => 'fajar-ramadhan-raih-top-scorer-liga-kecamatan',
                'kategori' => 'prestasi',
                'konten' => 'Selamat kepada Fajar Ramadhan (NIS 2024006) yang berhasil menjadi top scorer pada Liga SD Kecamatan dengan 12 gol. Prestasi yang membanggakan!',
                'is_published' => true,
                'published_at' => now()->subDay(),
                'created_by' => $admin->id,
            ],
            [
                'judul' => 'Draft: Rencana Program Kerja Tahun 2027',
                'slug' => 'draft-rencana-program-kerja-tahun-2027',
                'kategori' => 'umum',
                'konten' => 'Program kerja untuk tahun 2027 sedang dalam tahap penyusunan. Akan dipublikasikan setelah disetujui oleh kepala sekolah.',
                'is_published' => false,
                'published_at' => null,
                'created_by' => $admin->id,
            ],
        ];

        foreach ($informasiData as $data) {
            Informasi::create($data);
        }
    }
}