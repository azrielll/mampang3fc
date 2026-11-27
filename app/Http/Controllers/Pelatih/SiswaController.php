<?php

namespace App\Http\Controllers\Pelatih;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $pelatih = auth()->user()->pelatih;
        $siswa = Siswa::where('kelompok_usia_id', $pelatih->kelompok_usia_id)
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();
        return view('pelatih.siswa.index', compact('siswa'));
    }

    public function show($id)
    {
        $pelatih = auth()->user()->pelatih;
        $siswa = Siswa::where('kelompok_usia_id', $pelatih->kelompok_usia_id)->findOrFail($id);
        $penilaian = $siswa->penilaian()->where('pelatih_id', $pelatih->id)->orderBy('tanggal', 'desc')->get();
        $presensi = $siswa->presensi()->with('jadwalLatihan')->orderBy('created_at', 'desc')->take(10)->get();
        return view('pelatih.siswa.show', compact('siswa', 'penilaian', 'presensi'));
    }
}