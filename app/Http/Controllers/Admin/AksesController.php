<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelatih;
use Illuminate\Http\Request;

class AksesController extends Controller
{
    public function index()
    {
        $pelatihList = Pelatih::with('user')->get();

        $hakAksesList = [
            ['key' => 'data_siswa', 'nama' => 'Data Siswa', 'jumlah' => $pelatihList->count()],
            ['key' => 'data_pelatih', 'nama' => 'Data Pelatih', 'jumlah' => $pelatihList->where('posisi', 'Kepala Pelatih')->count()],
            ['key' => 'jadwal_latihan', 'nama' => 'Jadwal Latihan', 'jumlah' => $pelatihList->count()],
            ['key' => 'absensi', 'nama' => 'Absensi', 'jumlah' => $pelatihList->count()],
            ['key' => 'informasi', 'nama' => 'Informasi', 'jumlah' => $pelatihList->whereIn('posisi', ['Pembina', 'Kepala Pelatih'])->count()],
            ['key' => 'prestasi', 'nama' => 'Prestasi', 'jumlah' => $pelatihList->whereIn('posisi', ['Pembina', 'Kepala Pelatih'])->count()],
        ];

        return view('admin.akses.index', compact('hakAksesList', 'pelatihList'));
    }
}
