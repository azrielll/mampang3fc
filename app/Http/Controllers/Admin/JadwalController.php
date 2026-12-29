<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalLatihan;
use App\Models\JadwalRutin;
use App\Models\KelompokUsia;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = JadwalLatihan::with('kelompokUsia')->orderBy('tanggal', 'desc')->paginate(15);
        $jadwalRutin = JadwalRutin::orderBy('urutan')->orderBy('id')->get();
        return view('admin.jadwal.index', compact('jadwal', 'jadwalRutin'));
    }

    public function create()
    {
        $kelompokList = KelompokUsia::all();
        return view('admin.jadwal.create', compact('kelompokList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelompok_usia_id' => 'required|exists:kelompok_usia,id',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'lokasi' => 'required',
            'materi' => 'nullable',
            'status' => 'required|in:terjadwal,berlangsung,selesai,dibatalkan',
            'keterangan' => 'nullable',
        ]);

        JadwalLatihan::create($validated);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal latihan berhasil ditambahkan.');
    }

    public function show(JadwalLatihan $jadwal)
    {
        $jadwal->load('kelompokUsia', 'presensi.siswa');
        return view('admin.jadwal.show', compact('jadwal'));
    }

    public function edit(JadwalLatihan $jadwal)
    {
        $kelompokList = KelompokUsia::all();
        return view('admin.jadwal.edit', compact('jadwal', 'kelompokList'));
    }

    public function update(Request $request, JadwalLatihan $jadwal)
    {
        $validated = $request->validate([
            'kelompok_usia_id' => 'required|exists:kelompok_usia,id',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'lokasi' => 'required',
            'materi' => 'nullable',
            'status' => 'required|in:terjadwal,berlangsung,selesai,dibatalkan',
            'keterangan' => 'nullable',
        ]);

        $jadwal->update($validated);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal latihan berhasil diperbarui.');
    }

    public function destroy(JadwalLatihan $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal latihan berhasil dihapus.');
    }
}