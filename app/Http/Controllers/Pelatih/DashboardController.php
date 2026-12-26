<?php

namespace App\Http\Controllers\Pelatih;

use App\Http\Controllers\Controller;
use App\Models\JadwalLatihan;
use App\Models\Penilaian;
use App\Models\Presensi;
use App\Models\Siswa;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $pelatih = auth()->user()->pelatih;
        $kelompokUsiaId = $pelatih->kelompok_usia_id;

        $siswaIds = Siswa::where('kelompok_usia_id', $kelompokUsiaId)->pluck('id')->all();

        $totalSiswa = Siswa::where('kelompok_usia_id', $kelompokUsiaId)
            ->where('status', 'aktif')
            ->count();

        $jadwalHariIniList = JadwalLatihan::where('kelompok_usia_id', $kelompokUsiaId)
            ->whereDate('tanggal', Carbon::today())
            ->orderBy('waktu_mulai')
            ->get();

        $jadwalMendatang = JadwalLatihan::where('kelompok_usia_id', $kelompokUsiaId)
            ->where('tanggal', '>=', Carbon::today())
            ->where('status', 'terjadwal')
            ->orderBy('tanggal')
            ->take(5)
            ->get();

        $totalPresensi = Presensi::whereIn('siswa_id', $siswaIds)->count();
        $totalHadir = Presensi::whereIn('siswa_id', $siswaIds)
            ->where('status', 'hadir')
            ->count();
        $persentaseKehadiran = $totalPresensi > 0
            ? round(($totalHadir / $totalPresensi) * 100)
            : 0;

        $totalPenilaian = Penilaian::where('pelatih_id', $pelatih->id)->count();
        $rataRataPenilaian = $totalPenilaian > 0
            ? round(Penilaian::where('pelatih_id', $pelatih->id)->get()->avg(fn ($p) => $p->rataRata()), 1)
            : 0;

        $penilaianTerbaru = Penilaian::where('pelatih_id', $pelatih->id)
            ->with('siswa')
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('pelatih.dashboard', compact(
            'totalSiswa',
            'jadwalHariIniList',
            'jadwalMendatang',
            'persentaseKehadiran',
            'totalPenilaian',
            'rataRataPenilaian',
            'penilaianTerbaru',
            'pelatih'
        ));
    }
}
