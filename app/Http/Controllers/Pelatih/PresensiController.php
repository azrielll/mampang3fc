<?php

namespace App\Http\Controllers\Pelatih;

use App\Http\Controllers\Controller;
use App\Models\JadwalLatihan;
use App\Models\Presensi;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function index()
    {
        $pelatih = auth()->user()->pelatih;
        $jadwalList = JadwalLatihan::where('kelompok_usia_id', $pelatih->kelompok_usia_id)
            ->orderBy('tanggal', 'desc')
            ->paginate(15);
        return view('pelatih.presensi.index', compact('jadwalList'));
    }

    public function show(JadwalLatihan $jadwal)
    {
        $pelatih = auth()->user()->pelatih;
        
        if ($jadwal->kelompok_usia_id !== $pelatih->kelompok_usia_id) {
            abort(403);
        }

        $siswaList = Siswa::where('kelompok_usia_id', $jadwal->kelompok_usia_id)->where('status', 'aktif')->get();
        $presensiExisting = Presensi::where('jadwal_latihan_id', $jadwal->id)->pluck('status', 'siswa_id');

        return view('pelatih.presensi.show', compact('jadwal', 'siswaList', 'presensiExisting'));
    }

    public function store(Request $request, JadwalLatihan $jadwal)
    {
        $pelatih = auth()->user()->pelatih;
        
        if ($jadwal->kelompok_usia_id !== $pelatih->kelompok_usia_id) {
            abort(403);
        }

        $validated = $request->validate([
            'presensi' => 'required|array',
            'presensi.*' => 'required|in:hadir,izin,sakit,alpa',
        ]);

        $validSiswaIds = Siswa::where('kelompok_usia_id', $jadwal->kelompok_usia_id)
            ->where('status', 'aktif')
            ->pluck('id')
            ->all();

        foreach ($validated['presensi'] as $siswaId => $status) {
            if (!in_array((int) $siswaId, $validSiswaIds, true)) {
                abort(403, 'Siswa tidak terdaftar pada kelompok usia jadwal ini.');
            }

            Presensi::updateOrCreate(
                ['siswa_id' => (int) $siswaId, 'jadwal_latihan_id' => $jadwal->id],
                ['status' => $status, 'created_by' => auth()->id()]
            );
        }

        return redirect()->route('pelatih.presensi.index')->with('success', 'Presensi berhasil disimpan.');
    }
}