<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Pelatih;
use App\Models\JadwalLatihan;
use App\Models\Presensi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::where('status', 'aktif')->count();
        $totalPelatih = Pelatih::count();
        
        $jadwalHariIni = JadwalLatihan::whereDate('tanggal', Carbon::today())->count();
        
        $totalPresensi = Presensi::count();
        $hadirCount = Presensi::where('status', 'hadir')->count();
        $persentaseKehadiran = $totalPresensi > 0 ? round(($hadirCount / $totalPresensi) * 100) : 0;

        $jadwalMendatang = JadwalLatihan::where('tanggal', '>=', Carbon::today())
            ->where('status', 'terjadwal')
            ->orderBy('tanggal')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalPelatih',
            'jadwalHariIni',
            'persentaseKehadiran',
            'jadwalMendatang'
        ));
    }
}