<?php

namespace App\Http\Controllers\Pelatih;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\JadwalLatihan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $pelatih = auth()->user()->pelatih;
        $kelompokUsiaId = $pelatih->kelompok_usia_id;

        $totalSiswa = Siswa::where('kelompok_usia_id', $kelompokUsiaId)
            ->where('status', 'aktif')
            ->count();

        $jadwalHariIni = JadwalLatihan::where('kelompok_usia_id', $kelompokUsiaId)
            ->whereDate('tanggal', Carbon::today())
            ->count();

        $jadwalMendatang = JadwalLatihan::where('kelompok_usia_id', $kelompokUsiaId)
            ->where('tanggal', '>=', Carbon::today())
            ->where('status', 'terjadwal')
            ->orderBy('tanggal')
            ->take(5)
            ->get();

        return view('pelatih.dashboard', compact(
            'totalSiswa',
            'jadwalHariIni',
            'jadwalMendatang',
            'pelatih'
        ));
    }
}