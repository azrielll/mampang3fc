<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrangTuaSiswaSeeder extends Seeder
{
    public function run(): void
    {
        $orangTua1 = User::where('email', 'orangtua1@example.com')->first();
        $orangTua2 = User::where('email', 'orangtua2@example.com')->first();
        $orangTua3 = User::where('email', 'orangtua3@example.com')->first();

        $siswa1 = Siswa::where('nis', '2024001')->first();
        $siswa2 = Siswa::where('nis', '2024002')->first();
        $siswa3 = Siswa::where('nis', '2024004')->first();
        $siswa4 = Siswa::where('nis', '2024005')->first();
        $siswa5 = Siswa::where('nis', '2024007')->first();

        // Orang tua 1 punya 2 anak
        $orangTua1->anakSiswa()->attach($siswa1->id, ['hubungan' => 'ayah']);
        $orangTua1->anakSiswa()->attach($siswa2->id, ['hubungan' => 'ayah']);

        // Orang tua 2 punya 2 anak
        $orangTua2->anakSiswa()->attach($siswa3->id, ['hubungan' => 'ibu']);
        $orangTua2->anakSiswa()->attach($siswa4->id, ['hubungan' => 'ibu']);

        // Orang tua 3 punya 1 anak
        $orangTua3->anakSiswa()->attach($siswa5->id, ['hubungan' => 'wali']);
    }
}