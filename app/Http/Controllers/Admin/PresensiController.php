<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalLatihan;
use App\Models\Presensi;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function index()
    {
        $jadwalList = JadwalLatihan::with('kelompokUsia')->orderBy('tanggal', 'desc')->paginate(15);
        return view('admin.presensi.index', compact('jadwalList'));
    }

    public function show(JadwalLatihan $jadwal)
    {
        $jadwal->load('kelompokUsia');
        $siswaList = Siswa::where('kelompok_usia_id', $jadwal->kelompok_usia_id)->where('status', 'aktif')->get();
        $presensiExisting = Presensi::where('jadwal_latihan_id', $jadwal->id)->pluck('status', 'siswa_id');

        return view('admin.presensi.show', compact('jadwal', 'siswaList', 'presensiExisting'));
    }

    public function store(Request $request, JadwalLatihan $jadwal)
    {
        $validated = $request->validate([
            'presensi' => 'required|array',
            'presensi.*' => 'required|in:hadir,izin,sakit,alpa',
        ]);

        foreach ($validated['presensi'] as $siswaId => $status) {
            Presensi::updateOrCreate(
                ['siswa_id' => $siswaId, 'jadwal_latihan_id' => $jadwal->id],
                ['status' => $status, 'created_by' => auth()->id()]
            );
        }

        return redirect()->route('admin.presensi.index')->with('success', 'Presensi berhasil disimpan.');
    }
}