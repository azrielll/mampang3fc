<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Presensi;
use App\Models\Penilaian;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $anakSiswa = $user->anakSiswa()->with('kelompokUsia')->get();

        return view('orangtua.dashboard', compact('anakSiswa'));
    }

    public function showAnak($id)
    {
        $user = auth()->user();
        $anak = $user->anakSiswa()->with('kelompokUsia')->findOrFail($id);

        $presensi = $anak->presensi()
            ->with('jadwalLatihan')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $penilaian = $anak->penilaian()
            ->with('pelatih.user')
            ->orderBy('tanggal', 'desc')
            ->take(5)
            ->get();

        $prestasi = $anak->prestasi()->orderBy('tanggal', 'desc')->take(5)->get();

        return view('orangtua.anak-detail', compact('anak', 'presensi', 'penilaian', 'prestasi'));
    }
}